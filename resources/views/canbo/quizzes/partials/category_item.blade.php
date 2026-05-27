@php $padding = ($level - 1) * 20; @endphp

<div class="rounded-lg overflow-hidden border border-gray-700 mb-2 shadow-sm" style="margin-left: {{ $padding }}px">
    <!-- Nút bấm Category -->
    <button onclick="toggleAccordion('cat-{{ $category->id }}')"
        class="w-full flex justify-between items-center px-4 py-3 transition-all {{ $level == 1 ? 'bg-[#3c4a2c] hover:bg-[#4a5a3a]' : 'bg-[#2a2a2a] hover:bg-[#333]' }}">
        <div class="flex items-center">
            <span class="mr-3">{{ $level == 1 ? '📂' : '📁' }}</span>
            <span
                class="{{ $level == 1 ? 'font-bold uppercase' : 'font-semibold' }} tracking-wider">{{ $category->title }}</span>
            <span class="ml-3 bg-black/30 px-2 py-0.5 rounded-full text-[10px]">
                {{ $category->getTotalQuizzesCount() }} Bộ đề
            </span>
        </div>
        <svg id="icon-cat-{{ $category->id }}" class="w-4 h-4 transform transition-transform" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <div id="cat-{{ $category->id }}" class="hidden bg-[#1e1e1e] p-3 space-y-3 border-t border-gray-800">
        <!-- 1. Hiển thị các Category con (Đệ quy) -->
        @if ($category->childrenRecursive->count() > 0)
            @foreach ($category->childrenRecursive as $child)
                @include('canbo.quizzes.partials.category_item', [
                    'category' => $child,
                    'level' => $level + 1,
                ])
            @endforeach
        @endif

        <!-- 2. Hiển thị các Bài giảng (Lesson) thuộc Category này -->
        @foreach ($category->lessons as $lesson)
            <div class="rounded border border-green-900/30 bg-[#2d3e2d]/40 p-2 mb-2">
                <div
                    class="flex items-center px-3 py-1 text-green-400 text-sm font-bold border-b border-green-900/20 mb-2">
                    <span class="mr-2">📖</span> {{ $lesson->title }}
                </div>

                <!-- Danh sách Quiz của Bài giảng -->
                <div class="space-y-2 px-2">
                    @forelse($lesson->quizzes as $quiz)
                        <div class="bg-white text-black p-3 rounded-lg flex justify-between items-center shadow-sm">
                            <div class="flex items-center">
                                <div class="bg-green-100 p-2 rounded mr-3 text-xl">📝</div>
                                <div>
                                    <h4 class="font-bold text-sm">{{ $quiz->title }}</h4>
                                    <p class="text-[10px] text-gray-500 italic">
                                        ❓ {{ $quiz->questions->count() }} Câu hỏi | ⏱️ {{ $quiz->time_limit }} Phút
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('canbo.quizzes.edit', $quiz->id) }}"
                                    class="text-[11px] bg-gray-800 text-white px-3 py-1 rounded-full hover:bg-black transition-all">Sửa</a>
                                <form action="{{ route('canbo.quizzes.destroy', $quiz->id) }}" method="POST"
                                    onsubmit="return confirm('Xác nhận xóa?')">
                                    @csrf @method('DELETE')
                                    <button class="text-[11px] text-red-600 font-bold px-2">Xóa</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-[10px] italic ml-6">Chưa có bộ câu hỏi.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
