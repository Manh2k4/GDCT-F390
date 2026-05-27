<?php

namespace App\Http\Controllers\Canbo;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizSubmission;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class QuizController extends Controller
{
    /**
     * Hiển thị danh sách Quiz theo cây thư mục đa cấp
     */
    public function index()
    {
        // Lấy các category gốc, nạp chồng các quan hệ đệ quy
        $categories = Category::whereNull('parent_id')
            ->with(['childrenRecursive.lessons.quizzes', 'lessons.quizzes'])
            ->orderBy('order_index')
            ->get();

        return view('canbo.quizzes.index', compact('categories'));
    }

    /**
     * Giao diện tạo mới Quiz
     */
    public function create()
    {
        $allCategories = Category::orderBy('order_index')->get();
        // Dựng cây để hiển thị trong Select bài giảng (nhóm theo danh mục)
        $categories = $this->buildTreeForSelect($allCategories);

        return view('canbo.quizzes.create_edit', compact('categories'));
    }

    /**
     * Giao diện chỉnh sửa Quiz
     */
    public function edit($id)
    {
        $quiz = Quiz::with(['questions.options'])->findOrFail($id);
        $allCategories = Category::orderBy('order_index')->get();
        $categories = $this->buildTreeForSelect($allCategories);

        return view('canbo.quizzes.create_edit', compact('quiz', 'categories'));
    }

    /**
     * LOGIC TRỌNG TÂM: Lưu toàn bộ Quiz, Questions và Options
     */
    // app/Http/Controllers/Canbo/QuizController.php

    public function saveAll(Request $request)
    {
        // Log dữ liệu đầu vào để kiểm tra trong storage/logs/laravel.log
        Log::info('Bắt đầu lưu Quiz:', $request->all());

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'lesson_id' => 'required|exists:lessons,id',
                'time_limit' => 'required|integer|min:1',
                'questions' => 'required|array|min:1',
                'questions.*.text' => 'required|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Lỗi Validation:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();
        try {
            // 1. Lưu Quiz
            $quiz = Quiz::updateOrCreate(
                ['id' => $request->quiz_id],
                [
                    'lesson_id' => $request->lesson_id,
                    'title' => $request->title,
                    'time_limit' => $request->time_limit,
                    'passing_score' => $request->input('passing_score', 5),
                    'total_questions' => count($request->questions)
                ]
            );
            Log::info('Đã lưu Quiz ID: ' . $quiz->id);

            $keepQuestionIds = [];

            // 2. Duyệt Questions
            foreach ($request->questions as $index => $qData) {
                $updateData = [
                    'quiz_id' => $quiz->id,
                    'question_text' => $qData['text'],
                    'question_type' => $qData['type'] ?? 'SINGLE',
                    'score_weight' => $qData['score'] ?? 1,
                ];

                // Xử lý ảnh
                if ($request->hasFile("questions.$index.image")) {
                    $path = $request->file("questions.$index.image")->store('questions', 'public');
                    $updateData['image_url'] = Storage::url($path);
                }

                $question = Question::updateOrCreate(['id' => $qData['id'] ?? null], $updateData);
                $keepQuestionIds[] = $question->id;

                // 3. Duyệt Options
                if (isset($qData['options'])) {
                    $keepOptionIds = [];
                    foreach ($qData['options'] as $oData) {
                        $option = QuestionOption::updateOrCreate(
                            ['id' => $oData['id'] ?? null],
                            [
                                'question_id' => $question->id,
                                'option_text' => $oData['text'],
                                'is_correct' => isset($oData['is_correct']) && $oData['is_correct'] == "1"
                            ]
                        );
                        $keepOptionIds[] = $option->id;
                    }
                    QuestionOption::where('question_id', $question->id)->whereNotIn('id', $keepOptionIds)->delete();
                }
            }

            // Xóa câu hỏi thừa
            Question::where('quiz_id', $quiz->id)->whereNotIn('id', $keepQuestionIds)->delete();

            DB::commit();
            Log::info('Giao dịch thành công (Commit)');
            return redirect()->route('canbo.quizzes.index')->with('success', 'Đã lưu bộ đề thi thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi nghiêm trọng khi lưu Quiz: ' . $e->getMessage());
            Log::error($e->getTraceAsString()); // Log chi tiết vết lỗi
            return back()->withInput()->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            Quiz::findOrFail($id)->delete(); // Tận dụng On Delete Cascade trong DB
            return redirect()->route('canbo.quizzes.index')->with('success', 'Xóa bộ đề thành công.');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi khi xóa.');
        }
    }

    /**
     * Helper: Dựng cây danh mục kèm bài giảng để đổ vào Select Box
     */
    private function buildTreeForSelect($categories, $parentId = null, $char = '', &$result = [])
    {
        foreach ($categories as $key => $item) {
            if ($item->parent_id == $parentId) {
                $item->title_show = $char . $item->title;
                // Lấy kèm bài giảng của danh mục này
                $item->load('lessons');
                $result[] = $item;
                unset($categories[$key]);
                $this->buildTreeForSelect($categories, $item->id, $char . '│--- ', $result);
            }
        }
        return $result;
    }

    /**
     * Danh sách lịch sử làm bài (Dành cho Cán bộ)
     */
    public function history(Request $request)
    {
        $query = QuizSubmission::with(['user.unit', 'quiz.lesson.category']);

        // 1. Lọc theo từ khóa (Tên hoặc Mã quân nhân)
        if ($request->filled('keyword')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->keyword}%")
                    ->orWhere('military_id', 'like', "%{$request->keyword}%");
            });
        }

        // 2. Lọc theo đơn vị
        if ($request->filled('unit_id')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('unit_id', $request->unit_id);
            });
        }

        // 3. Lọc theo bộ đề
        if ($request->filled('quiz_id')) {
            $query->where('quiz_id', $request->quiz_id);
        }

        // 4. Lọc theo trạng thái (Đạt/Không đạt)
        if ($request->filled('status')) {
            $query->where('is_passed', $request->status == 'PASSED');
        }

        // 5. Lọc theo khoảng thời gian
        if ($request->filled('start_date')) {
            $query->whereDate('completed_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('completed_at', '<=', $request->end_date);
        }

        $submissions = $query->latest('completed_at')->paginate(20);

        // Lấy dữ liệu cho các select box lọc
        // $units = Unit::orderBy('order_index')->get();
        $units = Unit::orderBy('unit_name', 'asc')->get();
        $allQuizzes = Quiz::orderBy('title')->get();

        return view('canbo.quizzes.history', compact('submissions', 'units', 'allQuizzes'));
    }

    /**
     * Xem chi tiết một bài làm cụ thể
     */
    public function showSubmission($id)
    {
        // Lấy thông tin bài nộp kèm theo chi tiết từng câu hỏi và đáp án đã chọn
        // Giả định bạn có bảng submission_details lưu câu hỏi và đáp án chiến sĩ đã chọn
        $submission = QuizSubmission::with([
            'user.unit',
            'quiz.lesson',
            'details.question.options'
        ])->findOrFail($id);

        return view('canbo.quizzes.submission_detail', compact('submission'));
    }
}
