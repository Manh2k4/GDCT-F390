@extends('chiensi.layouts.app')

@section('style')
    <style>
        .active-tab {
            color: #065f46;
            font-weight: 700;
            border-bottom: 3px solid #065f46;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .video-container iframe,
        .video-container video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .active-tab {
            color: #065f46;
            font-weight: 700;
            border-bottom: 3px solid #059669;
            background: rgba(16, 185, 129, 0.05);
        }

        @keyframes bounce-in {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            70% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-bounce-in {
            animation: bounce-in 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        /* Ẩn scrollbar cho tab trên mobile */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endsection

@section('content')
    <div class="grid grid-cols-12 gap-6" x-data="{
        tab: 'noidung',
        // Lấy dữ liệu từ DB, nếu trống thì khởi tạo mảng rỗng
        visitedTabs: {{ json_encode($progress->completed_parts ?? []) }},
        requiredTabs: ['noidung', 'video', 'tomtat'],
    
        // Hàm khởi tạo của Alpine.js
        init() {
            // Tự động đánh dấu tab mặc định (noidung) là đã xem khi vừa vào trang
            this.markAsVisited(this.tab);
        },
    
        get isAllViewed() {
            return this.requiredTabs.every(t => this.visitedTabs.includes(t));
        },
    
        markAsVisited(tabId) {
            this.tab = tabId;
            if (!this.visitedTabs.includes(tabId)) {
                this.visitedTabs.push(tabId);
                // Gọi hàm Ajax toàn cục
                markPartAsDoneServer(tabId);
            }
        }
    }">

        <!-- CỘT TRÁI -->
        <div class="col-span-12 lg:col-span-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 flex items-center space-x-4 border-b border-gray-50">
                    <a href="{{ route('chiensi.lesson.categories.index') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-gray-600 transition text-sm">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại
                    </a>
                    <h1 class="text-xl font-bold text-gray-800">{{ $lesson->title }}</h1>
                </div>

                <div class="flex px-6 border-b border-gray-100 overflow-x-auto no-scrollbar bg-white">
                    @foreach ($navItems as $item)
                        <button @click="markAsVisited('{{ $item['id'] }}')"
                            :class="tab === '{{ $item['id'] }}' ? 'active-tab' : 'text-gray-400'"
                            class="px-6 py-4 text-sm transition-all duration-300 whitespace-nowrap flex items-center group relative">

                            <i class="{{ $item['icon'] }} mr-2 transition-colors"
                                :class="visitedTabs.includes('{{ $item['id'] }}') ? 'text-green-600' :
                                    'group-hover:text-green-700'"></i>

                            <span class="group-hover:text-green-700">{{ $item['label'] }}</span>

                            <!-- Dấu check nhỏ trên đầu tab nếu đã hoàn thành -->
                            <template x-if="visitedTabs.includes('{{ $item['id'] }}')">
                                <i
                                    class="fa-solid fa-circle-check text-[10px] text-green-500 absolute top-2 right-2 animate-bounce-in"></i>
                            </template>
                        </button>
                    @endforeach
                </div>

                <div class="p-6 md:p-8 min-h-[500px]">
                    @include('chiensi.Lessons.partials.tab_noidung')
                    @include('chiensi.Lessons.partials.tab_video')
                    @include('chiensi.Lessons.partials.tab_tomtat')
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI -->
        <div class="col-span-12 lg:col-span-4 sticky top-6 space-y-6">
            {{-- Sửa lại sidebar_nav để gọi hàm markAsVisited --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-200">
                <h3 class="font-bold text-gray-800 mb-4 uppercase text-[11px] tracking-wider text-gray-400">Tiến độ bài học
                </h3>
                <div class="space-y-3">
                    @foreach ($navItems as $item)
                        <div @click="markAsVisited('{{ $item['id'] }}')"
                            class="flex items-center justify-between p-3 border border-transparent rounded-xl cursor-pointer transition"
                            :class="tab === '{{ $item['id'] }}' ? 'bg-green-50' : 'hover:bg-gray-50'">
                            <div class="flex items-center">
                                <i class="{{ $item['icon'] }} mr-3 w-5 text-center"
                                    :class="visitedTabs.includes('{{ $item['id'] }}') ? 'text-green-600' : 'text-gray-400'"></i>
                                <span class="text-sm font-medium"
                                    :class="tab === '{{ $item['id'] }}' ? 'text-green-900' : 'text-gray-600'">
                                    {{ $item['label'] }}
                                </span>
                            </div>
                            <template x-if="visitedTabs.includes('{{ $item['id'] }}')">
                                <i class="fa-solid fa-circle-check text-green-600"></i>
                            </template>
                        </div>
                    @endforeach
                </div>
            </div>

            @include('chiensi.Lessons.partials.sidebar_documents')
            @include('chiensi.Lessons.partials.sidebar_focus')
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function markPartAsDoneServer(partName) {
            // Không cần log dư thừa, tập trung vào xử lý
            fetch("{{ route('chiensi.lesson.updateProgress', $lesson->id) }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        part: partName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Có thể thêm thông báo Toast nhỏ ở đây nếu muốn
                    }
                })
                .catch(error => console.error('Lỗi tiến độ:', error));
        }
    </script>
@endpush
