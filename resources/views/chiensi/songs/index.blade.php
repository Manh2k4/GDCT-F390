@extends('chiensi.layouts.app')

@section('content')
<div class="min-h-screen bg-[#080d08] py-12">
    <div class="container mx-auto px-4">
        
        <!-- HEADER CHUYÊN NGHIỆP (Phong cách Sư đoàn 390) -->
        <div class="text-center mb-16 relative">
            <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
                <span class="text-white text-7xl md:text-9xl font-black uppercase tracking-tighter">TRUYỀN THỐNG</span>
            </div>
            <div class="relative z-10">
                <h2 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter italic">
                    <span class="text-[#b89d5f]">15</span> BÀI HÁT QUY ĐỊNH
                </h2>
                <div class="flex justify-center items-center gap-4 mt-4">
                    <div class="h-[2px] w-12 md:w-20 bg-[#b89d5f]"></div>
                    <p class="text-gray-400 uppercase text-[10px] md:text-xs tracking-[0.4em] font-black">Âm vang hào khí quân đội nhân dân</p>
                    <div class="h-[2px] w-12 md:w-20 bg-[#b89d5f]"></div>
                </div>
            </div>
        </div>

        <!-- THANH TÌM KIẾM TACTICAL -->
        <div class="max-w-2xl mx-auto mb-16 px-4">
            <form action="{{ route('chiensi.songs.index') }}" method="GET" class="relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full bg-[#1a2e1a]/40 border-2 border-white/10 rounded-2xl py-4 pl-14 pr-32 text-white placeholder-gray-500 focus:outline-none focus:border-[#b89d5f]/50 transition-all duration-300"
                    placeholder="Tìm tên bài hát truyền thống...">
                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-[#b89d5f] transition-colors">
                    <i class="fa-solid fa-magnifying-glass text-xl"></i>
                </div>
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-[#b89d5f] hover:bg-white text-black font-black text-xs px-6 py-2.5 rounded-xl transition-all uppercase tracking-widest">
                    Tìm kiếm
                </button>
            </form>
        </div>

        <!-- GRID DANH SÁCH BÀI HÁT -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse ($songs as $index => $song)
                <div class="group relative">
                    <!-- Link bọc toàn bộ Card -->
                    <a href="{{ route('chiensi.songs.show', $song->id) }}" class="block">
                        
                        <!-- THUMBNAIL AREA -->
                        <div class="aspect-video relative rounded-2xl overflow-hidden shadow-2xl border border-white/10 bg-black">
                            
                            @if ($song->image_path)
                                <img src="{{ asset('storage/' . $song->image_path) }}" 
                                     class="w-full h-full object-cover opacity-60 transition-all duration-700 group-hover:scale-110 group-hover:opacity-100" 
                                     alt="{{ $song->title }}">
                            @else
                                <div class="w-full h-full bg-[#1a2e1a] flex items-center justify-center opacity-40">
                                    <i class="fa-solid fa-music text-5xl text-white"></i>
                                </div>
                            @endif

                            <!-- Gradient phủ lên ảnh -->
                            <div class="absolute inset-0 bg-gradient-to-t from-[#080d08] via-transparent to-transparent opacity-90"></div>

                            <!-- Nút Play giả lập hiện khi hover -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-14 h-14 bg-[#b89d5f] rounded-full flex items-center justify-center text-black shadow-[0_0_20px_rgba(184,157,95,0.4)] transform scale-90 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-500">
                                    <i class="fa-solid fa-play text-xl ml-1"></i>
                                </div>
                            </div>

                            <!-- Badge Bài số mấy -->
                            <div class="absolute top-4 left-4">
                                <span class="bg-black/60 backdrop-blur-md text-[#b89d5f] border border-[#b89d5f]/30 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest uppercase">
                                    Bài {{ $song->order_index ?? $index + 1 }}
                                </span>
                            </div>
                        </div>

                        <!-- INFO AREA -->
                        <div class="mt-6 px-2">
                            <h3 class="text-white text-2xl font-black uppercase italic tracking-tighter group-hover:text-[#b89d5f] transition-colors duration-300 line-clamp-1">
                                {{ $song->title }}
                            </h3>
                            
                            <div class="flex items-center mt-3 gap-4">
                                <div class="flex items-center text-gray-500 text-[9px] font-black uppercase tracking-widest">
                                    <i class="fa-solid fa-headphones mr-2 text-[#b89d5f]"></i> Audio HD
                                </div>
                                <div class="flex items-center text-gray-500 text-[9px] font-black uppercase tracking-widest">
                                    <i class="fa-solid fa-file-lines mr-2 text-[#b89d5f]"></i> Lời bài hát
                                </div>
                            </div>

                            <!-- Hiệu ứng thanh kẻ chạy khi hover -->
                            <div class="mt-4 w-0 group-hover:w-full h-[1px] bg-gradient-to-r from-[#b89d5f] to-transparent transition-all duration-500"></div>
                        </div>
                    </a>

                    <!-- Số thứ tự lớn mờ phía sau (Background decoration) -->
                    <div class="absolute -bottom-4 -right-2 text-white/5 text-8xl font-black italic pointer-events-none select-none group-hover:text-white/10 transition-colors duration-500">
                        {{ sprintf('%02d', $song->order_index ?? $index + 1) }}
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <i class="fa-solid fa-music text-6xl text-white/10 mb-4"></i>
                    <p class="text-gray-500 uppercase font-bold tracking-widest">Không tìm thấy bài hát nào</p>
                </div>
            @endforelse
        </div>

        <!-- FOOTER TRANG TRÍ -->
        <div class="mt-24 text-center">
            <div class="inline-block p-1 border border-white/5 rounded-2xl bg-white/5">
                <div class="px-8 py-4 border border-white/10 rounded-xl">
                    <p class="text-gray-400 text-[9px] uppercase font-black tracking-[0.5em]">Hệ thống huấn luyện điện tử - Sư đoàn 390</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('style')
<style>
    /* Chỉnh sửa font chữ nếu cần hoặc thêm các hiệu ứng mượt mà */
    body {
        background-color: #080d08;
    }
    
    /* Tùy chỉnh thanh cuộn cho chuyên nghiệp */
    ::-webkit-scrollbar {
        width: 6px;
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

    /* Hiệu ứng bóng đổ Tactical */
    .shadow-2xl {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
    }
</style>
@endsection