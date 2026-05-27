@extends('chiensi.layouts.app')

@section('content')
    <div class="p-2 md:p-4 min-h-screen bg-gray-50/50">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight uppercase">Tiến độ học tập</h1>
                <p class="text-gray-500 text-sm mt-1">Theo dõi quá trình học tập và kết quả của bạn</p>
            </div>
            <div class="relative">
                <select
                    class="appearance-none w-64 bg-white border border-gray-200 px-4 py-2.5 rounded-xl text-sm focus:ring-2 focus:ring-emerald-600 outline-none shadow-sm cursor-pointer">
                    <option>Tất cả chuyên mục</option>
                    <option>Chiến sĩ mới 2026</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Card 1 -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-14 h-14 rounded-full border-2 border-green-100 flex items-center justify-center text-green-700 bg-green-50">
                    <i class="fa-solid fa-book-open text-xl"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tổng bài học</p>
                    <p class="text-2xl font-bold text-gray-800">40 <span
                            class="text-sm font-normal text-gray-500">bài</span></p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-14 h-14 rounded-full border-2 border-blue-100 flex items-center justify-center text-blue-700 bg-blue-50">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Đã hoàn thành</p>
                    <p class="text-2xl font-bold text-gray-800">26 <span
                            class="text-sm font-normal text-gray-500">bài</span></p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-14 h-14 rounded-full border-2 border-yellow-100 flex items-center justify-center text-yellow-600 bg-yellow-50">
                    <i class="fa-regular fa-clock text-xl"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Đang học</p>
                    <p class="text-2xl font-bold text-gray-800">8 <span class="text-sm font-normal text-gray-500">bài</span>
                    </p>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div
                    class="w-14 h-14 rounded-full border-2 border-red-100 flex items-center justify-center text-red-600 bg-red-50">
                    <i class="fa-solid fa-circle-xmark text-xl"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Chưa học</p>
                    <p class="text-2xl font-bold text-gray-800">6 <span class="text-sm font-normal text-gray-500">bài</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <!-- Cột trái: Tiến độ chi tiết -->
            <div class="col-span-12 lg:col-span-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-full">
                    <h3 class="font-bold text-gray-700 uppercase text-sm mb-6 tracking-wide">Tiến độ theo chuyên mục</h3>

                    <div class="space-y-4">
                        <!-- Mục 1: Đang mở -->
                        <div class="border border-gray-100 rounded-xl overflow-hidden">
                            <div class="flex items-center justify-between p-4 bg-gray-50/50">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-chevron-down text-[10px] text-emerald-700"></i>
                                    <i class="fa-solid fa-folder-open text-yellow-500"></i>
                                    <span class="text-sm font-bold text-emerald-900 uppercase">Mục 1: Chiến sĩ mới
                                        2026</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-xs font-bold text-gray-700">65%</span>
                                    <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-700" style="width: 65%"></div>
                                    </div>
                                    <span class="text-xs text-gray-400">13/20 bài</span>
                                    <i class="fa-solid fa-chevron-up text-xs text-gray-300"></i>
                                </div>
                            </div>

                            <!-- Nội dung bên trong Mục 1 -->
                            <div class="p-4 ml-6 space-y-4 border-l-2 border-dashed border-gray-100">
                                <!-- Tiểu mục -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-chevron-down text-[10px] text-gray-400"></i>
                                        <i class="fa-solid fa-folder-open text-yellow-400"></i>
                                        <span class="text-sm font-semibold text-gray-700">TÀI LIỆU CHÍNH TRỊ CỦA HẠ SĨ
                                            QUAN</span>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="text-xs font-bold text-gray-600">75%</span>
                                        <div class="w-24 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-emerald-600" style="width: 75%"></div>
                                        </div>
                                        <span class="text-xs text-gray-400 font-medium">9/12 bài</span>
                                        <i class="fa-solid fa-chevron-up text-xs text-gray-300"></i>
                                    </div>
                                </div>

                                <!-- Bài viết cụ thể -->
                                <div class="ml-6 space-y-3">
                                    <div
                                        class="flex items-center justify-between p-3 bg-white border border-gray-100 rounded-xl shadow-sm">
                                        <div class="flex items-center gap-3">
                                            <i class="fa-solid fa-file-lines text-gray-400"></i>
                                            <span class="text-xs text-gray-600 font-medium italic">Bài 5: Phát huy dân chủ,
                                                giữ nghiêm kỷ luật trong Quân đội nhân dân Việt Nam</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-xs font-bold text-emerald-600">100%</span>
                                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                        </div>
                                    </div>
                                    <div
                                        class="flex items-center justify-between p-3 bg-white border border-gray-100 rounded-xl shadow-sm">
                                        <div class="flex items-center gap-3">
                                            <i class="fa-solid fa-file-lines text-gray-400"></i>
                                            <span class="text-xs text-gray-600 font-medium italic">Bài 6: Tăng gia sản xuất,
                                                thực hành tiết kiệm, chống lãng phí, quản lý, khai thác...</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-xs font-bold text-gray-500">50%</span>
                                            <div
                                                class="w-4 h-4 rounded-full border-2 border-emerald-500 border-t-transparent animate-spin-slow">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Các mục khác (Thu gọn) -->
                        @foreach (['ĐIỀU LỆNH - ĐỘI NGŨ' => '60%', 'HẬU CẦN - KỸ THUẬT' => '40%', 'MỤC 2: CHÍNH TRỊ - PHÁP LUẬT' => '30%'] as $name => $pct)
                            <div
                                class="flex items-center justify-between p-4 border border-gray-50 rounded-xl hover:bg-gray-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                                    <i class="fa-solid fa-folder text-yellow-500/80"></i>
                                    <span class="text-sm font-bold text-gray-600 uppercase">{{ $name }}</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-xs font-bold text-gray-500">{{ $pct }}</span>
                                    <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-800/60" style="width: {{ $pct }}"></div>
                                    </div>
                                    <span class="text-xs text-gray-400">6/10 bài</span>
                                    <i class="fa-solid fa-chevron-down text-xs text-gray-300"></i>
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
                    <h3 class="font-bold text-gray-700 uppercase text-xs mb-6 tracking-wide">Thống kê kết quả kiểm tra</h3>
                    <div class="relative flex justify-center mb-6">
                        <canvas id="testResultChart" width="200" height="200"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-gray-800">18</span>
                            <span class="text-[10px] text-gray-400 uppercase font-semibold">Bài kiểm tra</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                <span class="text-gray-600">Đạt</span>
                            </div>
                            <span class="font-bold text-gray-800">12 bài (66.7%)</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                                <span class="text-gray-600">Trung bình</span>
                            </div>
                            <span class="font-bold text-gray-800">4 bài (22.2%)</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                <span class="text-gray-600">Không đạt</span>
                            </div>
                            <span class="font-bold text-gray-800">2 bài (11.1%)</span>
                        </div>
                    </div>
                    <a href="#" class="block text-center mt-6 text-xs font-bold text-emerald-800 hover:underline">
                        Xem chi tiết kết quả <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <!-- Biểu đồ đường: Biểu đồ tiến độ -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-700 uppercase text-xs mb-6 tracking-wide">Biểu đồ tiến độ học tập</h3>
                    <canvas id="progressLineChart" height="200"></canvas>
                    <p class="text-[10px] text-gray-400 mt-4 text-center">Cập nhật lần cuối: 20/05/2026 08:30</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts cho biểu đồ -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. Biểu đồ tròn (Doughnut Chart)
        const ctxDonut = document.getElementById('testResultChart').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [12, 4, 2],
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

        // 2. Biểu đồ đường (Line Chart)
        const ctxLine = document.getElementById('progressLineChart').getContext('2d');
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: ['Tuần 1', 'Tuần 2', 'Tuần 3', 'Tuần 4', 'Tuần 5', 'Tuần 6'],
                datasets: [{
                    label: 'Tiến độ',
                    data: [20, 35, 50, 60, 65, 65],
                    borderColor: '#065f46',
                    backgroundColor: 'rgba(6, 95, 70, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#065f46'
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
                            callback: value => value + '%'
                        }
                    }
                }
            }
        });
    </script>

    <style>
        @keyframes spin-slow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin-slow {
            animation: spin-slow 2s linear infinite;
        }
    </style>
@endsection
