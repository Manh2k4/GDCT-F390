<?php

namespace App\Http\Controllers\Canbo;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\LearningProgress;
use App\Models\QuizSubmission;
use Illuminate\Http\Request;
use App\Models\Unit;

class ProgressController extends Controller
{
    /**
     * Danh sách chiến sĩ và tiến độ tổng quát
     */
    public function index(Request $request)
    {
        $query = User::whereHas('role', function ($q) {
            $q->where('role_name', 'CHIEN_SI');
        })->with(['unit', 'progress', 'submissions']);

        // Lọc theo đơn vị
        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }

        // Tìm kiếm tên/mã quân nhân
        if ($request->filled('keyword')) {
            $query->search($request->keyword);
        }

        $users = $query->paginate(20);
        $units = Unit::all();

        // Tính toán nhanh tiến độ cho từng user trong trang hiện tại
        $totalLessons = Lesson::count();

        foreach ($users as $user) {
            $completedCount = $user->progress->where('is_completed', true)->count();
            $user->overall_progress = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;

            // Lấy bài học cuối cùng đang xem
            $lastActivity = $user->progress()->orderBy('last_viewed_at', 'desc')->first();
            $user->current_lesson = $lastActivity ? $lastActivity->lesson->title : 'Chưa bắt đầu';
        }

        return view('canbo.progress.index', compact('users', 'units'));
    }

    /**
     * Chi tiết tiến độ của MỘT chiến sĩ
     */
    public function show($id)
    {
        $user = User::with(['unit'])->findOrFail($id);

        // Lấy cấu trúc danh mục và bài giảng (Đệ quy cấp danh mục)
        $categories = Category::whereNull('parent_id')
            ->with(['lessons.quizzes', 'childrenRecursive.lessons.quizzes'])
            ->orderBy('order_index')
            ->get();

        // Lấy tiến độ: Eager load lesson để tránh query trong vòng lặp
        $userProgress = LearningProgress::where('user_id', $id)
            ->get()
            ->keyBy('lesson_id');

        // Thống kê nhanh để hiển thị ở đầu trang
        $totalLessons = Lesson::count();
        $completedLessons = $userProgress->where('is_completed', true)->count();
        $avgProgress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        $userQuizzes = QuizSubmission::where('user_id', $id)
            ->get()
            ->groupBy('quiz_id')
            ->map(fn($items) => $items->sortByDesc('score')->first());

        return view('canbo.progress.show', compact('user', 'categories', 'userProgress', 'userQuizzes', 'avgProgress', 'completedLessons', 'totalLessons'));
    }
}
