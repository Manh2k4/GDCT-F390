<?php

namespace App\Http\Controllers\Chiensi;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\LearningProgress;
use App\Models\Quiz;
use App\Models\QuizSubmission; // Sử dụng Model này
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CauHoiController extends Controller
{
    /**
     * Danh sách bộ đề
     */
    public function index()
    {
        $categories = Category::whereNull('parent_id')
            ->with(['childrenRecursive.lessons.quizzes', 'lessons.quizzes'])
            ->orderBy('order_index')
            ->get();

        $quizzes = Quiz::with('lesson.category')->latest()->paginate(10);

        return view('chiensi.exam.index', compact('categories', 'quizzes'));
    }

    /**
     * Bắt đầu làm bài
     */
    public function start($quiz_id)
    {
        $quiz = Quiz::with(['questions.options', 'lesson'])->findOrFail($quiz_id);
        $questions = $quiz->questions->shuffle(); // Trộn câu hỏi

        return view('chiensi.exam.show', compact('quiz', 'questions'));
    }

    /** 
     * Xử lý nộp bài
     */
    // app/Http/Controllers/Chiensi/CauHoiController.php

    public function submit(Request $request, $quiz_id)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($quiz_id);
        $userAnswers = $request->input('answers', []);
        $correctCount = 0;
        $totalQuestions = $quiz->questions->count();
        $detailsData = [];

        DB::beginTransaction();
        try {
            foreach ($quiz->questions as $question) {
                $userOptionId = $userAnswers[$question->id] ?? null;
                $correctOption = $question->options->where('is_correct', true)->first();
                $isRight = ($userOptionId && $correctOption && $userOptionId == $correctOption->id);
                if ($isRight) $correctCount++;

                $detailsData[] = [
                    'question_id' => $question->id,
                    'selected_option_id' => $userOptionId,
                    'is_right' => $isRight,
                ];
            }

            $score = ($totalQuestions > 0) ? round(($correctCount / $totalQuestions) * 10, 2) : 0;
            $isPassed = $score >= ($quiz->passing_score ?? 5);

            // 1. Lưu kết quả thi
            $submission = QuizSubmission::create([
                'user_id'         => Auth::id(),
                'quiz_id'         => $quiz->id,
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctCount,
                'score'           => $score,
                'time_spent'      => $request->input('time_spent', 0),
                'is_passed'       => $isPassed,
                'started_at'      => now()->subSeconds($request->input('time_spent', 0)),
                'completed_at'    => now(),
                'attempt_count'   => 1
            ]);

            foreach ($detailsData as $detail) {
                $submission->details()->create($detail);
            }

            // 3. CẬP NHẬT TIẾN ĐỘ HỌC TẬP
            $progress = LearningProgress::firstOrCreate(
                ['user_id' => Auth::id(), 'lesson_id' => $quiz->lesson_id],
                ['completed_parts' => []]
            );

            if ($isPassed) {
                // Đánh dấu phần 'kiemtra' đã xong
                $progress->updateProgressPart('kiemtra');
            }

            // KIỂM TRA ĐIỀU KIỆN HOÀN THÀNH TỔNG THỂ
            $parts = $progress->completed_parts ?? [];

            // Điều kiện: Phải có 'noidung' AND 'video' AND 'kiemtra'
            $requiredParts = ['noidung', 'video', 'kiemtra'];
            $allDone = true;
            foreach ($requiredParts as $rp) {
                if (!in_array($rp, $parts)) {
                    $allDone = false;
                    break;
                }
            }

            if ($allDone) {
                $progress->markCompleted(); // Hàm này cần cập nhật is_completed = 1 và completed_at = now()
            }

            DB::commit();
            return redirect()->route('chiensi.exam.result', $submission->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function result($result_id)
    {
        // Load Eager Loading để tránh N+1 Query và lấy đủ dữ liệu so sánh
        $result = QuizSubmission::with([
            'quiz.lesson',
            'details.question.options' // Quan trọng: lấy câu hỏi và tất cả đáp án để so sánh
        ])
            ->where('id', $result_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('chiensi.exam.result', compact('result'));
    }

    public function history(Request $request)
    {
        $user = Auth::user();

        // 1. Lấy tất cả lượt nộp bài của chiến sĩ này
        $query = QuizSubmission::where('user_id', $user->id)
            ->with(['quiz.lesson.category'])
            ->latest();

        // 2. Tính toán thống kê (trước khi phân trang)
        $allSubmissions = QuizSubmission::where('user_id', $user->id)->get();

        $stats = [
            'total' => $allSubmissions->count(),
            'passed' => $allSubmissions->where('is_passed', true)->count(),
            'avg_score' => round($allSubmissions->avg('score'), 1) ?? 0,
            'failed' => $allSubmissions->where('is_passed', false)->count(),
        ];

        // Tính phần trăm đạt
        $stats['pass_rate'] = $stats['total'] > 0
            ? round(($stats['passed'] / $stats['total']) * 100, 1)
            : 0;

        // 3. Phân trang dữ liệu
        $submissions = $query->paginate(10);

        return view('chiensi.history', compact('submissions', 'stats'));
    }
}
