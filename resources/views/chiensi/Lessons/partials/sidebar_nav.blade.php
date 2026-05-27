<div class="space-y-3">
    @foreach ($navItems as $item)
        <div @click="markAsVisited('{{ $item['id'] }}')"
            class="flex items-center justify-between p-3 border border-transparent rounded-xl cursor-pointer transition"
            :class="tab === '{{ $item['id'] }}' ? 'bg-green-50' : 'hover:bg-gray-50'">

            <div class="flex items-center">
                {{-- Icon đổi màu nếu đã xem (trạng thái Alpine) --}}
                <i class="{{ $item['icon'] }} mr-3 w-5 text-center transition-colors"
                    :class="visitedTabs.includes('{{ $item['id'] }}') ? 'text-green-600' : 'text-gray-400'"></i>
                <span class="text-sm font-medium"
                    :class="tab === '{{ $item['id'] }}' ? 'text-green-900' : 'text-gray-600'">
                    {{ $item['label'] }}
                </span>
            </div>

            {{-- Check xanh theo trạng thái Alpine --}}
            <template x-if="visitedTabs.includes('{{ $item['id'] }}')">
                <i class="fa-solid fa-circle-check text-green-600 animate-bounce-in"></i>
            </template>
            <template x-if="!visitedTabs.includes('{{ $item['id'] }}')">
                <i class="fa-regular fa-circle text-gray-300"></i>
            </template>
        </div>
    @endforeach
</div>
