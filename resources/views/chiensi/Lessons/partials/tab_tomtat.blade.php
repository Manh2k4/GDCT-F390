<div x-show="tab === 'tomtat'" x-transition:enter="transition ease-out duration-300" class="max-w-4xl mx-auto">
    <!-- Header của bản tóm tắt -->
    <div class="flex items-center justify-between mb-6 border-b-2 border-emerald-800 pb-3">
        <div class="flex items-center">
            <div class="bg-emerald-800 text-white p-2 rounded-lg mr-3">
                <i class="fa-solid fa-file-contract text-lg"></i>
            </div>
            <h2 class="text-emerald-900 font-bold text-xl uppercase tracking-tight">Tóm tắt nội dung bài học</h2>
        </div>
        <button onclick="window.print()"
            class="flex items-center gap-2 bg-white border border-emerald-700 text-emerald-700 px-3 py-1.5 rounded-md text-xs font-bold hover:bg-emerald-50 transition-all shadow-sm">
            <i class="fa-solid fa-print"></i> IN BẢN TÓM TẮT
        </button>
    </div>

    <!-- Nội dung bản tóm tắt -->
    <div class="relative bg-white border border-gray-200 rounded-xl shadow-md overflow-hidden min-h-[500px]">
        <!-- Đường chỉ đỏ/xanh bên lề tạo cảm giác văn kiện chính quy -->
        <div class="absolute top-0 left-0 w-2 h-full bg-emerald-700"></div>

        <div class="p-8 md:p-12">
            <!-- Phần hiển thị nội dung từ Text Editor -->
            <div class="summary-content prose prose-slate max-w-none">
                {{-- 
                   QUAN TRỌNG: Dùng {!! !!} để render HTML từ database. 
                   Giả sử biến truyền xuống là $lesson->summary 
                --}}
                {!! $lesson->summary ?? '<p class="text-gray-400 italic">Chưa có nội dung tóm tắt cho bài giảng này.</p>' !!}
            </div>
        </div>

        <!-- Chân trang của bản tóm tắt -->
        <div class="bg-gray-50 border-t border-gray-100 px-8 py-4 flex justify-between items-center mt-4">
            <span class="text-[10px] text-gray-400 uppercase font-semibold">Tài liệu học tập nội bộ - Quân đội nhân dân
                Việt Nam</span>
            <span class="text-[10px] text-gray-400 uppercase font-semibold">Trang 1/1</span>
        </div>
    </div>

    <!-- Ghi chú nhắc nhở -->
    <div class="mt-6 flex items-center gap-3 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-r-lg">
        <i class="fa-solid fa-circle-info text-amber-600 text-lg"></i>
        <p class="text-xs text-amber-800 leading-relaxed">
            <strong>Hướng dẫn học tập:</strong> Các chiến sĩ cần đọc kỹ phần tóm tắt này để nắm vững các nội dung cốt
            lõi của bài giảng trước khi thực hiện bài kiểm tra đánh giá.
        </p>
    </div>
</div>

<style>
    /* Custom style để "đẹp hóa" nội dung từ TinyMCE đổ ra */
    .summary-content {
        line-height: 1.8;
        font-family: 'Times New Roman', Times, serif;
        /* Tạo cảm giác văn kiện chính thống */
        font-size: 1.1rem;
        color: #1a202c;
    }

    .summary-content h1,
    .summary-content h2,
    .summary-content h3 {
        color: #064e3b;
        /* Emerald 900 */
        font-weight: bold;
        text-transform: uppercase;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }

    .summary-content p {
        margin-bottom: 1rem;
        text-align: justify;
    }

    .summary-content ul {
        list-style-type: none;
        padding-left: 0;
    }

    .summary-content ul li {
        position: relative;
        padding-left: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .summary-content ul li::before {
        content: "\f058";
        /* Font Awesome Check Circle */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        color: #059669;
        /* Emerald 600 */
    }

    /* Ẩn các thành phần khác khi in */
    @media print {
        body * {
            visibility: hidden;
        }

        .summary-content,
        .summary-content * {
            visibility: visible;
        }

        .summary-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
</style>
