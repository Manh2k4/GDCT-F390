<div x-show="tab === 'video'" x-transition>
    @forelse($videos as $video)
        <div class="bg-black rounded-2xl overflow-hidden aspect-video mb-4">
            <video class="w-full h-full" controls>
                <source src="{{ $video->file_url }}" type="video/mp4">
            </video>
        </div>
    @empty
        <p class="text-center text-gray-400 py-10">Bài giảng này chưa có video.</p>
    @endforelse
</div>
