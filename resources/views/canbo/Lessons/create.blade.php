@extends('canbo.layouts.app')

@section('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        :root {
            --army-green: #2E4732;
            --army-dark: #1e2f21;
        }

        .tox-tinymce {
            border: 1px solid #dee2e6 !important;
            border-radius: 0 0 10px 10px !important;
        }

        .card-military {
            border: none;
            border-top: 5px solid var(--army-green);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        /* Custom Tabs */
        .nav-tabs-custom .nav-link {
            border: none;
            color: #666;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 8px 8px 0 0;
        }

        .nav-tabs-custom .nav-link.active {
            background-color: var(--army-green);
            color: white !important;
        }

        .tab-content-border {
            border: 1px solid #dee2e6;
            border-top: none;
            border-radius: 0 0 10px 10px;
            background: white;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <form id="lessonForm" action="{{ route('canbo.lessons.saveAll') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="lesson_id" value="{{ $lesson->id ?? '' }}">

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h3 mb-1 text-gray-800 fw-bold text-uppercase">Soạn thảo bài giảng</h1>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 shadow-sm fw-bold">
                        <i class="fas fa-save me-1"></i> LƯU BÀI GIẢNG
                    </button>
                    <a href="{{ route('canbo.lessons.index') }}" class="btn btn-outline-secondary px-3">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- CỘT TRÁI -->
                <div class="col-lg-8">
                    <div class="card card-military mb-4">
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Tiêu đề bài học <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control form-control-lg border-2"
                                    value="{{ old('title', $lesson->title ?? '') }}" placeholder="Nhập tên bài giảng..."
                                    required>
                            </div>

                            <!-- TAB NỘI DUNG VÀ TÓM TẮT -->
                            <ul class="nav nav-tabs nav-tabs-custom" id="lessonTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="content-tab" data-bs-toggle="tab"
                                        data-bs-target="#content-pane" type="button" role="tab">
                                        <i class="fas fa-book-open me-2"></i>1. NỘI DUNG CHI TIẾT
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="summary-tab" data-bs-toggle="tab"
                                        data-bs-target="#summary-pane" type="button" role="tab">
                                        <i class="fas fa-star me-2"></i>2. TÓM TẮT TỔNG HỢP
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="lessonTabContent">
                                <!-- Tab 1: Nội dung chính -->
                                <div class="tab-pane fade show active" id="content-pane" role="tabpanel">
                                    <textarea name="content_text" class="editor-tinymce">
                                        {!! old('content_text', $lesson->content_text ?? '') !!}
                                    </textarea>
                                </div>
                                <!-- Tab 2: Tóm tắt chi tiết -->
                                <div class="tab-pane fade" id="summary-pane" role="tabpanel">
                                    <textarea name="summary" class="editor-tinymce">
                                        {!! old('summary', $lesson->summary ?? '') !!}
                                    </textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CỘT PHẢI (Giữ nguyên phần upload file và danh mục) -->
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 20px;">
                        <!-- DANH MỤC -->
                        <div class="card card-military mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 fw-bold text-success text-uppercase">Phân loại & Thứ tự</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Danh mục bài giảng</label>
                                    <select name="category_id" class="form-control select2-custom" required>
                                        <option value="">-- Chọn danh mục --</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ old('category_id', $lesson->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->title_show }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label fw-bold small">Thứ tự hiển thị</label>
                                    <input type="number" name="order_index" class="form-control"
                                        value="{{ old('order_index', $lesson->order_index ?? 0) }}">
                                </div>
                            </div>
                        </div>

                        <!-- FILE ĐÍNH KÈM -->
                        <div class="card card-military mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 fw-bold text-success text-uppercase"><i class="fas fa-paperclip me-2"></i>Tài
                                    liệu đính kèm</h6>
                            </div>
                            <div class="card-body p-3">
                                <input type="file" id="fileInput" multiple style="display: none;">
                                <button type="button" class="btn btn-outline-success btn-sm w-100 mb-2"
                                    onclick="document.getElementById('fileInput').click()">
                                    <i class="fas fa-upload me-1"></i> Thêm tệp tài liệu
                                </button>

                                <div id="queue-container" style="display:none;" class="mb-3">
                                    <ul id="file-queue" class="list-group list-group-flush border rounded mb-2"></ul>

                                    <!-- THANH TIẾN TRÌNH UPLOAD -->
                                    <div id="uploadProgressContainer" style="display: none;">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-xs font-bold text-success">Đang tải lên...</span>
                                            <span id="uploadPercent" class="text-xs font-bold text-success">0%</span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div id="uploadProgressBar"
                                                class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                                                role="progressbar" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>

                                <div id="oldFilesArea">
                                    <label class="form-label fw-bold small text-muted">Tệp đã tải lên:</label>
                                    @if (isset($lesson) && $lesson->mediaAssets->count() > 0)
                                        @foreach ($lesson->mediaAssets as $media)
                                            <div
                                                class="d-flex justify-content-between align-items-center mb-1 p-2 bg-light rounded border">
                                                <span class="small text-truncate"
                                                    style="max-width: 85%">{{ $media->file_name }}</span>
                                                <a href="{{ asset($media->file_url) }}" target="_blank"
                                                    class="text-primary"><i class="fas fa-eye"></i></a>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="small text-muted text-center italic">Chưa có tệp nào.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <button type="submit" id="btnSubmit" class="btn btn-success w-100 py-3 fw-bold shadow">
                            <i class="fas fa-check-circle me-2"></i> XÁC NHẬN LƯU TẤT CẢ
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>

    <script>
        const dt = new DataTransfer();

        $(document).ready(function() {
            // 1. Khởi tạo TinyMCE
            tinymce.init({
                selector: '.editor-tinymce',
                height: 500,
                language: 'vi',
                promotion: false,
                branding: false,
                plugins: 'advlist autolink lists link image charmmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount emoticons accordion pagebreak',
                toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table image media | fullscreen preview code',
                setup: function(editor) {
                    editor.on('change', function() {
                        tinymce.triggerSave();
                    });
                }
            });

            // 2. Xử lý Chọn File
            $('#fileInput').on('change', function() {
                const queue = $('#file-queue');
                for (let i = 0; i < this.files.length; i++) {
                    const file = this.files[i];
                    dt.items.add(file);
                    queue.append(`
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 small border-0 border-bottom">
                            <span class="text-truncate" style="max-width: 80%"><i class="fas fa-file me-2 text-secondary"></i>${file.name}</span>
                            <i class="fas fa-clock text-warning"></i>
                        </li>
                    `);
                }
                $('#queue-container').show();
            });

            // 3. Submit Form với Progress Bar
            $('#lessonForm').on('submit', function(e) {
                e.preventDefault();
                tinymce.triggerSave();

                const formData = new FormData(this);

                // Xóa bỏ các file cũ nếu có trong formData (tránh trùng lặp)
                formData.delete('files[]');

                // Quan trọng: Kiểm tra xem dt.files có dữ liệu không
                if (dt.files.length > 0) {
                    for (let i = 0; i < dt.files.length; i++) {
                        formData.append('files[]', dt.files[i]);
                    }
                } else {
                    // Nếu không dùng queue mà dùng trực tiếp input file (trong trường hợp user không chọn qua nút 'Thêm tệp')
                    const fileInput = document.getElementById('fileInput');
                    if (fileInput.files.length > 0) {
                        for (let i = 0; i < fileInput.files.length; i++) {
                            formData.append('files[]', fileInput.files[i]);
                        }
                    }
                }

                // DEBUG: Xem FormData có thực sự chứa file không trước khi gửi
                for (var pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }

                const btnSubmit = $('#btnSubmit');
                const progressBar = $('#uploadProgressBar');
                const progressContainer = $('#uploadProgressContainer');
                const progressPercent = $('#uploadPercent');

                btnSubmit.prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...');
                progressContainer.show();

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    // THEO DÕI TIẾN TRÌNH TẠI ĐÂY
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = Math.round((evt.loaded / evt
                                    .total) * 100);
                                progressBar.css('width', percentComplete + '%');
                                progressPercent.text(percentComplete + '%');
                                if (percentComplete === 100) {
                                    progressPercent.text('Đang lưu vào hệ thống...');
                                }
                            }
                        }, false);
                        return xhr;
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Thành công!', response.message, 'success').then(() => {
                                window.location.href = response.redirect;
                            });
                        } else {
                            Swal.fire('Lỗi', response.message, 'error');
                            btnSubmit.prop('disabled', false).html(
                                '<i class="fas fa-check-circle me-2"></i> XÁC NHẬN LƯU TẤT CẢ'
                            );
                        }
                    },
                    error: function(xhr) {
                        btnSubmit.prop('disabled', false).html(
                            '<i class="fas fa-check-circle me-2"></i> XÁC NHẬN LƯU TẤT CẢ');
                        let msg = xhr.responseJSON?.message ||
                            'Lỗi server. Vui lòng kiểm tra lại file hoặc cấu hình php.ini';
                        Swal.fire('Lỗi hệ thống', msg, 'error');
                    }
                });
            });
        });
    </script>
@endpush
