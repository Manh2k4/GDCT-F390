<?php

namespace App\Http\Controllers\Chiensi;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\LearningProgress;
use App\Models\QuizSubmission;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;

        // Lấy tổng số bài học
        $totalLessonsCount = Lesson::count();

        // Lấy bản ghi tiến độ (Chỉ những bài có is_completed = true - tức là đã đạt bài kiểm tra + xem bài)
        $progressRecords = LearningProgress::where('user_id', $userId)->get();
        $completedCount = $progressRecords->where('is_completed', true)->count();

        // Bài đang học: Là những bài đã bắt đầu xem (có record) nhưng chưa xong bài kiểm tra hoặc chưa xem hết
        $inProgressCount = $progressRecords->where('is_completed', false)->count();

        $notStartedCount = max(0, $totalLessonsCount - ($completedCount + $inProgressCount));


        // 2. TIẾN ĐỘ THEO CHUYÊN MỤC (CÂY THƯ MỤC)
        // Lấy tất cả danh mục gốc và nạp đệ quy bài học + tiến độ
        $categories = Category::whereNull('parent_id')
            ->with([
                'childrenRecursive.lessons.learningProgress', // Nạp tiến độ cho bài học của chuyên đề con
                'lessons.learningProgress'                    // Nạp tiến độ cho bài học của chuyên đề cha
            ])
            ->orderBy('order_index')
            ->get();

        // Hàm helper tính toán % cho từng category (gồm cả con)
        foreach ($categories as $cat) {
            $this->calculateCategoryProgress($cat, $progressRecords);
        }

        // 3. THỐNG KÊ KẾT QUẢ KIỂM TRA
        $submissions = QuizSubmission::where('user_id', $userId)->get();
        $quizStats = [
            'total' => $submissions->count(),
            'passed' => $submissions->where('is_passed', true)->count(),
            'avg_score' => round($submissions->avg('score'), 1) ?? 0,
            'medium' => $submissions->whereBetween('score', [5, 7.9])->count(),
            'failed' => $submissions->where('score', '<', 5)->count(),
            'excellent' => $submissions->where('score', '>=', 8)->count(),
        ];

        // 4. DỮ LIỆU BIỂU ĐỒ ĐƯỜNG (TIẾN ĐỘ THEO TUẦN)
        // Lấy số bài hoàn thành trong 6 tuần gần nhất
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subWeeks($i);
            $count = LearningProgress::where('user_id', $userId)
                ->where('is_completed', true)
                ->where('updated_at', '<=', $date)
                ->count();
            $percent = $totalLessonsCount > 0 ? round(($count / $totalLessonsCount) * 100) : 0;
            $chartData[] = [
                'label' => 'Tuần ' . (6 - $i),
                'value' => $percent
            ];
        }

        return view('chiensi.dashboard.index', compact(
            'user',
            'totalLessonsCount',
            'completedCount',
            'inProgressCount',
            'notStartedCount',
            'categories',
            'quizStats',
            'chartData'
        ));
    }

    /**
     * Hàm đệ quy tính tổng bài học và bài đã xong cho một Category
     */
    private function calculateCategoryProgress($category, $progressRecords)
    {
        $lessonIds = collect();

        // Lấy ID bài học trực tiếp
        foreach ($category->lessons as $l) $lessonIds->push($l->id);

        // Lấy ID bài học từ các con đệ quy
        $this->collectLessonIds($category, $lessonIds);

        $totalInCat = $lessonIds->count();
        $doneInCat = $progressRecords->whereIn('lesson_id', $lessonIds)->where('is_completed', true)->count();

        $category->total_lessons = $totalInCat;
        $category->done_lessons = $doneInCat;
        $category->progress_percent = $totalInCat > 0 ? round(($doneInCat / $totalInCat) * 100) : 0;

        // Nếu có con, tính cho con luôn
        if ($category->childrenRecursive) {
            foreach ($category->childrenRecursive as $child) {
                $this->calculateCategoryProgress($child, $progressRecords);
            }
        }
    }

    private function collectLessonIds($category, &$ids)
    {
        if ($category->childrenRecursive) {
            foreach ($category->childrenRecursive as $child) {
                foreach ($child->lessons as $l) $ids->push($l->id);
                $this->collectLessonIds($child, $ids);
            }
        }
    }
}
