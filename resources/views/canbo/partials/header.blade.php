<header class="flex items-center justify-between px-6 py-3 military-dark border-l border-gray-800">
    <div class="flex items-center">
        <!-- Mobile Menu Toggle -->
        <button @click="sidebarOpen = true" class="text-gray-400 focus:outline-none lg:hidden mr-4">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>

        <!-- Breadcrumb / Unit Info (Hiển thị đơn vị thực tế) -->
        <div
            class="hidden md:flex items-center space-x-2 text-[11px] font-medium tracking-widest text-gray-400 uppercase">
            <i class="fa-solid fa-bars-staggered"></i>

            <!-- Hiển thị Đơn vị cấp cha (ví dụ: Sư đoàn) -->
            <span>{{ Auth::user()->unit->parent->unit_name ?? 'Hệ thống' }}</span>

            <span class="mx-1">—</span>

            <!-- Hiển thị Đơn vị hiện tại (ví dụ: Đại đội) -->
            <span class="text-gray-300">{{ Auth::user()->unit->unit_name ?? 'Chưa phân đơn vị' }}</span>
        </div>
    </div>

    <div class="flex items-center">
        <!-- Notifications -->
        <button class="flex mx-4 text-gray-400 hover:text-[#b89d5f] transition-colors relative">
            <i class="fa-regular fa-bell text-lg"></i>
            <span class="absolute top-0 right-0 h-2 w-2 bg-red-500 rounded-full border-2 border-green-900"></span>
        </button>

        <!-- User Profile -->
        <div class="flex items-center border-l border-gray-700 pl-4 ml-2">
            <div class="flex flex-col text-right mr-3 hidden sm:block">
                <!-- Tên đầy đủ -->
                <span class="text-xs font-bold text-white leading-none">
                    {{ Auth::user()->full_name }}
                </span>
                <!-- Tên vai trò (Admin, Canbo, Chien Si) -->
                <span class="text-[10px] text-gray-500 uppercase">
                    {{ Auth::user()->role->role_name ?? 'Người dùng' }}
                </span>
            </div>

            <!-- Avatar Initials (Lấy chữ cái đầu của tên) -->
            <div
                class="h-8 w-8 bg-gray-700 flex items-center justify-center rounded text-xs font-bold text-[#b89d5f] border border-gray-600 uppercase">
                @php
                    $nameParts = explode(' ', Auth::user()->full_name);
                    $initials = '';
                    if (count($nameParts) > 1) {
                        $initials = mb_substr($nameParts[0], 0, 1) . mb_substr(end($nameParts), 0, 1);
                    } else {
                        $initials = mb_substr($nameParts[0], 0, 1);
                    }
                @endphp
                {{ $initials }}
            </div>
        </div>
    </div>
</header>
