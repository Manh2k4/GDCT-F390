<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-30 w-72 transition duration-300 transform military-sidebar lg:translate-x-0 lg:static lg:inset-0 flex flex-col h-full shadow-2xl border-r border-white/10">

    <!-- Header: Logo & Branding (Tinh chỉnh tinh tế hơn) -->
    <div class="flex items-center px-7 py-8 flex-shrink-0">
        <div class="relative group">
            <div
                class="absolute -inset-1 bg-[#b89d5f]/20 rounded-full blur opacity-0 group-hover:opacity-100 transition duration-500">
            </div>
            <img src="{{ asset('logo/logo_390.png') }}" alt="logo" class="relative w-14 h-14 object-contain shadow-lg">
            <div
                class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-[#0d210d] rounded-full shadow-sm">
            </div>
        </div>
        <div class="ml-4">
            <span class="text-white font-black text-2xl tracking-tighter block leading-none">GDCT-390</span>
            <span class="text-[9px] text-[#b89d5f] font-bold uppercase tracking-[0.25em] mt-1.5 block opacity-80">Sư
                đoàn bộ binh 390</span>

        </div>
    </div>

    <nav class="flex-1 px-4 py-2 overflow-y-auto custom-scrollbar space-y-5">

        <!-- NHÓM: HỌC TẬP -->
        <div class="menu-group-box">
            <div class="group-header">
                <i class="fa-solid fa-shield-halved text-[10px] mr-2"></i>
                <span>Công tác giáo dục</span>
            </div>

            <div class="space-y-1 p-1">
                <!-- Dashboard -->
                <a href="{{ route('chiensi.dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all group relative overflow-hidden
                {{ request()->routeIs('chiensi.dashboard') ? 'text-white menu-item-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if (request()->routeIs('chiensi.dashboard'))
                        <div class="absolute left-0 top-0 h-full w-1 bg-[#b89d5f]"></div>
                    @endif

                    <i
                        class="fa-solid fa-chart-pie w-5 {{ request()->routeIs('chiensi.dashboard') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span
                        class="ml-3 text-sm {{ request()->routeIs('chiensi.dashboard') ? 'font-bold' : 'font-semibold' }} tracking-wide">Tiến
                        độ học tập</span>

                </a>

                <!-- Bài học chính trị (Active nếu là index hoặc các trang con của lesson) -->
                <a href="{{ route('chiensi.lesson.categories.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all group relative overflow-hidden
                {{ request()->routeIs('chiensi.lesson.*') ? 'text-white menu-item-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if (request()->routeIs('chiensi.lesson.*'))
                        <div class="absolute left-0 top-0 h-full w-1 bg-[#b89d5f]"></div>
                    @endif

                    <i
                        class="fa-solid fa-book-open w-5 {{ request()->routeIs('chiensi.lesson.*') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span
                        class="ml-3 text-sm {{ request()->routeIs('chiensi.lesson.*') ? 'font-bold' : 'font-semibold' }} tracking-wide">Bài
                        học chính trị</span>
                </a>
            </div>
        </div>

        <!-- NHÓM: VĂN HÓA QUÂN ĐỘI -->
        <div class="menu-group-box">
            <div class="group-header text-[#b89d5f]">
                <i class="fa-solid fa-star text-[10px] mr-2"></i>
                <span>Văn hóa Quân đội</span>
            </div>
            <div class="space-y-1 p-1">
                <!-- 15 Bài hát -->
                <a href="{{ route('chiensi.songs.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all group relative overflow-hidden
                {{ request()->routeIs('chiensi.songs.*') ? 'text-white menu-item-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if (request()->routeIs('chiensi.songs.*'))
                        <div class="absolute left-0 top-0 h-full w-1 bg-[#b89d5f]"></div>
                    @endif

                    <div class="w-5 flex justify-center">
                        <i
                            class="fa-solid fa-music {{ request()->routeIs('chiensi.songs.*') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    </div>
                    <span
                        class="ml-3 text-sm {{ request()->routeIs('chiensi.songs.*') ? 'font-bold' : 'font-semibold' }} tracking-wide">15
                        bài hát quy định</span>
                </a>

                <!-- 5 Điệu vũ -->
                <a href="{{ route('chiensi.dances.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all group relative overflow-hidden
                {{ request()->routeIs('chiensi.dances.*') ? 'text-white menu-item-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if (request()->routeIs('chiensi.dances.*'))
                        <div class="absolute left-0 top-0 h-full w-1 bg-[#b89d5f]"></div>
                    @endif

                    <div class="w-5 flex justify-center">
                        <i
                            class="fa-solid fa-person-military-to-person {{ request()->routeIs('chiensi.dances.*') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    </div>
                    <span
                        class="ml-3 text-sm {{ request()->routeIs('chiensi.dances.*') ? 'font-bold' : 'font-semibold' }} tracking-wide">5
                        điệu vũ quân đội</span>
                </a>
            </div>
        </div>

        <!-- NHÓM: KIỂM TRA -->
        <div class="menu-group-box">
            <div class="group-header">
                <i class="fa-solid fa-bullseye text-[10px] mr-2"></i>
                <span>Đánh giá kết quả</span>
            </div>
            <div class="space-y-1 p-1">
                <!-- Bài kiểm tra -->
                <a href="{{ route('chiensi.exam.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all group relative overflow-hidden
                {{ request()->routeIs('chiensi.exam.index') ? 'text-white menu-item-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if (request()->routeIs('chiensi.exam.index'))
                        <div class="absolute left-0 top-0 h-full w-1 bg-[#b89d5f]"></div>
                    @endif

                    <i
                        class="fa-solid fa-pen-to-square w-5 {{ request()->routeIs('chiensi.exam.index') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span
                        class="ml-3 text-sm {{ request()->routeIs('chiensi.exam.index') ? 'font-bold' : 'font-semibold' }} tracking-wide">Bài
                        kiểm tra</span>
                </a>

                <!-- Lịch sử -->
                <a href="{{ route('chiensi.exam.history') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all group relative overflow-hidden
                {{ request()->routeIs('chiensi.exam.history') ? 'text-white menu-item-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if (request()->routeIs('chiensi.exam.history'))
                        <div class="absolute left-0 top-0 h-full w-1 bg-[#b89d5f]"></div>
                    @endif

                    <i
                        class="fa-solid fa-clock-rotate-left w-5 {{ request()->routeIs('chiensi.exam.history') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span
                        class="ml-3 text-sm {{ request()->routeIs('chiensi.exam.history') ? 'font-bold' : 'font-semibold' }} tracking-wide">Lịch
                        sử làm bài</span>
                </a>
            </div>
        </div>

        <div class="menu-group-box">
            <div class="group-header">
                <i class="fa-solid fa-earth-asia text-[10px] mr-2"></i>
                <span>Tham quan ảo</span>
            </div>
            <div class="space-y-1 p-1">
                <!-- Link tới trang danh sách tổng -->
                <a href="{{ route('chiensi.map.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all group relative overflow-hidden
        {{ request()->routeIs('chiensi.map.*') ? 'text-white menu-item-active' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if (request()->routeIs('chiensi.map.*'))
                        <div class="absolute left-0 top-0 h-full w-1 bg-[#b89d5f]"></div>
                    @endif

                    <div class="w-5 flex justify-center">
                        <i
                            class="fas fa-map {{ request()->routeIs('chiensi.map.*') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    </div>
                    <span
                        class="ml-3 text-sm {{ request()->routeIs('chiensi.map.*') ? 'font-bold' : 'font-semibold' }} tracking-wide">Tham
                        quan bảo tàng</span>
                </a>
            </div>
        </div>

        <!-- TIẾN ĐỘ CHUNG CARD -->
        <div class="progress-box p-5 mx-1 border border-white/5 shadow-inner">
            <h3 class="text-white font-black text-[10px] mb-5 flex items-center uppercase tracking-widest opacity-70">
                <span class="w-1.5 h-1.5 bg-[#b89d5f] rounded-full mr-2 shadow-[0_0_8px_#b89d5f]"></span>
                Năng lực hoàn thành
            </h3>

            <div class="flex items-center gap-4">
                <!-- Circular Chart -->
                <div class="relative w-16 h-16 flex-shrink-0">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <!-- Vòng tròn nền mờ -->
                        <path class="text-white/5" stroke-width="4" stroke="currentColor" fill="none"
                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />

                        <!-- Vòng tròn tiến độ thật -->
                        <path class="text-[#b89d5f] transition-all duration-1000" stroke-width="4"
                            stroke-dasharray="{{ $sidebarPercent }}, 100" stroke-linecap="round" stroke="currentColor"
                            fill="none"
                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-white text-xs font-black">{{ $sidebarPercent }}%</span>
                    </div>
                </div>

                <div class="flex-1 space-y-1">
                    <div class="flex justify-between text-[10px] uppercase font-bold text-gray-500">
                        <span>Đã học</span>
                        <span class="text-white">{{ $sidebarCompleted }}/{{ $sidebarTotal }}</span>
                    </div>
                    <!-- Progress Bar ngang -->
                    <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                        <div class="bg-[#b89d5f] h-full transition-all duration-1000"
                            style="width: {{ $sidebarPercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>

    </nav>
</div>

<style>
    .military-sidebar {
        background-color: #081208;
        /* Xanh cực đậm kiểu bóng đêm quân đội */
        background-image: linear-gradient(180deg, rgba(255, 255, 255, 0.02) 0%, rgba(255, 255, 255, 0) 100%);
    }

    .menu-group-box {
        background-color: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 1rem;
        padding-bottom: 4px;
    }

    .group-header {
        padding: 10px 16px 6px;
        display: flex;
        align-items: center;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        color: rgba(255, 255, 255, 0.3);
    }

    .menu-item-active {
        background-color: rgba(184, 157, 95, 0.1);
        /* Nền vàng đồng trong suốt */
        box-shadow: inset 0 0 20px rgba(184, 157, 95, 0.05);
    }

    .progress-box {
        background-image: radial-gradient(circle at top left, rgba(255, 255, 255, 0.05), transparent);
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 1.25rem;
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 3px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(184, 157, 95, 0.2);
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(184, 157, 95, 0.5);
    }
</style>
