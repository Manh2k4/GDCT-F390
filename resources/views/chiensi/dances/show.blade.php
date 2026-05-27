@extends('chiensi.layouts.app')

@section('style')
    <style>
        .bg-military-dark {
            background-color: #080d08;
        }

        .text-gold {
            color: #b89d5f;
        }

        .border-gold {
            border-color: #b89d5f;
        }

        .video-wrapper {
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
@endsection
@section('content')
    <div class="bg-military-dark min-h-screen">
        <div class="border-b border-white/5 bg-black/20">
            <div class="container mx-auto px-4 py-4 flex justify-between items-center">
                <a href="{{ route('chiensi.dances.index') }}"
                    class="text-gray-400 hover:text-gold transition-all text-xs font-bold uppercase tracking-widest flex items-center">
                    <i class="fa-solid fa-arrow-left-long mr-2"></i> Danh sách điệu vũ
                </a>
                <span class="text-white/20 text-[10px] uppercase font-black tracking-widest">Sư đoàn 390 - GDCT</span>
            </div>
        </div>

        <div class="container mx-auto px-4 py-10">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <!-- CỘT TRÁI: VIDEO -->
                    <div class="lg:col-span-8">
                        <div class="video-wrapper rounded-3xl overflow-hidden bg-black mb-10">
                            <div class="aspect-video relative">
                                <video id="mainVideo" controls class="w-full h-full object-contain" preload="metadata">
                                    <source src="{{ asset('storage/' . $dance->video_path) }}#t=0.1" type="video/mp4">
                                </video>
                            </div>
                        </div>
                        <div class="mb-10">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="bg-gold text-black px-3 py-1 text-[10px] font-black uppercase rounded">BÀI
                                    {{ $dance->order_index }}</span>
                                <div class="h-[1px] flex-1 bg-white/10"></div>
                            </div>
                            <h1 class="text-4xl md:text-5xl font-black text-white uppercase italic leading-tight mb-4">
                                {{ $dance->title }}</h1>
                        </div>
                    </div>

                    <!-- CỘT PHẢI: SLIDER 5 ẢNH -->
                    <div class="lg:col-span-4">
                        @if ($dance->slider_images && count($dance->slider_images) > 0)
                            <!-- Container chính -->
                            <div id="slider-container"
                                class="relative group border border-white/10 overflow-hidden rounded-2xl bg-black/20 shadow-2xl">

                                <!-- Hiệu ứng Overlay Gradient (Giúp các nút rõ hơn) -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20 z-20 pointer-events-none">
                                </div>

                                <!-- Số thứ tự ảnh (Ví dụ: 1/5) -->
                                <div
                                    class="absolute top-4 right-4 z-30 bg-black/40 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full border border-white/10">
                                    <span id="currentSlideNum">1</span> / {{ count($dance->slider_images) }}
                                </div>

                                <!-- Slider chính -->
                                <div id="slider" class="relative h-[400px] md:h-[550px] overflow-hidden">
                                    @foreach ($dance->slider_images as $index => $img)
                                        <div
                                            class="slide-item absolute inset-0 transition-all duration-1000 ease-in-out transform {{ $index == 0 ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-110 z-0' }}">
                                            <img src="{{ asset('storage/' . $img) }}"
                                                class="w-full h-full object-cover select-none"
                                                alt="Slide {{ $index + 1 }}">
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Nút điều hướng -->
                                <button id="prevBtn"
                                    class="absolute left-4 top-1/2 -translate-y-1/2 z-30 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white p-3 rounded-xl opacity-0 group-hover:opacity-100 transition-all duration-300 border border-white/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 19.5L8.25 12l7.5-7.5" />
                                    </svg>
                                </button>

                                <button id="nextBtn"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 z-30 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white p-3 rounded-xl opacity-0 group-hover:opacity-100 transition-all duration-300 border border-white/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>

                                <!-- Dots (Chỉ số) -->
                                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-30 flex gap-3">
                                    @foreach ($dance->slider_images as $index => $img)
                                        <div class="dot w-1.5 h-1.5 rounded-full bg-white/40 transition-all duration-300 cursor-pointer hover:bg-white {{ $index == 0 ? 'bg-white !w-6' : '' }}"
                                            data-index="{{ $index }}"></div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Text Hướng dẫn & Lưu ý -->
                            <div class="mt-4 flex flex-col gap-2">
                                <div class="flex items-center gap-2 text-gray-400 text-xs">
                                    <kbd class="px-2 py-1 bg-white/5 border border-white/10 rounded text-[10px]">←</kbd>
                                    <kbd class="px-2 py-1 bg-white/5 border border-white/10 rounded text-[10px]">→</kbd>
                                    <span>Dùng phím mũi tên để chuyển nhanh hoặc vuốt ảnh.</span>
                                </div>
                                <div class="p-3 bg-amber-500/10 border border-amber-500/20 rounded-lg">
                                    <p class="text-amber-500 text-[11px] leading-relaxed">
                                        <strong>Lưu ý:</strong> Hình ảnh hiển thị tốt nhất ở tỉ lệ 16:9 hoặc 4:3. Ảnh quá
                                        dọc sẽ bị cắt bớt để đảm bảo bố cục slider không bị nhảy chiều cao.
                                    </p>
                                </div>
                            </div>
                        @else
                            <div
                                class="bg-white/5 border border-dashed border-white/10 rounded-2xl p-10 text-center text-gray-500">
                                <p class="text-xs uppercase font-bold tracking-widest italic">Chưa có hình ảnh được đăng
                                    tải...</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slide-item');
        const dots = document.querySelectorAll('.dot');
        const currentSlideNum = document.getElementById('currentSlideNum');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        let currentSlide = 0;
        const totalSlides = slides.length;

        if (totalSlides === 0) return;

        function showSlide(index) {
            // Xử lý index
            if (index >= totalSlides) currentSlide = 0;
            else if (index < 0) currentSlide = totalSlides - 1;
            else currentSlide = index;

            // Hiệu ứng ảnh
            slides.forEach((slide, i) => {
                if (i === currentSlide) {
                    slide.classList.add('opacity-100', 'scale-100', 'z-10');
                    slide.classList.remove('opacity-0', 'scale-110', 'z-0');
                } else {
                    slide.classList.add('opacity-0', 'scale-110', 'z-0');
                    slide.classList.remove('opacity-100', 'scale-100', 'z-10');
                }
            });

            // Cập nhật dots
            dots.forEach((dot, i) => {
                if (i === currentSlide) {
                    dot.classList.add('bg-white', '!w-6');
                    dot.classList.remove('bg-white/40');
                } else {
                    dot.classList.remove('bg-white', '!w-6');
                    dot.classList.add('bg-white/40');
                }
            });

            // Cập nhật số thứ tự
            if (currentSlideNum) currentSlideNum.innerText = currentSlide + 1;
        }

        // Sự kiện Click
        nextBtn?.addEventListener('click', () => showSlide(currentSlide + 1));
        prevBtn?.addEventListener('click', () => showSlide(currentSlide - 1));

        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                showSlide(parseInt(this.getAttribute('data-index')));
            });
        });

        // Điều khiển bằng bàn phím
        document.addEventListener('keydown', (e) => {
            if (e.key === "ArrowLeft") showSlide(currentSlide - 1);
            if (e.key === "ArrowRight") showSlide(currentSlide + 1);
        });

        // Tự động chạy
        let autoSlide = setInterval(() => showSlide(currentSlide + 1), 5000);

        const container = document.getElementById('slider-container');
        container?.addEventListener('mouseenter', () => clearInterval(autoSlide));
        container?.addEventListener('mouseleave', () => {
            autoSlide = setInterval(() => showSlide(currentSlide + 1), 5000);
        });
    });
</script>
