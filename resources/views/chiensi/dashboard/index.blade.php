@extends('chiensi.layouts.app')

@section('content')
    <div class="p-2 md:p-4 min-h-screen bg-gray-50/50" x-data="{ openCategory: {{ $categories->first()->id ?? 'null' }} }">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight uppercase">Tiến độ học tập</h1>
                <p class="text-gray-500 text-sm mt-1">Xin chào, {{ Auth::user()->full_name }}. Cập nhật mới nhất lúc
                    {{ now()->format('H:i d/m/Y') }}</p>
            </div>
        </div>

        <!-- Stats Grid (Đổ dữ liệu thật) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full flex items-center justify-center text-green-700 bg-green-50 border border-green-100">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng bài học</p>
                    <p class="text-xl font-black text-gray-800">{{ $totalLessonsCount }} <span
                            class="text-xs font-normal text-gray-400">bài</span></p>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full flex items-center justify-center text-blue-700 bg-blue-50 border border-blue-100">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đã hoàn thành</p>
                    <p class="text-xl font-black text-gray-800">{{ $completedCount }} <span
                            class="text-xs font-normal text-gray-400">bài</span></p>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full flex items-center justify-center text-yellow-600 bg-yellow-50 border border-yellow-100">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đang học</p>
                    <p class="text-xl font-black text-gray-800">{{ $inProgressCount }} <span
                            class="text-xs font-normal text-gray-400">bài</span></p>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full flex items-center justify-center text-red-600 bg-red-50 border border-red-100">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Chưa học</p>
                    <p class="text-xl font-black text-gray-800">{{ $notStartedCount }} <span
                            class="text-xs font-normal text-gray-400">bài</span></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <!-- Cột trái: Tiến độ chi tiết Accordion -->
            <div class="col-span-12 lg:col-span-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-full">
                    <h3 class="font-black text-gray-700 uppercase text-xs mb-6 tracking-widest">Chi tiết tiến độ chuyên mục
                    </h3>

                    <div class="space-y-3">
                        @foreach ($categories as $cat)
                            <div class="border border-gray-100 rounded-xl overflow-hidden">
                                <!-- Category Header -->
                                <div class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50/80 transition-colors"
                                    @click="openCategory === {{ $cat->id }} ? openCategory = null : openCategory = {{ $cat->id }}">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid text-[10px] text-emerald-700"
                                            :class="openCategory === {{ $cat->id }} ? 'fa-chevron-down' :
                                                'fa-chevron-right'"></i>
                                        <i class="fa-solid fa-folder text-yellow-500"></i>
                                        <span
                                            class="text-sm font-black text-emerald-900 uppercase italic">{{ $cat->title }}</span>
                                    </div>
                                    <div class="flex items-center gap-6">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="text-xs font-bold text-gray-700">{{ $cat->progress_percent }}%</span>
                                            <div
                                                class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden hidden md:block">
                                                <div class="h-full bg-emerald-600"
                                                    style="width: {{ $cat->progress_percent }}%"></div>
                                            </div>
                                            <span
                                                class="text-[10px] text-gray-400 font-bold uppercase">{{ $cat->done_lessons }}/{{ $cat->total_lessons }}
                                                BÀI</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-categories & Lessons -->
                                <div x-show="openCategory === {{ $cat->id }}" x-transition
                                    class="p-4 bg-gray-50/30 border-t border-gray-50 ml-4 space-y-4 border-l-2 border-dashed border-gray-200">
                                    @foreach ($cat->childrenRecursive as $sub)
                                        <div class="space-y-2">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-2">
                                                    <i class="fa-solid fa-folder-open text-yellow-400 text-xs"></i>
                                                    <span
                                                        class="text-xs font-bold text-gray-600 uppercase">{{ $sub->title }}</span>
                                                </div>
                                                <span
                                                    class="text-[10px] text-gray-400 font-bold">{{ $sub->progress_percent }}%</span>
                                            </div>
                                            <!-- List bài học trong sub -->
                                            <div class="ml-4 space-y-2">
                                                @foreach ($sub->lessons as $lesson)
                                                    @php
                                                        $lp = collect($lesson->learningProgress)
                                                            ->where('user_id', Auth::id())
                                                            ->first();
                                                    @endphp
                                                    <a href="{{ route('chiensi.lesson.show', $lesson->id) }}"
                                                        class="flex items-center justify-between p-2 bg-white rounded-lg border border-gray-100 hover:border-emerald-200 transition-all group">
                                                        <div class="flex items-center gap-3">
                                                            <i
                                                                class="fa-solid fa-file-lines text-gray-300 group-hover:text-emerald-500"></i>
                                                            <span class="text-xs text-gray-600">{{ $lesson->title }}</span>
                                                        </div>
                                                        @if ($lp && $lp->is_completed)
                                                            <i
                                                                class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                                                        @else
                                                            <i class="fa-regular fa-circle text-gray-200 text-xs"></i>
                                                        @endif
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Cột phải: Biểu đồ -->
            <div class="col-span-12 lg:col-span-4 space-y-6">
                <!-- Biểu đồ tròn: Thống kê kết quả -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-black text-gray-700 uppercase text-[10px] mb-6 tracking-widest">Thống kê kết quả kiểm
                        tra</h3>
                    <div class="relative flex justify-center mb-6">
                        <canvas id="testResultChart" width="160" height="160"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-black text-gray-800">{{ $quizStats['total'] }}</span>
                            <span class="text-[8px] text-gray-400 uppercase font-black">Lượt thi</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <div class="flex items-center gap-2"><span
                                    class="w-2 h-2 rounded-full bg-emerald-500"></span><span
                                    class="text-gray-500 uppercase">Đạt (Khá/Giỏi)</span></div>
                            <span class="text-gray-800">{{ $quizStats['passed'] }} bài</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold">
                            <div class="flex items-center gap-2"><span
                                    class="w-2 h-2 rounded-full bg-yellow-400"></span><span
                                    class="text-gray-500 uppercase">Trung bình</span></div>
                            <span class="text-gray-800">{{ $quizStats['medium'] }} bài</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold">
                            <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-red-500"></span><span
                                    class="text-gray-500 uppercase">Không đạt</span></div>
                            <span class="text-gray-800">{{ $quizStats['failed'] }} bài</span>
                        </div>
                    </div>
                </div>

                <!-- Biểu đồ đường: Biểu đồ tiến độ -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-black text-gray-700 uppercase text-[10px] mb-6 tracking-widest">Biểu đồ học tập 6 tuần
                    </h3>
                    <canvas id="progressLineChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. Biểu đồ tròn
        new Chart(document.getElementById('testResultChart'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [{{ $quizStats['passed'] }}, {{ $quizStats['medium'] }},
                        {{ $quizStats['failed'] }}
                    ],
                    backgroundColor: ['#10b981', '#fbbf24', '#ef4444'],
                    borderWidth: 0,
                    cutout: '80%'
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // 2. Biểu đồ đường
        new Chart(document.getElementById('progressLineChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode(collect($chartData)->pluck('label')) !!},
                datasets: [{
                    data: {!! json_encode(collect($chartData)->pluck('value')) !!},
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
