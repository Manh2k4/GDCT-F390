<div class="space-y-3">
    @foreach ($documents as $doc)
        <div class="flex items-center justify-between p-3 border border-gray-100 rounded-xl group">
            <div class="flex items-center overflow-hidden">
                <div
                    class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center text-white mr-3 text-xs flex-shrink-0">
                    <i class="fa-solid fa-file"></i>
                </div>
                <div class="overflow-hidden">
                    <p class="text-[11px] font-bold text-gray-700 truncate">{{ $doc->file_name }}</p>
                    <p class="text-[9px] text-gray-400 uppercase">{{ $doc->file_type }}</p>
                </div>
            </div>
            <a href="{{ $doc->file_url }}" download class="text-gray-300 hover:text-green-700 p-2">
                <i class="fa-solid fa-download"></i>
            </a>
        </div>
    @endforeach
</div>
