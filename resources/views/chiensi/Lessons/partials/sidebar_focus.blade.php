<div class="col-span-12 lg:col-span-4">
    <!-- Thêm class sticky và top-6 (cách đỉnh màn hình 24px) -->
    <div class="sticky top-6 space-y-6">
        <div class="mt-6 bg-[#1a2e1a] rounded-2xl p-5 border border-white/10 shadow-2xl">
            <h3 class="font-bold text-white/50 mb-4 flex items-center uppercase text-[10px] tracking-[0.2em]">
                <i class="fa-regular fa-star mr-2"></i> Nhiệm vụ bài học
            </h3>

            <div class="flex gap-3">

                <!-- Nút Làm bài kiểm tra -->
                @php $quiz = $lesson->quizzes->first(); @endphp

                <a href="{{ $quiz ? route('chiensi.exam.show', $quiz->id) : 'javascript:void(0)' }}"
                    :class="isAllViewed && {{ $quiz ? 'true' : 'false' }} ?
                        'bg-green-600 hover:bg-green-500 text-white shadow-lg' :
                        'bg-white/5 text-white/20 border border-white/5 cursor-not-allowed'"
                    class="flex-[1.5] flex flex-col items-center justify-center p-4 rounded-xl transition-all duration-500 group relative">

                    <i class="fa-solid fa-file-pen text-2xl mb-2"></i> 
                    <span class="text-xs font-black uppercase tracking-widest">
                        {{ $quiz ? 'Làm Bài Kiểm Tra' : 'Chưa có bộ đề' }}
                    </span>

                    <template x-if="!isAllViewed">
                        <p class="text-[8px] mt-2 uppercase opacity-50 tracking-tighter">Hoàn thành bài học để mở</p>
                    </template>
                </a>
            </div>
        </div>
    </div>
</div>
<style>
    @media (min-width: 1024px) {

        /* Chỉ ghim trên màn hình máy tính (lg) */
        .lg\:col-span-4 {
            align-self: start;
        }
    }

    /* Tùy chỉnh thanh cuộn nếu sidebar quá dài so với màn hình */
    .sticky {
        max-height: calc(100vh - 40px);
        /* Đảm bảo không dài quá màn hình */
        overflow-y: auto;
        scrollbar-width: none;
        /* Ẩn thanh cuộn trên Firefox */
    }

    .sticky::-webkit-scrollbar {
        display: none;
        /* Ẩn thanh cuộn trên Chrome/Safari */
    }

    /* Hiệu ứng checkmark xuất hiện */
    .animate-bounce-in {
        animation: bounceIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    @keyframes bounceIn {
        0% {
            transform: scale(0);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* Nút làm bài khi bị disabled */
    button:disabled {
        filter: grayscale(1);
    }

    /* Tab đang hoạt động */
    .active-tab {
        color: #059669 !important;
        border-bottom: 2px solid #059669;
        background-color: rgba(16, 185, 129, 0.05);
    }
</style>
