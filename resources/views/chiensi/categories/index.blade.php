@extends('chiensi.layouts.app')

@section('content')
    <div class="p-2 md:p-4">
        <!-- Header: Tiêu đề & Tìm kiếm -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight uppercase">Danh mục học tập</h1>
                <p class="text-gray-500 text-sm mt-1">Chọn chuyên mục để xem danh sách bài học và bắt đầu quá trình học tập
                </p>
            </div>
            <form action="#" method="GET" class="relative w-full md:w-96">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl outline-none shadow-sm text-sm"
                    placeholder="Tìm kiếm bài học...">
            </form>
        </div>

        <div class="grid grid-cols-12 gap-6">

            <!-- CỘT TRÁI: CÂY DANH MỤC (Tree View) -->
            <div class="col-span-12 lg:col-span-5 xl:col-span-4">
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 min-h-[600px] overflow-y-auto max-h-screen">

                    <!-- Nút Tất cả chuyên mục -->
                    <a href="{{ route('chiensi.lesson.categories.index') }}"
                        class="flex items-center justify-between p-3 mb-4 rounded-xl hover:bg-gray-50 border {{ !request('category_id') ? 'bg-emerald-50 border-emerald-200' : 'border-transparent' }}">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-layer-group text-emerald-700"></i>
                            <span class="font-bold text-sm text-gray-700 uppercase">Tất cả chuyên mục</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                    </a>

                    <!-- Bắt đầu cây thư mục đệ quy -->
                    <div class="space-y-1">
                        @foreach ($categories as $cat)
                            @include('chiensi.categories.partials.tree_item', ['category' => $cat])
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- CỘT PHẢI: DANH SÁCH BÀI HỌC CHI TIẾT -->
            <div class="col-span-12 lg:col-span-7 xl:col-span-8 space-y-4">
                <!-- Tiêu đề -->
                <div class="bg-[#062c16] rounded-2xl p-4 flex items-center justify-between text-white shadow-lg">
                    <h3 class="font-bold text-base uppercase">
                        {{ $currentCategory ? $currentCategory->title : 'Tất cả bài học' }}
                    </h3>
                    <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-semibold">{{ $lessons->count() }}
                        bài</span>
                </div>

                @forelse($lessons as $lesson)
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 group hover:border-emerald-300 transition-all">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-emerald-700 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-file-lines text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900 group-hover:text-emerald-800">{{ $lesson->title }}</h4>
                                {{-- <p class="text-gray-500 text-sm mt-2 line-clamp-2">{{ $lesson->summary }}</p> --}}

                                <div class="flex flex-wrap items-center gap-5 mt-4">
                                    <div class="flex items-center gap-2 text-xs text-gray-500">
                                        <i class="fa-solid fa-layer-group"></i> Tài liệu:
                                        {{ $lesson->mediaAssets->count() }}
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500">
                                        <i class="fa-regular fa-circle-question"></i> Bài kiểm tra:
                                        {{ $lesson->quizzes->sum('total_questions') }} câu
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <a href="{{ route('chiensi.lesson.show', $lesson->id) }}"
                                    class="bg-emerald-800 hover:bg-emerald-900 text-white px-5 py-2 rounded-xl text-sm font-bold flex items-center gap-2 transition-all">
                                    Xem chi tiết <i class="fa-solid fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-10 rounded-2xl text-center border border-dashed border-gray-300">
                        <p class="text-gray-400">Không tìm thấy bài học nào trong mục này.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        /* Tuỳ chỉnh thanh cuộn cho cột trái nếu quá dài */
        .overflow-y-auto::-webkit-scrollbar {
            width: 4px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #062c16;
        }
    </style>
@endsection
