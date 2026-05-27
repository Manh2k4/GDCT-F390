<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Lesson;
use App\Models\LearningProgress;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Gửi dữ liệu tiến độ vào file sidebar (giả sử file là chiensi.partials.sidebar)
        View::composer('chiensi.partials.sidebar', function ($view) {
            if (Auth::check()) {
                $userId = Auth::id();

                // 1. Tổng số bài học có trong hệ thống
                $totalLessons = Lesson::count();

                // 2. Số bài chiến sĩ đã hoàn thành
                $completedCount = LearningProgress::where('user_id', $userId)
                    ->where('is_completed', true)
                    ->count();

                // 3. Tính phần trăm
                $percentage = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;

                // Gửi các biến này ra view sidebar
                $view->with([
                    'sidebarTotal' => $totalLessons,
                    'sidebarCompleted' => $completedCount,
                    'sidebarPercent' => $percentage
                ]);
            }
        });
    }
}
