<header class="flex items-center justify-between px-8 py-4 bg-white border-b border-gray-200">
    <div class="flex items-center">
        <!-- Nút mở Sidebar trên Mobile -->
        <button @click="sidebarOpen = true" class="text-gray-500 lg:hidden mr-4">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>

        <!-- Điều hướng Breadcrumb linh động -->
        <nav class="flex items-center text-sm text-gray-500 space-x-2">
            <a href="{{ route('chiensi.lesson.categories.index') }}" class="hover:text-green-700 transition-colors">
                <i class="fa-solid fa-house-chimney text-xs"></i> Trang chủ
            </a>

            @php
                $currentUnit = Auth::user()->unit;
                $parentUnit = $currentUnit->parent ?? null;
                $grandparentUnit = $parentUnit ? $parentUnit->parent ?? null : null;
            @endphp

            @if ($grandparentUnit)
                <span><i class="fa-solid fa-chevron-right text-[10px] opacity-30"></i></span>
                <span class="text-gray-400 uppercase font-medium">{{ $grandparentUnit->unit_name }}</span>
            @endif

            @if ($parentUnit)
                <span><i class="fa-solid fa-chevron-right text-[10px] opacity-30"></i></span>
                <span class="text-gray-400 uppercase font-medium">{{ $parentUnit->unit_name }}</span>
            @endif

            <span><i class="fa-solid fa-chevron-right text-[10px] opacity-30"></i></span>
            <span
                class="font-bold text-green-800 bg-green-50 px-2 py-1 rounded shadow-sm border border-green-100 uppercase">
                {{ $currentUnit->unit_name ?? 'Sư đoàn 390' }}
            </span>
        </nav>
    </div>

    <div class="flex items-center space-x-6">
        <!-- Thông báo -->
        <button class="text-gray-400 hover:text-green-700 relative transition-all hover:scale-110">
            <i class="fa-regular fa-bell text-xl"></i>
            <span
                class="absolute -top-1 -right-1 h-4 w-4 bg-red-600 text-white text-[9px] flex items-center justify-center rounded-full border-2 border-white font-bold shadow-sm">3</span>
        </button>

        <!-- KHUNG THÔNG TIN CÁ NHÂN & ĐĂNG XUẤT (Sử dụng Alpine.js) -->
        <div class="relative" x-data="{ userMenuOpen: false }">
            <button @click="userMenuOpen = !userMenuOpen" @click.away="userMenuOpen = false"
                class="flex items-center space-x-3 border-l pl-6 border-gray-100 focus:outline-none group">
                <div class="text-right hidden sm:block">
                    <p
                        class="text-sm font-black text-gray-800 leading-none group-hover:text-green-700 transition-colors">
                        {{ Auth::user()->full_name }}
                    </p>
                    <p class="text-[10px] text-gray-500 mt-1 uppercase font-bold tracking-wider">
                        {{ Auth::user()->role->role_name == 'CHIEN_SI' ? 'Chiến sĩ' : 'Cán bộ' }}
                    </p>
                </div>

                <!-- Avatar -->
                <div class="relative">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->full_name) }}&background=2E4732&color=fff&bold=true"
                        class="h-10 w-10 rounded-xl object-cover border-2 border-gray-100 shadow-sm group-hover:border-green-600 transition-all"
                        alt="Avatar">
                    <div class="absolute -bottom-1 -right-1 h-3 w-3 bg-green-500 rounded-full border-2 border-white">
                    </div>
                </div>

                <i class="fa-solid fa-chevron-down text-[10px] text-gray-300 group-hover:text-green-700 transition-transform"
                    :class="userMenuOpen ? 'rotate-180' : ''"></i>
            </button>

            <!-- DROPDOWN MENU -->
            <div x-show="userMenuOpen" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute right-0 mt-3 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">

                <!-- NÚT ĐĂNG XUẤT THỰC TẾ -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                        <i class="fa-solid fa-arrow-right-from-bracket mr-3 w-4"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
