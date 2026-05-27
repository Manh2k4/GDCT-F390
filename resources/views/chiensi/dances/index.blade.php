@extends('chiensi.layouts.app')

@section('content')
    <div class="min-h-screen bg-[#080d08] py-12">
        <div class="container mx-auto px-4">

            <!-- HEADER CHUYÊN NGHIỆP -->
            <div class="text-center mb-16 relative">
                <div class="absolute inset-0 flex items-center justify-center opacity-10">
                    <span class="text-white text-9xl font-black uppercase tracking-tighter">SƯĐOÀN390</span>
                </div>
                <div class="relative z-10">
                    <h2 class="text-5xl font-black text-white uppercase tracking-tighter italic">
                        <span class="text-[#b89d5f] text-6xl">05</span> Điệu vũ quân đội
                    </h2>
                    <div class="flex justify-center items-center gap-4 mt-4">
                        <div class="h-[2px] w-16 bg-[#b89d5f]"></div>
                        <p class="text-gray-400 uppercase text-xs tracking-[0.3em] font-black">Hệ thống huấn luyện điện tử
                        </p>
                        <div class="h-[2px] w-16 bg-[#b89d5f]"></div>
                    </div>
                </div>
            </div>

            <!-- GRID DANH SÁCH -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach ($dances as $dance)
                    <div class="group relative">
                        <!-- Thẻ bao ngoài -->
                        <a href="{{ route('chiensi.dances.show', $dance->id) }}" class="block">

                            <!-- KHUNG VIDEO XEM TRƯỚC -->
                            <div
                                class="aspect-video relative rounded-2xl overflow-hidden shadow-2xl border border-white/10 bg-black">

                                <!-- VIDEO PREVIEW (Tự động lấy frame giây 0.5) -->
                                @if ($dance->video_path)
                                    <video
                                        class="w-full h-full object-cover opacity-50 transition-all duration-700 group-hover:scale-110 group-hover:opacity-100"
                                        preload="metadata" muted playsinline>
                                        <source src="{{ asset('storage/' . $dance->video_path) }}#t=0.5" type="video/mp4">
                                    </video>
                                @endif

                                <!-- Lớp phủ Gradient -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#080d08] via-transparent to-transparent opacity-80">
                                </div>

                                <!-- Overlay Icon Play -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div
                                        class="w-14 h-14 bg-[#b89d5f] rounded-full flex items-center justify-center text-black shadow-[0_0_20px_rgba(184,157,95,0.5)] transform scale-90 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-500">
                                        <i class="fa-solid fa-play text-xl ml-1"></i>
                                    </div>
                                </div>

                                <!-- Badge Số thứ tự nhỏ -->
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-black/60 backdrop-blur-md text-[#b89d5f] border border-[#b89d5f]/30 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest uppercase">
                                        Bài {{ $dance->order_index }}
                                    </span>
                                </div>
                            </div>

                            <!-- THÔNG TIN -->
                            <div class="mt-6 px-2">
                                <h3
                                    class="text-white text-2xl font-black uppercase italic tracking-tighter group-hover:text-[#b89d5f] transition-colors duration-300">
                                    {{ $dance->title }}
                                </h3>

                                <div class="flex items-center mt-3 gap-4">
                                    <div
                                        class="flex items-center text-gray-500 text-[9px] font-black uppercase tracking-widest">
                                        <i class="fa-solid fa-film mr-2 text-[#b89d5f]"></i> Video HD
                                    </div>
                                    <div
                                        class="flex items-center text-gray-500 text-[9px] font-black uppercase tracking-widest">
                                        <i class="fa-solid fa-images mr-2 text-[#b89d5f]"></i>
                                        {{ count($dance->slider_images ?? []) }} Phân thế
                                    </div>
                                </div>

                                <!-- Thanh trang trí nhỏ dưới tiêu đề -->
                                <div
                                    class="mt-4 w-0 group-hover:w-full h-[1px] bg-gradient-to-r from-[#b89d5f] to-transparent transition-all duration-500">
                                </div>
                            </div>
                        </a>

                        <!-- Số thứ tự lớn mờ (Background decoration) -->
                        <div
                            class="absolute -bottom-4 -right-2 text-white/5 text-8xl font-black italic pointer-events-none select-none group-hover:text-white/10 transition-colors">
                            {{ sprintf('%02d', $dance->order_index) }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Footer ghi chú -->
            <div class="mt-20 text-center">
                <p class="text-gray-600 text-[10px] uppercase font-bold tracking-[0.5em]">Tài liệu huấn luyện nội bộ - Sư
                    đoàn 390</p>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <style>
        /* Hiệu ứng mượt mà khi load video */
        video {
            background-color: #000;
        }

        /* Tùy chỉnh thanh cuộn cho trang này */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: #080d08;
        }

        ::-webkit-scrollbar-thumb {
            background: #1a2e1a;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #b89d5f;
        }
    </style>
@endsection
