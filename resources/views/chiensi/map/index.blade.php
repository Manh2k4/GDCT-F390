@extends('chiensi.layouts.app')

@section('content')
    <div class="p-6 bg-[#081208] min-h-screen">
        <div class="mb-10">
            <h2 class="text-3xl font-black text-white uppercase tracking-widest flex items-center">
                <span class="w-10 h-1.5 bg-[#b89d5f] mr-4 shadow-[0_0_15px_#b89d5f]"></span>
                Tham quan thực tế ảo 360
            </h2>
            <p class="text-gray-400 mt-3 text-lg font-medium opacity-80">Hệ thống giáo dục di tích lịch sử qua không gian 3D
                số hóa.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach ($maps as $id => $map)
                <div
                    class="group relative bg-[#0d210d] border border-white/10 rounded-2xl overflow-hidden hover:border-[#b89d5f]/50 transition-all duration-500 shadow-2xl flex flex-col">

                    <!-- Hình ảnh phụ họa -->
                    <div class="relative h-52 overflow-hidden bg-black">
                        <img src="{{ $map['image'] }}" alt="{{ $map['title'] }}" referrerpolicy="no-referrer"
                            class="w-full h-full object-cover opacity-90 transition-transform duration-700 group-hover:scale-110 group-hover:opacity-100">

                        <!-- Lớp phủ gradient (Làm tối phía dưới để nổi bật chữ) -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-[#0d210d] via-transparent to-transparent opacity-90">
                        </div>

                        <!-- Badge VR -->
                        <div
                            class="absolute top-4 right-4 bg-[#b89d5f] text-[#0d210d] text-[10px] font-black px-2.5 py-1 rounded-sm uppercase tracking-widest shadow-xl z-20">
                            VR 360
                        </div>
                    </div>

                    <!-- Nội dung Card -->
                    <div class="p-6 flex flex-col flex-grow relative z-10">
                        <div class="mb-5">
                            <h3
                                class="text-white font-black text-lg leading-tight group-hover:text-[#b89d5f] transition-colors min-h-[50px] flex items-center">
                                {{ $map['title'] }}
                            </h3>
                            <p class="text-gray-400 text-xs mt-3 line-clamp-3 leading-relaxed opacity-70">
                                {{ $map['desc'] }}
                            </p>
                        </div>

                        <div class="mt-auto pt-4 border-t border-white/5 flex items-center justify-between">
                            <a href="{{ route('chiensi.map.show', $id) }}"
                                class="inline-flex items-center text-[12px] font-bold uppercase tracking-[0.2em] text-[#b89d5f] hover:text-white transition-all">
                                Khám phá <i
                                    class="fas fa-arrow-right ml-2 text-[10px] transform group-hover:translate-x-2 transition-transform"></i>
                            </a>
                            <div
                                class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-[#b89d5f]/20 transition-colors">
                                <i class="fas fa-vr-cardboard text-gray-600 group-hover:text-[#b89d5f] text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Viền sáng khi hover -->
                    <div
                        class="absolute bottom-0 left-0 h-1 bg-[#b89d5f] transition-all duration-500 w-0 group-hover:w-full shadow-[0_0_15px_#b89d5f]">
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <style>
        /* Đảm bảo chữ không bị tràn */
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Hiệu ứng nhấc card lên */
        .group:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
    </style>
@endsection
