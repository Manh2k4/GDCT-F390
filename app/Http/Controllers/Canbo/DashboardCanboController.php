<?php

namespace App\Http\Controllers\Canbo;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lesson;
use App\Models\Unit;
use App\Models\LearningProgress;
use App\Models\QuizSubmission;
use Illuminate\Http\Request;
use DB;

class DashboardCanboController extends Controller
{
    public function index()
    {
        // 1. THỐNG KÊ TỔNG QUÁT
        $totalSoldiers = User::whereHas('role', fn($q) => $q->where('role_name', 'CHIEN_SI'))->count();
        $totalLessons = Lesson::count();

        // LẤY CÂY ĐƠN VỊ (CHỈ LẤY GỐC - TIỂU ĐOÀN)
        $unitStats = Unit::whereNull('parent_id')
            ->with(['childrenRecursive'])
            ->get();

        // Tính toán tiến độ đệ quy cho cây này (Hàm này đã xử lý cả avg_percent và users_count)
        $this->calculateTreeProgress($unitStats, $totalLessons);

        // 2. THỐNG KÊ KẾT QUẢ THI
        $submissions = QuizSubmission::all();
        $quizStats = [
            'total' => $submissions->count(),
            'passed' => $submissions->where('is_passed', true)->count(),
            'failed' => $submissions->where('is_passed', false)->count(),
            'avg_score' => round($submissions->avg('score'), 1),
        ];

        // 3. Tỷ lệ hoàn thành trung bình toàn đơn vị
        $allProgress = LearningProgress::where('is_completed', true)->count();
        $avgProgress = $totalSoldiers > 0 ? round(($allProgress / ($totalSoldiers * $totalLessons)) * 100, 1) : 0;

        // 4. TOP CHIẾN SĨ
        $topSoldiers = User::whereHas('role', fn($q) => $q->where('role_name', 'CHIEN_SI'))
            ->withCount(['progress' => fn($q) => $q->where('is_completed', true)])
            ->orderBy('progress_count', 'desc')
            ->take(5)
            ->get();

        $recentActivities = QuizSubmission::with(['user', 'quiz'])->latest()->take(8)->get();

        return view('canbo.dashboard.index', compact(
            'totalSoldiers',
            'avgProgress',
            'quizStats',
            'unitStats', // Giờ đây chỉ chứa danh mục cấp cao nhất
            'topSoldiers',
            'recentActivities',
            'totalLessons'
        ));
    }

    private function calculateTreeProgress($units, $totalLessons)
    {
        foreach ($units as $unit) {
            // Lấy ID của tất cả lính thuộc đơn vị này và đơn vị con của nó
            $allSubUnitIds = $unit->getAllChildIds();
            $unitUserIds = User::whereIn('unit_id', $allSubUnitIds)
                ->whereHas('role', fn($q) => $q->where('role_name', 'CHIEN_SI'))
                ->pluck('id');

            $totalUsers = $unitUserIds->count();

            if ($totalUsers > 0 && $totalLessons > 0) {
                $doneCount = LearningProgress::whereIn('user_id', $unitUserIds)
                    ->where('is_completed', true)
                    ->count();

                $unit->avg_percent = round(($doneCount / ($totalUsers * $totalLessons)) * 100);
                $unit->total_soldiers = $totalUsers;
            } else {
                $unit->avg_percent = 0;
                $unit->total_soldiers = 0;
            }

            // Đệ quy cho cấp dưới
            if ($unit->childrenRecursive->count() > 0) {
                $this->calculateTreeProgress($unit->childrenRecursive, $totalLessons);
            }
        }
    }
}
