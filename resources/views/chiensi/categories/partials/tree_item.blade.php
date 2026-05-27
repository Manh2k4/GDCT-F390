{{-- resources/views/chiensi/categories/partials/tree_item.blade.php --}}
<div x-data="{ open: {{ request('category_id') == $category->id || $category->childrenRecursive->contains('id', request('category_id')) ? 'true' : 'false' }} }" class="mb-1">
    <!-- Hiển thị Danh mục -->
    <div
        class="flex items-center justify-between p-2 rounded-xl cursor-pointer hover:bg-green-50 transition-all {{ request('category_id') == $category->id ? 'bg-green-100 border-l-4 border-green-600' : '' }}">
        <div class="flex items-center gap-2 flex-1" @click="open = !open">
            @if ($category->childrenRecursive->count() > 0 || $category->lessons->count() > 0)
                <i class="fa-solid text-[10px] transition-transform duration-300"
                    :class="open ? 'fa-chevron-down text-green-600' : 'fa-chevron-right text-gray-400'"></i>
            @else
                <i class="fa-solid fa-circle text-[4px] text-gray-300 ml-1"></i>
            @endif

            <i
                class="fa-solid {{ $category->parent_id == null ? 'fa-folder-open text-yellow-500' : 'fa-folder text-yellow-400' }} text-sm"></i>

            <a href="{{ route('chiensi.lesson.categories.index', ['category_id' => $category->id]) }}"
                class="text-sm font-bold {{ $category->parent_id == null ? 'uppercase text-emerald-900' : 'text-gray-700' }} hover:text-green-700 truncate">
                {{ $category->title }}
            </a>
        </div>
        <span class="bg-emerald-700 text-white text-[10px] px-2 py-0.5 rounded-full font-bold shadow-sm">
            {{ $category->getTotalLessonsCount() }}
        </span>
    </div>

    <!-- Nội dung bên trong (Bài giảng & Danh mục con) -->
    <div x-show="open" x-transition class="ml-4 mt-1 border-l-2 border-dashed border-gray-200 pl-3 space-y-1">

        <!-- 1. Hiển thị các Bài giảng trực thuộc Danh mục này -->
        @foreach ($category->lessons as $lesson)
            <a href="{{ route('chiensi.lesson.show', $lesson->id) }}"
                class="flex items-center gap-3 py-1.5 px-2 rounded-lg group hover:bg-gray-50 transition-all">
                <i class="fa-solid fa-file-lines text-gray-400 group-hover:text-green-600 text-xs"></i>
                <span
                    class="text-xs text-gray-500 group-hover:text-gray-800 line-clamp-1 {{ request()->route('id') == $lesson->id ? 'text-green-700 font-bold' : '' }}">
                    {{ $lesson->title }}
                </span>
            </a>
        @endforeach

        <!-- 2. Gọi đệ quy cho các Danh mục con -->
        @foreach ($category->childrenRecursive as $child)
            @include('chiensi.categories.partials.tree_item', ['category' => $child])
        @endforeach
    </div>
</div>
