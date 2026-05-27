@extends('canbo.layouts.app')

@section('style')
    <style>
        :root {
            --army-green: #0d210d;
            --army-gold: #b89d5f;
        }

        .card-military {
            border: none;
            border-top: 5px solid var(--army-green);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        }

        .form-label {
            font-weight: 700;
            font-size: 0.85rem;
            text-uppercase: tracking-wider;
            color: #333;
        }

        /* Style cho trình soạn thảo ghi chú */
        .notes-editor .tox-tinymce {
            border-radius: 8px !important;
            border: 2px solid #e9ecef !important;
        }

        .video-preview-container {
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            aspect-ratio: 16 / 9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sticky-top-card {
            position: sticky;
            top: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold text-uppercase">
                    {{ isset($dance) ? 'Chỉnh sửa điệu vũ' : 'Thêm điệu vũ mới' }}
                </h1>
                <p class="text-muted small">Thiết lập hướng dẫn kỹ thuật cho 5 điệu vũ quân đội quy định</p>
            </div>
            <a href="{{ route('canbo.culture.dances.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>

        <form
            action="{{ isset($dance) ? route('canbo.culture.dances.update', $dance->id) : route('canbo.culture.dances.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if (isset($dance))
                @method('POST')
            @endif

            <div class="row">
                <!-- CỘT TRÁI: THÔNG TIN KỸ THUẬT -->
                <div class="col-lg-8">
                    <div class="card card-military mb-4">
                        <div class="card-body p-4">
                            <!-- Tên điệu vũ -->
                            <div class="mb-4">
                                <label class="form-label">Tên điệu vũ quân đội <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control form-control-lg border-2"
                                    value="{{ old('title', $dance->title ?? '') }}"
                                    placeholder="Ví dụ: Điệu Vũ Hành Quân..." required>
                            </div>

                            <!-- CHỌN SLIDE ẢNH BƯỚC TẬP LUYỆN -->
                            <div class="mb-0">
                                <label class="form-label text-primary">
                                    <i class="fas fa-images me-1"></i> Slide các bước tập luyện (Ảnh hướng dẫn) <span
                                        class="text-danger">*</span>
                                </label>

                                <div class="border-2 border-dashed rounded-3 p-4 bg-light text-center mb-3">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h6 class="fw-bold">Tải lên các bước ảnh hướng dẫn</h6>
                                    <p class="text-muted small">Chọn nhiều ảnh cùng lúc để tạo thành slide chuyển động</p>
                                    <input type="file" name="slider_images[]" class="form-control" multiple
                                        accept="image/*">
                                </div>

                                <!-- HIỂN THỊ CÁC ẢNH ĐÃ TẢI LÊN (Chế độ Edit) -->
                                @if (isset($dance) && $dance->slider_images)
                                    <div class="mt-3">
                                        <label class="form-label small text-muted">Slide hiện tại:</label>
                                        <div class="row g-2">
                                            @foreach ($dance->slider_images as $img)
                                                <div class="col-3 col-md-2">
                                                    <div class="position-relative">
                                                        <img src="{{ asset('storage/' . $img) }}"
                                                            class="img-thumbnail rounded shadow-sm"
                                                            style="height: 80px; width: 100%; object-fit: cover;">
                                                        <span
                                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                                                            {{ $loop->iteration }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="alert alert-info py-2 px-3 mt-3 mb-0 small">
                                            <i class="fas fa-info-circle me-1"></i> Lưu ý: Khi tải ảnh mới lên, hệ thống sẽ
                                            thay thế toàn bộ slide cũ.
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CỘT PHẢI: VIDEO & THỨ TỰ -->
                <div class="col-lg-4">
                    <div class="sticky-top-card">
                        <!-- Thứ tự -->
                        <div class="card card-military mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 fw-bold text-success text-uppercase">Phân loại</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-0">
                                    <label class="form-label small">Thứ tự điệu vũ (1 - 5)</label>
                                    <input type="number" name="order_index" class="form-control"
                                        value="{{ old('order_index', $dance->order_index ?? 1) }}" min="1"
                                        max="5">
                                </div>
                            </div>
                        </div>

                        <!-- File Video hướng dẫn -->
                        <div class="card card-military mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 fw-bold text-success text-uppercase"><i class="fas fa-video me-2"></i>Video
                                    hướng dẫn (MP4)</h6>
                            </div>
                            <div class="card-body">
                                @if (isset($dance) && $dance->video_path)
                                    <div class="mb-3 video-preview-container shadow-sm">
                                        <video controls class="w-100">
                                            <source src="{{ asset('storage/' . $dance->video_path) }}" type="video/mp4">
                                            Trình duyệt của bạn không hỗ trợ video.
                                        </video>
                                    </div>
                                    <div class="text-center mb-3">
                                        <span class="badge bg-gold-light p-2 w-100 text-dark border">
                                            <i class="fas fa-check-circle me-1"></i> Đã có video trên hệ thống
                                        </span>
                                    </div>
                                @else
                                    <div class="mb-3 video-preview-container bg-light border border-dashed text-muted">
                                        <div class="text-center">
                                            <i class="fas fa-video-slash fa-2x mb-2"></i>
                                            <p class="small mb-0">Chưa có video hướng dẫn</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-2">
                                    <label class="form-label small">Chọn video mới:</label>
                                    <input type="file" name="video" class="form-control form-control-sm"
                                        accept=".mp4,.mov,.avi">
                                </div>
                                <div class="alert alert-warning p-2 mb-0" style="font-size: 10px;">
                                    <i class="fas fa-exclamation-triangle"></i> Lưu ý: Dung lượng video tối đa 100MB. Khuyên
                                    dùng định dạng MP4 để hỗ trợ tốt nhất trên mọi thiết bị.
                                </div>
                            </div>
                        </div>

                        <!-- Nút hành động -->
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm fw-bold uppercase py-3">
                            <i class="fas fa-save me-2"></i> Lưu điệu vũ
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
    <script>
        $(document).ready(function() {
            tinymce.init({
                selector: '#notes-editor',
                height: 450,
                language: 'vi',
                plugins: 'advlist autolink lists link charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime table help wordcount',
                toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
                menubar: false,
                content_style: `
                body { 
                    font-family: 'Helvetica', Arial, sans-serif; 
                    font-size: 15px; 
                    line-height: 1.6; 
                    color: #333;
                    padding: 15px;
                }
                h3 { color: #0d210d; border-bottom: 1px solid #eee; padding-bottom: 5px; }
            `,
                setup: function(editor) {
                    editor.on('change', function() {
                        tinymce.triggerSave();
                    });
                }
            });
        });
        $('input[name="slider_images[]"]').on('change', function() {
            // Code xử lý preview ảnh nếu cần thiết
        });
    </script>
@endpush
