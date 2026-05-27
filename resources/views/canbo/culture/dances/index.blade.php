@extends('canbo.layouts.app')

@section('style')
    <style>
        :root {
            --army-dark: #0d210d;
            --army-green: #1a3a1a;
            --gold: #b89d5f;
            --gold-light: #e3c379;
        }

        /* Header & Stats */
        .page-header {
            background: linear-gradient(135deg, var(--army-dark) 0%, #163016 100%);
            padding: 2rem;
            border-radius: 15px;
            color: white;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-card-modern {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(184, 157, 95, 0.3);
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            background: var(--gold);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--army-dark);
            font-size: 1.2rem;
        }

        /* Table/Card Styling */
        .main-card-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: none;
            overflow: hidden;
        }

        .table-modern thead {
            background: #f8f9fa;
        }

        .table-modern th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            color: #666;
            border: none;
            padding: 1.2rem 1rem;
        }

        .dance-row {
            transition: all 0.2s;
            border-bottom: 1px solid #f1f1f1;
        }

        .dance-row:hover {
            background-color: #fcfdfc;
        }

        /* Video Preview */
        .video-wrapper {
            position: relative;
            width: 130px;
            height: 75px;
            border-radius: 10px;
            overflow: hidden;
            background: #000;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .video-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.6;
        }

        .play-btn-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 1.5rem;
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            transition: 0.3s;
        }

        .video-wrapper:hover .play-btn-overlay {
            transform: translate(-50%, -50%) scale(1.2);
            color: var(--gold);
        }

        /* Slider Images */
        .steps-preview {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .step-img-box {
            width: 45px;
            height: 45px;
            border-radius: 6px;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            cursor: zoom-in;
            transition: 0.2s;
        }

        .step-img-box:hover {
            transform: translateY(-3px);
            border-color: var(--gold);
        }

        .more-steps {
            width: 45px;
            height: 45px;
            border-radius: 6px;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
            color: #666;
        }

        /* Actions */
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            border: 1px solid transparent;
        }

        .btn-edit {
            color: #0056b3;
            background: #eef4ff;
        }

        .btn-edit:hover {
            background: #0056b3;
            color: white;
        }

        .btn-delete {
            color: #dc3545;
            background: #fff5f5;
        }

        .btn-delete:hover {
            background: #dc3545;
            color: white;
        }

        .dance-title {
            font-weight: 800;
            color: var(--army-dark);
            font-size: 1rem;
        }

        .badge-video {
            font-size: 0.7rem;
            padding: 4px 8px;
            border-radius: 6px;
            background: #e9ecef;
            color: #495057;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">

        <!-- Header Section -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="h3 mb-1 fw-black text-uppercase tracking-tight">5 Điệu vũ Quân đội</h1>
                    <p class="opacity-75 small mb-0">Hệ thống quản lý nội dung số - Sư đoàn bộ binh 390</p>
                </div>
                <div class="col-md-5 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('canbo.culture.dances.create') }}"
                        class="btn btn-warning fw-bold px-4 rounded-pill shadow-sm">
                        <i class="fas fa-plus-circle me-2"></i> THÊM ĐIỆU VŨ
                    </a>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="stat-card-modern">
                        <div class="stat-icon"><i class="fas fa-video"></i></div>
                        <div>
                            <div class="small opacity-75">Video bài tập</div>
                            <div class="fw-bold fs-5">{{ $stats['dances_has_video'] }}/5 <span class="small fw-normal">đã
                                    nạp</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-card-container">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Thứ tự</th>
                            <th>Nội dung hướng dẫn</th>
                            <th>Tên điệu vũ quân đội</th>
                            <th class="text-center">Quản lý</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dances as $index => $dance)
                            <tr class="dance-row">
                                <td class="ps-4">
                                    <span class="text-muted fw-bold">#0{{ $index + 1 }}</span>
                                </td>
                                <td>
                                    @if ($dance->video_path)
                                        <div class="video-wrapper"
                                            onclick="showVideo('{{ asset('storage/' . $dance->video_path) }}', '{{ $dance->title }}')">
                                            <img src="{{ $dance->image_path ? asset('storage/' . $dance->image_path) : asset('assets/img/video-bg.jpg') }}"
                                                alt="">
                                                <span>Click vào để xem video</span>
                                            <div class="play-btn-overlay">
                                                <i class="fas fa-play-circle"></i>
                                            </div>
                                        </div>
                                    @else
                                        <div
                                            class="video-wrapper bg-light d-flex align-items-center justify-content-center border">
                                            <span class="text-muted small">Chưa có video</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="dance-title">{{ $dance->title }}</div>
                                    <div class="mt-1">
                                        <span class="badge-video"><i class="fas fa-check-circle me-1 text-success"></i>
                                            Video HD</span>
                                        <span class="badge-video"><i class="fas fa-images me-1 text-primary"></i>
                                            {{ count($dance->slider_images ?? []) }} ảnh</span>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('canbo.culture.dances.edit', $dance->id) }}"
                                            class="btn-action btn-edit" title="Chỉnh sửa nội dung">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn-action btn-delete"
                                            onclick="confirmDelete('{{ route('canbo.culture.dances.destroy', $dance->id) }}')"
                                            title="Xóa điệu vũ">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals (Giữ nguyên logic của bạn nhưng tinh chỉnh CSS) -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-transparent border-0 shadow-none text-center">
                <button type="button" class="btn-close btn-close-white ms-auto mb-2" data-bs-dismiss="modal"></button>
                <img id="previewImage" src="" class="img-fluid rounded-4 shadow-lg border border-white border-4">
            </div>
        </div>
    </div>

    <div class="modal fade" id="videoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 bg-black overflow-hidden">
                <div class="modal-header border-0 py-3 px-4 bg-dark">
                    <h6 class="modal-title text-white fw-bold mb-0" id="videoTitle"></h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <video id="previewVideo" controls controlsList="nodownload">
                            <source src="" type="video/mp4">
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="deleteForm" method="POST" style="display:none;">@csrf @method('DELETE')</form>
@endsection

@push('scripts')
    <script>
        window.showImage = function(url) {
            document.getElementById('previewImage').src = url;
            new bootstrap.Modal(document.getElementById('imageModal')).show();
        };

        window.showVideo = function(url, title) {
            const videoElement = document.getElementById('previewVideo');
            document.getElementById('videoTitle').innerText = title;
            videoElement.src = url;
            videoElement.load();
            new bootstrap.Modal(document.getElementById('videoModal')).show();
        };

        document.getElementById('videoModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('previewVideo').pause();
        });

        window.confirmDelete = function(url) {
            Swal.fire({
                title: 'Xác nhận xóa?',
                text: "Dữ liệu video và hình ảnh sẽ bị xóa vĩnh viễn khỏi hệ thống!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Đồng ý xóa',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.getElementById('deleteForm');
                    form.action = url;
                    form.submit();
                }
            })
        };
    </script>
@endpush
