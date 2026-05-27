<div x-data="{ open: false }" class="mb-1">
    <!-- 1. Header của Danh mục (Folder) -->
    <div @click="open = !open"
        class="flex items-center justify-between p-2.5 hover:bg-gray-50 rounded-xl cursor-pointer group transition-all">

        <div class="flex items-center gap-3">
            @if ($category->childrenRecursive->count() > 0 || $category->lessons->sum(fn($l) => $l->quizzes->count()) > 0)
                <i class="fa-solid text-[10px] text-gray-400 transition-transform duration-300"
                    :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
            @else
                <i class="fa-solid fa-minus text-[10px] text-gray-300"></i>
            @endif

            <i class="fa-solid" :class="open ? 'fa-folder-open text-yellow-500' : 'fa-folder text-yellow-500'"></i>

            <span class="font-bold text-[11px] text-gray-600 uppercase tracking-tight group-hover:text-emerald-700">
                {{ $category->title }}
            </span>
        </div>

        @php
            $quizCount = $category->lessons->sum(fn($l) => $l->quizzes->count());
            $totalCount =
                $quizCount +
                $category->childrenRecursive->sum(function ($child) {
                    return $child->lessons->sum(fn($l) => $l->quizzes->count());
                });
        @endphp

        @if ($totalCount > 0)
            <span class="bg-gray-100 text-gray-500 text-[9px] px-2 py-0.5 rounded-full font-black">
                {{ $totalCount }}
            </span>
        @endif
    </div>

    <!-- NỘI DUNG BÊN TRONG (Mở ra khi click Folder) -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        class="ml-4 mt-1 border-l-2 border-dashed border-gray-100 pl-4 space-y-1">

        <!-- A. HIỂN THỊ CÁC DANH MỤC CON (Đệ quy) -->
        @if ($category->childrenRecursive->count() > 0)
            @foreach ($category->childrenRecursive as $child)
                @include('chiensi.exam._category_tree', ['category' => $child])
            @endforeach
        @endif

        <!-- B. HIỂN THỊ CÁC BÀI KIỂM TRA TRỰC THUỘC (Điểm cuối) -->
        @foreach ($category->lessons as $lesson)
            @foreach ($lesson->quizzes as $quiz)
                <a href="{{ route('chiensi.exam.show', $quiz->id) }}"
                    class="flex items-center gap-3 p-2 rounded-lg hover:bg-emerald-50 group transition-all">
                    <i class="fa-solid fa-file-signature text-[10px] text-gray-300 group-hover:text-emerald-600"></i>
                    <span
                        class="text-[10px] text-gray-500 group-hover:text-emerald-900 font-medium line-clamp-1 italic">
                        {{ $quiz->title }}
                    </span>
                </a>
            @endforeach
        @endforeach
    </div>
</div>
