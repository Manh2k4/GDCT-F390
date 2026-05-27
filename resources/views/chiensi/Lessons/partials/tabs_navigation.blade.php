<div class="flex px-6 border-b border-gray-100 overflow-x-auto no-scrollbar bg-white">
    @foreach ($navItems as $item)
        <button @click="markAsVisited('{{ $item['id'] }}')"
            :class="tab === '{{ $item['id'] }}' ? 'active-tab' : 'text-gray-400'"
            class="px-6 py-4 text-sm transition whitespace-nowrap flex items-center group">
            <i class="{{ $item['icon'] }} mr-2 group-hover:text-green-700"></i>
            <span class="group-hover:text-green-700">{{ $item['label'] }}</span>
        </button>
    @endforeach
</div>
