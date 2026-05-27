@extends('canbo.layouts.app')

@section('content')
    <div class="p-4 md:p-6 min-h-screen bg-[#f4f7f4]">
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-emerald-900 uppercase tracking-tight">Trung tâm chỉ huy học tập</h1>
                <p class="text-gray-500 font-medium">Báo cáo tình hình học tập đơn vị ngày {{ now()->format('d/m/Y') }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('canbo.progress.index') }}"
                    class="px-4 py-2 bg-emerald-700 text-white rounded-lg font-bold text-sm hover:bg-emerald-800 transition shadow-lg shadow-emerald-900/20">
                    <i class="fa-solid fa-users me-2"></i> Chi tiết quân số
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Tổng quân số -->
            <div class="bg-white p-6 rounded-2xl border-b-4 border-emerald-600 shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div
                        class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 text-xl">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <span class="text-[10px] font-bold bg-gray-100 px-2 py-1 rounded text-gray-500 uppercase">Quân số</span>
                </div>
                <p class="text-3xl font-black text-gray-800">{{ $totalSoldiers }}</p>
                <p class="text-sm text-gray-500 font-bold uppercase mt-1">Chiến sĩ</p>
            </div>

            <!-- Tiến độ trung bình -->
            <div class="bg-white p-6 rounded-2xl border-b-4 border-blue-600 shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 text-xl">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-black text-blue-600">{{ $avgProgress }}%</span>
                    </div>
                </div>
                <div class="w-full bg-gray-100 h-2 rounded-full mb-3">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $avgProgress }}%"></div>
                </div>
                <p class="text-sm text-gray-500 font-bold uppercase">Tiến độ đơn vị</p>
            </div>

            <!-- Tỷ lệ thi đạt -->
            <div class="bg-white p-6 rounded-2xl border-b-4 border-amber-500 shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 text-xl">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <span class="text-xs font-bold text-amber-600">{{ $quizStats['passed'] }}/{{ $quizStats['total'] }}
                        đạt</span>
                </div>
                <p class="text-3xl font-black text-gray-800">
                    {{ $quizStats['total'] > 0 ? round(($quizStats['passed'] / $quizStats['total']) * 100) : 0 }}%
                </p>
                <p class="text-sm text-gray-500 font-bold uppercase mt-1">Tỷ lệ sát hạch</p>
            </div>

            <!-- Điểm trung bình -->
            <div class="bg-white p-6 rounded-2xl border-b-4 border-red-500 shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-600 text-xl">
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>
                <p class="text-3xl font-black text-gray-800">{{ $quizStats['avg_score'] }}</p>
                <p class="text-sm text-gray-500 font-bold uppercase mt-1">Điểm TB toàn quân</p>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-8">
            <!-- Cột trái: Tiến độ theo đơn vị -->
            <div class="col-span-12 lg:col-span-8 space-y-8">
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                    <div class="mb-4 flex items-center gap-2 px-2">
                        <i class="fa-solid fa-sitemap text-emerald-600"></i>
                        <h3 class="font-bold text-gray-700 uppercase text-sm">Cơ cấu đơn vị</h3>
                    </div>

                    <div class="space-y-2">
                        @foreach ($unitStats as $unit)
                            <!-- Đây là Tiểu đoàn 3 -->
                            @include('canbo.dashboard._unit_item', ['unit' => $unit, 'level' => 0])
                        @endforeach
                    </div>
                </div>




                <!-- Bảng hoạt động gần đây -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50">
                        <h3 class="font-black text-gray-700 uppercase tracking-widest text-sm">Kết quả sát hạch mới nhất
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-[10px] uppercase font-black text-gray-400">
                                <tr>
                                    <th class="px-6 py-4">Chiến sĩ</th>
                                    <th class="px-6 py-4">Bài thi</th>
                                    <th class="px-6 py-4">Điểm số</th>
                                    <th class="px-6 py-4">Trạng thái</th>
                                    <th class="px-6 py-4">Thời gian</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach ($recentActivities as $activity)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-xs">
                                                    {{ substr($activity->user->full_name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-700">
                                                        {{ $activity->user->full_name }}</p>
                                                    <p class="text-[10px] text-gray-400 uppercase">
                                                        {{ $activity->user->unit->unit_name ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-medium text-gray-600">
                                            {{ $activity->quiz->title }}</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="text-sm font-black {{ $activity->score >= 8 ? 'text-emerald-600' : ($activity->score >= 5 ? 'text-amber-600' : 'text-red-600') }}">
                                                {{ $activity->score }}/10
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($activity->is_passed)
                                                <span
                                                    class="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-full">ĐẠT</span>
                                            @else
                                                <span
                                                    class="px-2 py-1 bg-red-100 text-red-700 text-[10px] font-black rounded-full">KHÔNG
                                                    ĐẠT</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-[10px] text-gray-400 font-bold">
                                            {{ $activity->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Cột phải: Top chiến sĩ & Biểu đồ -->
            <div class="col-span-12 lg:col-span-4 space-y-8">
                <!-- Bảng vàng thành tích -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-black text-gray-700 uppercase tracking-widest text-sm mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-trophy text-amber-500"></i> Bảng vàng học tập
                    </h3>
                    <div class="space-y-5">
                        @foreach ($topSoldiers as $index => $top)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="text-lg font-black {{ $index == 0 ? 'text-amber-500' : 'text-gray-300' }}">#{{ $index + 1 }}</span>
                                    <div>
                                        <p class="text-sm font-bold text-gray-800">{{ $top->full_name }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase">
                                            {{ $top->progress_count }}/{{ $totalLessons }} Bài hoàn thành</p>
                                    </div>
                                </div>
                                <a href="{{ route('canbo.progress.show', $top->id) }}"
                                    class="p-2 hover:bg-gray-100 rounded-lg text-gray-400">
                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Biểu đồ tỷ lệ (Sử dụng Chart.js) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-black text-gray-700 uppercase tracking-widest text-[10px] mb-6">Phân loại kết quả thi
                    </h3>
                    <div class="relative flex justify-center">
                        <canvas id="quizPieChart" width="200" height="200"></canvas>
                    </div>
                    <div class="mt-6 space-y-3">
                        <div class="flex justify-between text-xs font-bold">
                            <span class="text-emerald-600">ĐẠT SÁT HẠCH</span>
                            <span>{{ $quizStats['passed'] }}</span>
                        </div>
                        <div class="flex justify-between text-xs font-bold text-red-500">
                            <span>CHƯA ĐẠT</span>
                            <span>{{ $quizStats['failed'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Biểu đồ tròn phân loại kết quả
        new Chart(document.getElementById('quizPieChart'), {
            type: 'doughnut',
            data: {
                labels: ['Đạt', 'Không đạt'],
                datasets: [{
                    data: [{{ $quizStats['passed'] }}, {{ $quizStats['failed'] }}],
                    backgroundColor: ['#059669', '#ef4444'],
                    borderWidth: 0,
                    cutout: '75%'
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                responsive: false
            }
        });
    </script>
@endsection
