@php
    $hasChildren = $unit->childrenRecursive && $unit->childrenRecursive->count() > 0;

    // Định nghĩa style theo cấp độ (đã thêm dấu nháy vào 'default' để hết lỗi)
    $configs = [
        0 => ['bg' => 'bg-[#3e4d39]', 'text' => 'text-white', 'icon' => 'fa-folder-tree'],
        1 => ['bg' => 'bg-[#5a6b54]', 'text' => 'text-white', 'icon' => 'fa-folder-open'],
        'default' => ['bg' => 'bg-white border border-gray-200', 'text' => 'text-gray-700', 'icon' => 'fa-folder'],
    ];

    $cfg = $configs[$level] ?? $configs['default'];
@endphp

<div x-data="{ open: false }" class="w-full mb-1">
    <!-- Thanh đơn vị: Giảm độ bo góc và padding để nhìn tinh tế hơn -->
    <div @click="open = !open"
        class="flex items-center justify-between p-3 rounded-lg cursor-pointer transition-all hover:opacity-90 shadow-sm {{ $cfg['bg'] }} {{ $cfg['text'] }}">

        <div class="flex items-center gap-3">
            <div class="w-5 flex justify-center items-center">
                <i class="fa-solid {{ $cfg['icon'] }} {{ $level > 1 ? 'text-emerald-600' : 'opacity-80' }}"></i>
            </div>

            <div class="flex flex-col">
                <span class="font-bold uppercase tracking-tight {{ $level == 0 ? 'text-sm' : 'text-[12px]' }}">
                    {{ $unit->unit_name }}
                </span>
                @if ($hasChildren && $level < 2)
                    <span class="text-[9px] opacity-70 -mt-1 font-normal">
                        {{ $unit->childrenRecursive->count() }} đơn vị cấp dưới
                    </span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Hiển thị tiến độ -->
            <div class="flex items-center gap-2">
                <div class="hidden sm:block w-16 bg-black/10 h-1 rounded-full overflow-hidden">
                    <div class="h-full {{ $level < 2 ? 'bg-white' : 'bg-emerald-500' }}"
                        style="width: {{ $unit->avg_percent }}%"></div>
                </div>
                <span class="text-[11px] font-black w-7 text-right">{{ $unit->avg_percent }}%</span>
            </div>

            @if ($hasChildren)
                <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-300"
                    :class="open ? '' : '-rotate-90'"></i>
            @else
                <div class="w-2"></div>
            @endif
        </div>
    </div>

    <!-- Vùng chứa con: Giảm ml-4 xuống ml-3 và dùng border-l mờ để không bị rối mắt -->
    @if ($hasChildren)
        <div x-show="open" x-collapse class="mt-1 ml-3 border-l border-gray-200 pl-2 space-y-1">
            @foreach ($unit->childrenRecursive as $child)
                @include('canbo.dashboard._unit_item', ['unit' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
