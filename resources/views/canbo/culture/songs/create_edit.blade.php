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

        /* Style riêng cho trình soạn thảo lời bài hát */
        .lyrics-editor .tox-tinymce {
            border-radius: 8px !important;
            border: 2px solid #e9ecef !important;
        }

        .file-preview {
            background: #f8f9fa;
            border: 1px dashed #dee2e6;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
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
                    {{ isset($song) ? 'Chỉnh sửa bài hát' : 'Thêm bài hát quy định' }}
                </h1>
                <p class="text-muted small">Quản lý nội dung 15 bài hát quy định trong Quân đội</p>
            </div>
            <a href="{{ route('canbo.culture.songs.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>

        <!-- Form xử lý cả Create và Edit -->
        <form
            action="{{ isset($song) ? route('canbo.culture.songs.update', $song->id) : route('canbo.culture.songs.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if (isset($song))
                @method('POST')
            @endif

            <div class="row">
                <!-- CỘT TRÁI: NỘI DUNG CHÍNH -->
                <div class="col-lg-8">
                    <div class="card card-military mb-4">
                        <div class="card-body p-4">
                            <!-- Tiêu đề -->
                            <div class="mb-4">
                                <label class="form-label">Tên bài hát <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control form-control-lg border-2"
                                    value="{{ old('title', $song->title ?? '') }}" placeholder="Nhập tên bài hát..."
                                    required>
                            </div>

                            <!-- Lời bài hát (Sử dụng TinyMCE) -->
                            <div class="mb-0 lyrics-editor">
                                <label class="form-label text-success">
                                    <i class="fas fa-music me-1"></i> Lời bài hát (Trình bày theo khổ thơ) <span
                                        class="text-danger">*</span>
                                </label>
                                <textarea name="lyrics" id="lyrics-editor">
                                {!! old('lyrics', $song->lyrics ?? '') !!}
                            </textarea>
                                <div class="form-text mt-2 italic small">
                                    <i class="fas fa-info-circle"></i> Mẹo: Nhấn Shift + Enter để xuống dòng sát nhau, nhấn
                                    Enter để phân khổ thơ.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CỘT PHẢI: TỆP ĐÍNH KÈM & THÔNG SỐ -->
                <div class="col-lg-4">
                    <div class="sticky-top-card">
                        <!-- Phân loại & Thứ tự -->
                        <div class="card card-military mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 fw-bold text-success text-uppercase">Thông tin chung</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-0">
                                    <label class="form-label small">Số thứ tự (1 - 15)</label>
                                    <input type="number" name="order_index" class="form-control"
                                        value="{{ old('order_index', $song->order_index ?? 1) }}" min="1"
                                        max="15">
                                </div>
                            </div>
                        </div>

                        <!-- File Âm thanh (MP3) -->
                        <div class="card card-military mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 fw-bold text-success text-uppercase"><i
                                        class="fas fa-volume-up me-2"></i>File nhạc (MP3)</h6>
                            </div>
                            <div class="card-body">
                                @if (isset($song) && $song->audio_path)
                                    <div class="mb-3 p-2 border rounded bg-light">
                                        <audio controls class="w-100" style="height: 30px;">
                                            <source src="{{ asset('storage/' . $song->audio_path) }}" type="audio/mpeg">
                                        </audio>
                                        <div class="text-[10px] text-muted mt-1 text-center">File hiện tại:
                                            {{ basename($song->audio_path) }}</div>
                                    </div>
                                @endif
                                <input type="file" name="audio" class="form-control form-control-sm"
                                    accept=".mp3,audio/*">
                                <p class="form-text small mb-0 mt-2">Dung lượng tối đa: 20MB</p>
                            </div>
                        </div>

                        <!-- Hình ảnh bản nhạc -->
                        <div class="card card-military mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 fw-bold text-success text-uppercase"><i class="fas fa-image me-2"></i>Ảnh bản
                                    nhạc/Ký xướng âm</h6>
                            </div>
                            <div class="card-body">
                                @if (isset($song) && $song->image_path)
                                    <div class="mb-3 text-center">
                                        <img src="{{ asset('storage/' . $song->image_path) }}"
                                            class="img-fluid rounded border" style="max-height: 150px;">
                                    </div>
                                @endif
                                <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                                <p class="form-text small mb-0 mt-2">Định dạng: JPG, PNG. Tối đa 5MB</p>
                            </div>
                        </div>

                        <!-- Nút lưu -->
                        <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm fw-bold uppercase py-3">
                            <i class="fas fa-save me-2"></i> Lưu bài hát
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <!-- Nhúng TinyMCE -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
    <script>
        $(document).ready(function() {
            tinymce.init({
                selector: '#lyrics-editor',
                height: 500,
                language: 'vi',
                plugins: 'advlist autolink lists link charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime table help wordcount',
                toolbar: 'undo redo | bold italic underline | aligncenter alignleft alignright | removeformat | help',
                menubar: false, // Ẩn thanh menu để gọn hơn
                content_style: `
                body { 
                    font-family: 'Times New Roman', Times, serif; 
                    font-size: 16px; 
                    line-height: 1.6; 
                    text-align: center; /* Lời bài hát thường căn giữa */
                    padding: 20px;
                }
            `,
                setup: function(editor) {
                    editor.on('change', function() {
                        tinymce.triggerSave();
                    });
                }
            });
        });
    </script>
@endpush
