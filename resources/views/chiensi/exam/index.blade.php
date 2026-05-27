@extends('chiensi.layouts.app')

@section('content')
    <div class="p-4 min-h-screen bg-gray-50/50">
        <div class="grid grid-cols-12 gap-6 items-start">

            <!-- CỘT TRÁI: CÂY DANH MỤC -->
            <div class="col-span-12 lg:col-span-4 lg:sticky lg:top-4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 min-h-[500px]">

                    <h3
                        class="font-bold text-emerald-900 uppercase text-[10px] tracking-[0.2em] mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-sitemap"></i> Cấu trúc chuyên đề
                    </h3>

                    <!-- Nút: Tất cả bài thi -->
                    <a href="{{ route('chiensi.exam.index') }}"
                        class="flex items-center justify-between p-3 mb-4 rounded-xl border transition-all {{ !request('category_id') ? 'bg-emerald-50 border-emerald-200 shadow-sm' : 'border-transparent hover:bg-gray-50' }}">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-emerald-700 flex items-center justify-center text-white shadow-sm">
                                <i class="fa-solid fa-layer-group text-xs"></i>
                            </div>
                            <span class="font-black text-xs text-emerald-900 uppercase">Tất cả bài thi</span>
                        </div>
                        <span class="bg-emerald-800 text-white text-[10px] px-2 py-0.5 rounded-full font-bold">
                            {{ $quizzes->total() }}
                        </span>
                    </a>

                    <hr class="mb-4 border-gray-50">

                    <!-- Render cây thư mục đệ quy -->
                    <div class="space-y-1">
                        @foreach ($categories as $cat)
                            @include('chiensi.exam._category_tree', ['category' => $cat])
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- CỘT PHẢI: DANH SÁCH CHI TIẾT -->
            <div class="col-span-12 lg:col-span-8 space-y-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-gray-700 uppercase text-xs tracking-widest italic">
                        Kết quả bộ đề ({{ $quizzes->total() }})
                    </h3>
                </div>

                @forelse ($quizzes as $quiz)
                    <div
                        class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center justify-between hover:shadow-lg hover:border-emerald-200 transition-all group">
                        <div class="flex gap-4 items-start">
                            <div
                                class="w-12 h-12 bg-gray-100 group-hover:bg-emerald-800 rounded-xl flex items-center justify-center shadow-sm text-emerald-800 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-file-signature text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm group-hover:text-emerald-900">{{ $quiz->title }}
                                </h4>
                                <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">
                                    <i class="fa-solid fa-book-open mr-1"></i> {{ $quiz->lesson->title }}
                                </p>
                                <div class="flex items-center gap-5 mt-3 text-[11px] text-gray-500">
                                    <span><i class="fa-solid fa-file-circle-question mr-1 text-emerald-600"></i>
                                        {{ $quiz->total_questions }} câu</span>
                                    <span><i class="fa-regular fa-clock mr-1 text-emerald-600"></i> {{ $quiz->time_limit }}
                                        phút</span>
                                    <span><i class="fa-solid fa-award mr-1 text-yellow-500"></i> Đạt ≥
                                        {{ $quiz->passing_score }}đ</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-3">
                            <a href="{{ route('chiensi.exam.show', $quiz->id) }}"
                                class="bg-emerald-800 hover:bg-black text-white px-6 py-2.5 rounded-xl text-xs font-black flex items-center gap-2 shadow-lg shadow-emerald-900/10 transition-all uppercase tracking-widest">
                                Làm bài <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl p-20 border border-dashed text-center">
                        <i class="fa-solid fa-folder-open text-5xl text-gray-200 mb-4"></i>
                        <p class="text-gray-400 text-sm font-bold uppercase">Chưa có bài kiểm tra nào trong mục này</p>
                    </div>
                @endforelse

                <div class="mt-6">
                    {{ $quizzes->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
