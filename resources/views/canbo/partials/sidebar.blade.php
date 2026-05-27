<!-- Mobile Backdrop -->
<div x-show="sidebarOpen" x-transition:enter="transition opacity-100 ease-out duration-300"
    x-transition:leave="transition opacity-0 ease-in duration-300" @click="sidebarOpen = false"
    class="fixed inset-0 z-20 bg-black/60 lg:hidden"></div>

<!-- Sidebar Container -->
<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-30 w-72 transition duration-300 transform military-sidebar lg:translate-x-0 lg:static lg:inset-0 flex flex-col h-full border-r border-white/5">

    <!-- Header: Branding -->
    <div class="flex items-center px-7 py-6 flex-shrink-0 border-b border-white/5">
        <div class="relative">
            <img src="{{ asset('logo/logo_390.png') }}" alt="logo" class="w-12 h-12 object-contain">
            <div
                class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-[#0d210d] rounded-full shadow-sm">
            </div>
        </div>
        <div class="ml-4">
            <span class="text-white font-black text-xl tracking-tighter block uppercase">GDCT-390</span>
            <span class="text-[9px] text-[#b89d5f] font-bold uppercase tracking-widest mt-1 block">Quản trị hệ
                thống</span>
        </div>
    </div>

    <!-- Navigation: Scrollable Area -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto custom-scrollbar space-y-1">

        <!-- Nhóm: Tổng quan -->
        <a href="{{ route('canbo.dashboard') }}"
            class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'active-gold' : 'text-gray-300 hover:bg-white/5' }}">
            <i
                class="fa-solid fa-gauge-high w-5 {{ request()->routeIs('dashboard') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
            <span class="mx-3 text-sm font-semibold tracking-wide">Tổng Quan</span>
        </a>

        <!-- Nhóm: Học Tập (Quản lý nội dung) -->
        <div x-data="{ open: {{ request()->routeIs(['categories.*', 'lessons.*', 'quizzes.index']) ? 'true' : 'localStorage.getItem(\'menuHocPhan\') === \'true\'' }} }">
            <button @click="open = !open; localStorage.setItem('menuHocPhan', open)"
                class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all group {{ request()->routeIs(['categories.*', 'lessons.*', 'quizzes.index']) ? 'bg-white/5 text-white' : 'text-gray-300 hover:bg-white/5' }}">
                <div class="flex items-center">
                    <i
                        class="fa-solid fa-book-bookmark w-5 {{ request()->routeIs(['categories.*', 'lessons.*', 'quizzes.index']) ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span class="mx-3 text-sm font-semibold tracking-wide">Quản Lý Học Phần</span>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] transition-transform duration-300"
                    :class="{ 'rotate-90': open }"></i>
            </button>
            <div x-show="open" x-collapse class="sub-menu-line mt-1">
                <a href="{{ route('canbo.categories.index') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->routeIs('categories.*') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <span
                        class="w-2 h-2 rounded-full border mr-3 {{ request()->routeIs('categories.*') ? 'bg-[#b89d5f] border-[#b89d5f]' : 'border-gray-600' }}"></span>
                    Chuyên Đề
                </a>
                <a href="{{ route('canbo.lessons.index') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->routeIs('lessons.*') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <span
                        class="w-2 h-2 rounded-full border mr-3 {{ request()->routeIs('lessons.*') ? 'bg-[#b89d5f] border-[#b89d5f]' : 'border-gray-600' }}"></span>
                    File Bài Giảng
                </a>
                <a href="{{ route('canbo.quizzes.index') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->routeIs('quizzes.index') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <span
                        class="w-2 h-2 rounded-full border mr-3 {{ request()->routeIs('quizzes.index') ? 'bg-[#b89d5f] border-[#b89d5f]' : 'border-gray-600' }}"></span>
                    Quản Lý Câu Hỏi
                </a>
            </div>
        </div>

        <!-- Nhóm: Văn Hóa Quân Đội -->
        <div x-data="{ open: {{ request()->routeIs('canbo.culture.*') ? 'true' : 'localStorage.getItem(\'menuVanHoa\') === \'true\'' }} }">
            <button @click="open = !open; localStorage.setItem('menuVanHoa', open)"
                class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('canbo.culture.*') ? 'bg-white/5 text-white' : 'text-gray-300 hover:bg-white/5' }}">
                <div class="flex items-center">
                    <i
                        class="fa-solid fa-star w-5 {{ request()->routeIs('canbo.culture.*') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span class="mx-3 text-sm font-semibold tracking-wide">Văn Hóa Quân Đội</span>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] transition-transform duration-300"
                    :class="{ 'rotate-90': open }"></i>
            </button>

            <div x-show="open" x-collapse class="sub-menu-line mt-1">
                <a href="{{ route('canbo.culture.songs.index') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->fullUrl() == route('canbo.culture.songs.index') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <i class="fa-solid fa-music w-4 mr-3 text-[10px]"></i>
                    <span>15 Bài Hát Quy Định</span>
                </a>
                <!-- Thêm Logic phân biệt route cho 5 điệu vũ nếu có route riêng -->
                <a href="{{ route('canbo.culture.dances.index') }}"
                    class="flex items-center px-5 py-2.5 text-sm text-gray-400 hover:text-white transition-colors">
                    <i class="fa-solid fa-person-military-to-person w-4 mr-3 text-[12px]"></i>
                    <span>5 Điệu Vũ Quân Đội</span>
                </a>
            </div>
        </div>

        <!-- Nhóm: Tiến độ & Kết quả -->
        <a href="{{ route('canbo.progress.index') }}"
            class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 rounded-xl transition-all group">
            <i class="fa-solid fa-chart-line w-5 text-gray-500 group-hover:text-[#b89d5f]"></i>
            <span class="mx-3 text-sm font-semibold tracking-wide">Tiến Độ Học</span>
        </a>

        <a href="{{ route('canbo.quizzes.history') }}"
            class="flex items-center px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('quizzes.history') ? 'active-gold' : 'text-gray-300 hover:bg-white/5' }}">
            <i
                class="fa-solid fa-medal w-5 {{ request()->routeIs('quizzes.history') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
            <span class="mx-3 text-sm font-semibold tracking-wide">Đánh Giá Kết Quả</span>
        </a>

        <!-- Nhóm: Hệ thống & Tổ chức -->
        <div x-data="{ open: {{ request()->routeIs('units.*') ? 'true' : 'localStorage.getItem(\'menuHeThong\') === \'true\'' }} }">
            <button @click="open = !open; localStorage.setItem('menuHeThong', open)"
                class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('units.*') ? 'bg-white/5 text-white' : 'text-gray-300 hover:bg-white/5' }}">
                <div class="flex items-center">
                    <i
                        class="fa-solid fa-shield-halved w-5 {{ request()->routeIs('units.*') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span class="mx-3 text-sm font-semibold tracking-wide">Quản Lý Đơn Vị</span>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] transition-transform duration-300"
                    :class="{ 'rotate-90': open }"></i>
            </button>
            <div x-show="open" x-collapse class="sub-menu-line mt-1">
                <a href="{{ route('canbo.units.index') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->routeIs('canbo.units.index') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <span
                        class="w-2 h-2 border mr-3 {{ request()->routeIs('canbo.units.index') ? 'bg-[#b89d5f] border-[#b89d5f]' : 'border-gray-600' }}"></span>
                    Sơ Đồ Tổ Chức
                </a>
                <a href="{{ route('canbo.units.create') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->routeIs('canbo.units.create') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <span
                        class="w-2 h-2 border mr-3 {{ request()->routeIs('canbo.units.create') ? 'bg-[#b89d5f] border-[#b89d5f]' : 'border-gray-600' }}"></span>
                    Thêm Đơn Vị
                </a>
            </div>
        </div>

        <div x-data="{ open: {{ request()->routeIs('users.*') ? 'true' : 'localStorage.getItem(\'menuTaiKhoan\') === \'true\'' }} }">
            <button @click="open = !open; localStorage.setItem('menuTaiKhoan', open)"
                class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('users.*') ? 'bg-white/5 text-white' : 'text-gray-300 hover:bg-white/5' }}">
                <div class="flex items-center">
                    <i
                        class="fa-solid fa-users-gear w-5 {{ request()->routeIs('users.*') ? 'text-[#b89d5f]' : 'text-gray-500 group-hover:text-[#b89d5f]' }}"></i>
                    <span class="mx-3 text-sm font-semibold tracking-wide">Quản Lý Tài Khoản</span>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] transition-transform duration-300"
                    :class="{ 'rotate-90': open }"></i>
            </button>
            <div x-show="open" x-collapse class="sub-menu-line mt-1">
                <a href="{{ route('canbo.users.index') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->routeIs('canbo.users.index') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <span
                        class="w-2 h-2 border mr-3 {{ request()->routeIs('canbo.users.index') ? 'bg-[#b89d5f] border-[#b89d5f]' : 'border-gray-600' }}"></span>
                    Danh Sách Cán Bộ
                </a>
                <a href="{{ route('canbo.users.create') }}"
                    class="flex items-center px-5 py-2.5 text-sm transition-colors {{ request()->routeIs('canbo.users.create') ? 'text-[#b89d5f] font-bold' : 'text-gray-400 hover:text-white' }}">
                    <span
                        class="w-2 h-2 border mr-3 {{ request()->routeIs('canbo.users.create') ? 'bg-[#b89d5f] border-[#b89d5f]' : 'border-gray-600' }}"></span>
                    Cấp Tài Khoản
                </a>
            </div>
        </div>

        <div class="py-4 opacity-20">
            <hr class="border-white">
        </div>

        <a href="#"
            class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 rounded-xl transition-all group">
            <i class="fa-solid fa-comments w-5 text-gray-500 group-hover:text-[#b89d5f]"></i>
            <span class="mx-3 text-sm font-semibold tracking-wide">Phản Hồi</span>
        </a>
    </nav>

    <!-- Sidebar Footer -->
    <div class="flex-shrink-0 border-t border-white/5 bg-black/20 p-4">
        {{-- <a href="#"
            class="flex items-center px-4 py-2.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors mb-1">
            <i class="fa-solid fa-gear text-sm w-5"></i>
            <span class="ml-2 text-xs font-bold uppercase tracking-widest">Cài đặt hệ thống</span>
        </a> --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center px-4 py-2.5 text-gray-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors">
                <i class="fa-solid fa-power-off text-sm w-5"></i>
                <span class="ml-2 text-xs font-bold uppercase tracking-widest">Đăng xuất</span>
            </button>
        </form>
    </div>
</div>

<style>
    .military-sidebar {
        background-color: #0d210d;
        box-shadow: 4px 0 15px rgba(0, 0, 0, 0.3);
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.02);
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #2a3d2a;
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #b89d5f;
    }

    /* Class Active chính */
    .active-gold {
        background-color: rgba(184, 157, 95, 0.15) !important;
        border-left: 4px solid #b89d5f;
        color: #fff !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .sub-menu-line {
        border-left: 1px solid rgba(255, 255, 255, 0.1);
        margin-left: 1.25rem;
    }
</style>
