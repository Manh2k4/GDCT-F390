<!-- Load PDF.js từ CDN ổn định nhất -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf_viewer.min.css">

<style>
    #pdf-canvas {
        direction: ltr;
        display: block;
        margin: 0 auto;
        max-width: 100%;
        height: auto !important;
        /* Quan trọng để không bị méo */
    }

    .pdf-container {
        background-color: #333;
        overflow: auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div x-show="tab === 'slide'" x-data="pdfViewer('{{ $slides->first()->stream_url ?? '' }}')" x-init="initPdf()" class="space-y-4">

    <div x-show="errorMessage" class="bg-red-100 border-l-4 border-red-500 p-4 mb-4">
        <p class="text-red-700 text-sm font-bold" x-text="'LỖI: ' + errorMessage"></p>
        <p class="text-red-500 text-[10px]">Đường dẫn: {{ $slides->first()->stream_url ?? 'N/A' }}</p>
    </div>

    <!-- Tiêu đề & Trạng thái -->
    <div class="flex justify-between items-center">
        <h2 class="text-gray-800 font-bold text-lg uppercase">Slide bài giảng</h2>
        <template x-if="loading">
            <span class="text-blue-600 animate-pulse text-xs font-bold">ĐANG XỬ LÝ DỮ LIỆU...</span>
        </template>
    </div>

    @if ($slides->count() > 0)
        <div
            :class="fullScreen ? 'fixed inset-0 z-[9999] bg-black flex flex-col' :
                'relative bg-[#1a1a1a] rounded-xl overflow-hidden border border-gray-700 shadow-xl'">

            <!-- Viewer chính -->
            <div class="pdf-container relative flex-1" :class="fullScreen ? 'h-screen' : 'h-[600px]'">

                <!-- Loading Overlay -->
                <div x-show="loading"
                    class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-gray-900/80">
                    <div class="w-10 h-10 border-4 border-green-500 border-t-transparent rounded-full animate-spin">
                    </div>
                    <p class="mt-2 text-white text-xs uppercase tracking-widest">Đang giải mã PDF...</p>
                </div>

                <!-- Canvas -->
                <canvas id="pdf-canvas"></canvas>
            </div>

            <!-- Thanh điều khiển (Sticky Bottom) -->
            <div class="bg-gray-900 border-t border-white/10 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <button @click="prevPage()" :disabled="pageNum <= 1" class="btn-nav"><i
                            class="fa-solid fa-chevron-left"></i></button>
                    <div class="bg-black text-white px-3 py-1 rounded border border-white/20 text-sm">
                        <span x-text="pageNum" class="text-green-500 font-bold"></span> / <span
                            x-text="numPages"></span>
                    </div>
                    <button @click="nextPage()" :disabled="pageNum >= numPages" class="btn-nav"><i
                            class="fa-solid fa-chevron-right"></i></button>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center bg-black rounded-lg px-2">
                        <button @click="changeZoom(-0.2)" :disabled="!pdfDoc"
                            class="p-2 text-gray-400 hover:text-white"><i class="fa-solid fa-minus"></i></button>
                        <span class="text-xs text-white w-12 text-center font-mono"
                            x-text="Math.round(scale * 100) + '%'"></span>
                        <button @click="changeZoom(0.2)" :disabled="!pdfDoc"
                            class="p-2 text-gray-400 hover:text-white"><i class="fa-solid fa-plus"></i></button>
                    </div>

                    <button @click="toggleFullScreen()"
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-xs font-bold uppercase transition-all">
                        <i :class="fullScreen ? 'fa-solid fa-compress' : 'fa-solid fa-expand'"></i>
                        <span class="ml-2" x-text="fullScreen ? 'Thoát' : 'Toàn màn hình'"></span>
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="p-10 text-center border-2 border-dashed rounded-xl">
            <p class="text-gray-400">Không tìm thấy file PDF bài giảng.</p>
        </div>
    @endif
</div>

<script>
    function pdfViewer(pdfUrl) {
        return {
            url: pdfUrl,
            pdfDoc: null,
            pageNum: 1,
            numPages: 0,
            scale: 1.0,
            loading: false,
            fullScreen: false,
            renderTask: null,
            errorMessage: '',

            async initPdf() {
                if (!this.url) return;
                this.loading = true;
                this.errorMessage = '';

                try {
                    const pdfjsLib = window['pdfjs-dist/build/pdf'];
                    pdfjsLib.GlobalWorkerOptions.workerSrc =
                        'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                    const response = await fetch(this.url);

                    if (!response.ok) {
                        // Nếu lỗi, cố gắng đọc nội dung JSON lỗi từ Laravel để hiển thị
                        const errorData = await response.json().catch(() => ({}));
                        throw new Error(errorData.error || `Lỗi hệ thống (${response.status})`);
                    }

                    const blob = await response.blob();
                    const blobUrl = URL.createObjectURL(blob);

                    const loadingTask = pdfjsLib.getDocument(blobUrl);
                    this.pdfDoc = await loadingTask.promise;
                    this.numPages = this.pdfDoc.numPages;

                    await this.$nextTick();
                    await this.fitToWidth();

                } catch (error) {
                    console.error("PDF Loading Error:", error);
                    this.errorMessage = error.message; // Sẽ hiển thị: "File không tồn tại trên đĩa"
                    this.pdfDoc = null;
                } finally {
                    this.loading = false;
                }
            },

            async renderPage(num) {
                // Kiểm tra "phòng thủ" - Dứt điểm lỗi 'reading getPage'
                if (!this.pdfDoc) return;

                if (this.renderTask) {
                    await this.renderTask.cancel();
                }

                try {
                    const page = await this.pdfDoc.getPage(num);
                    const canvas = document.getElementById('pdf-canvas');
                    if (!canvas) return;

                    const ctx = canvas.getContext('2d', {
                        alpha: false
                    });
                    const viewport = page.getViewport({
                        scale: this.scale
                    });

                    const outputScale = window.devicePixelRatio || 1;
                    canvas.width = Math.floor(viewport.width * outputScale);
                    canvas.height = Math.floor(viewport.height * outputScale);
                    canvas.style.width = Math.floor(viewport.width) + "px";
                    canvas.style.height = Math.floor(viewport.height) + "px";

                    const renderContext = {
                        canvasContext: ctx,
                        viewport: viewport,
                        transform: outputScale !== 1 ? [outputScale, 0, 0, outputScale, 0, 0] : null
                    };

                    this.renderTask = page.render(renderContext);
                    await this.renderTask.promise;
                } catch (err) {
                    if (err.name !== 'RenderingCancelledException') console.error(err);
                }
            },

            async fitToWidth() {
                if (!this.pdfDoc) return;
                const page = await this.pdfDoc.getPage(1);
                const container = document.querySelector('.pdf-container');
                if (container) {
                    const viewport = page.getViewport({
                        scale: 1
                    });
                    this.scale = (container.clientWidth - 20) / viewport.width;
                    await this.renderPage(this.pageNum);
                }
            },

            changeZoom(delta) {
                if (!this.pdfDoc) return; // Chống crash khi bấm nút zoom mà chưa load xong
                this.scale = Math.min(Math.max(0.5, this.scale + delta), 3.0);
                this.renderPage(this.pageNum);
            },

            prevPage() {
                if (!this.pdfDoc || this.pageNum <= 1) return;
                this.pageNum--;
                this.renderPage(this.pageNum);
            },

            nextPage() {
                if (!this.pdfDoc || this.pageNum >= this.numPages) return;
                this.pageNum++;
                this.renderPage(this.pageNum);
            },

            toggleFullScreen() {
                this.fullScreen = !this.fullScreen;
                setTimeout(() => this.fitToWidth(), 300);
            }
        }
    }
</script>

<style>
    .btn-nav {
        @apply p-2 w-10 h-10 flex items-center justify-center rounded-lg bg-gray-800 text-white hover:bg-green-600 disabled:opacity-30 disabled:hover:bg-gray-800 transition-all;
    }
</style>
