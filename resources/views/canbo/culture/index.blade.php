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
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
        }

        /* Thumbnail bản nhạc */
        .img-thumbnail-custom {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid #eee;
        }

        .img-thumbnail-custom:hover {
            transform: scale(1.05);
            border-color: var(--army-gold);
        }

        /* Trình phát nhạc gọn */
        .slim-player {
            height: 32px;
            width: 200px;
            border-radius: 20px;
        }

        /* Tóm tắt lời bài hát - QUAN TRỌNG */
        .lyrics-summary {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            /* HIỂN THỊ ĐÚNG 2 DÒNG */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;

            font-size: 0.8rem;
            line-height: 1.5;
            /* Giúp tính toán chiều cao dòng chuẩn hơn */
            color: #666;
            font-style: italic;
            cursor: pointer;
            max-width: 300px;
            /* Giới hạn độ rộng để bảng không bị phình */
        }

        .lyrics-summary:hover {
            color: var(--army-green);
            text-decoration: underline;
        }

        .nav-tabs-military .nav-link {
            border: none;
            font-weight: 700;
            color: #666;
            padding: 12px 25px;
        }

        .nav-tabs-military .nav-link.active {
            background: var(--army-green);
            color: white !important;
            border-radius: 10px;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.2s;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800 fw-black text-uppercase">Văn hóa Quân đội</h1>
                <p class="text-muted small mb-0">Quản lý 15 bài hát quy định và 5 điệu vũ chính thức</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('canbo.culture.songs.create') }}" class="btn btn-success shadow-sm rounded-pill px-4">
                    <i class="fas fa-plus-circle me-2"></i> THÊM BÀI HÁT
                </a>
                <a href="{{ route('canbo.culture.dances.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
                    <i class="fas fa-plus-circle me-2"></i> THÊM ĐIỆU VŨ
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card card-military p-3 border-start border-4 border-success">
                    <div class="text-xs font-bold text-muted uppercase">Bài hát đã nạp</div>
                    <div class="h4 mb-0 font-weight-bold">{{ $stats['songs_has_audio'] }}/15</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-military p-3 border-start border-4 border-primary">
                    <div class="text-xs font-bold text-muted uppercase">Điệu vũ đã nạp</div>
                    <div class="h4 mb-0 font-weight-bold">{{ $stats['dances_has_video'] }}/5</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="card card-military overflow-hidden">
            <div class="card-header bg-white pt-3 border-0">
                <ul class="nav nav-tabs nav-tabs-military border-0" id="myTab">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#songs-panel">15 BÀI HÁT QUY
                            ĐỊNH</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#dances-panel">5 ĐIỆU VŨ QUÂN
                            ĐỘI</a></li>
                </ul>
            </div>

            <div class="card-body p-0">
                <div class="tab-content">
                    <!-- TAB BÀI HÁT -->
                    <div class="tab-pane fade show active" id="songs-panel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4" width="60">STT</th>
                                        <th width="100">Bản nhạc</th>
                                        <th width="200">Tên bài hát</th>
                                        <th width="220">Nghe trước (MP3)</th>
                                        <th class="text-center" width="120">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($songs as $index => $song)
                                        <tr>
                                            <td class="ps-4 fw-bold text-muted">{{ $index + 1 }}</td>

                                            <td>
                                                @if ($song->image_path)
                                                    <img src="{{ asset('storage/' . $song->image_path) }}"
                                                        class="img-thumbnail-custom"
                                                        onclick="showImage('{{ asset('storage/' . $song->image_path) }}')">
                                                @else
                                                    <div
                                                        class="img-thumbnail-custom bg-light d-flex align-items-center justify-content-center text-muted">
                                                        <i class="fas fa-image"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $song->title }}</div>
                                                <small class="text-muted">Cập nhật:
                                                    {{ $song->updated_at->format('d/m/Y') }}</small>
                                            </td>
                                            <td>
                                                @if ($song->audio_path)
                                                    <audio controls class="slim-player">
                                                        <source src="{{ asset('storage/' . $song->audio_path) }}"
                                                            type="audio/mpeg">
                                                    </audio>
                                                @else
                                                    <span class="text-xs italic text-muted">Chưa có audio</span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{ route('canbo.culture.songs.edit', $song->id) }}"
                                                        class="btn-action border border-primary text-primary"
                                                        title="Sửa"><i class="fas fa-edit"></i></a>
                                                    <button type="button"
                                                        class="btn-action border border-danger text-danger"
                                                        onclick="confirmDelete('{{ route('canbo.culture.songs.destroy', $song->id) }}')"
                                                        title="Xóa"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB ĐIỆU VŨ -->
                    <div class="tab-pane fade" id="dances-panel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4" width="60">STT</th>
                                        <th width="140">Video hướng dẫn</th>
                                        <th>Tên điệu vũ</th>
                                        <th width="300">Slide hướng dẫn (Các bước tập)</th>
                                        <th class="text-center" width="120">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dances as $index => $dance)
                                        <tr>
                                            <td class="ps-4 fw-bold text-muted">{{ $index + 1 }}</td>

                                            <td>
                                                @if ($dance->video_path)
                                                    <div class="video-preview-trigger shadow-sm"
                                                        onclick="showVideo('{{ asset('storage/' . $dance->video_path) }}', '{{ $dance->title }}')">
                                                        <div class="play-overlay">
                                                            <i class="fas fa-play text-white"></i>
                                                        </div>
                                                        <!-- Thumbnail giả lập hoặc icon -->
                                                        <div class="video-placeholder bg-dark rounded">
                                                            <i class="fas fa-video text-white-50"></i>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="badge bg-light text-muted border px-2 py-1">Chưa có
                                                        video</span>
                                                @endif
                                            </td>

                                            <td class="fw-bold text-army">{{ $dance->title }}</td>

                                            <!-- PHẦN HIỂN THỊ SLIDE ẢNH -->
                                            <td>
                                                @if ($dance->slider_images && is_array($dance->slider_images))
                                                    <div class="d-flex align-items-center gap-1">
                                                        @foreach (array_slice($dance->slider_images, 0, 4) as $img)
                                                            @php $imgUrl = asset('storage/' . $img); @endphp
                                                            <div class="position-relative img-hover-zoom">
                                                                <img src="{{ $imgUrl }}"
                                                                    class="rounded border shadow-sm img-thumbnail-custom"
                                                                    onclick="showImage('{{ $imgUrl }}')"
                                                                    style="width: 45px; height: 45px; object-fit: cover; cursor: zoom-in;"
                                                                    alt="Bước tập">
                                                            </div>
                                                        @endforeach

                                                        @if (count($dance->slider_images) > 4)
                                                            <div class="bg-light border rounded d-flex align-items-center justify-content-center fw-bold text-muted small cursor-pointer"
                                                                onclick="showImage('{{ asset('storage/' . $dance->slider_images[0]) }}')"
                                                                style="width: 45px; height: 45px;">
                                                                +{{ count($dance->slider_images) - 4 }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-muted small italic text-xs">Chưa nạp slide ảnh</span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="{{ route('canbo.culture.dances.edit', $dance->id) }}"
                                                        class="btn-action border border-primary text-primary"
                                                        title="Sửa">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button"
                                                        class="btn-action border border-danger text-danger"
                                                        onclick="confirmDelete('{{ route('canbo.culture.dances.destroy', $dance->id) }}')"
                                                        title="Xóa">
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
            </div>
        </div>
    </div>

    <!-- Modal Xem Ảnh -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <div class="modal-header border-0 p-0">
                    <button type="button" class="btn-close btn-close-white ms-auto mb-2"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 text-center">
                    <img id="previewImage" src="" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Xem Video (MỚI) -->
    <div class="modal fade" id="videoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-dark text-white border-0 py-2">
                    <h6 class="modal-title fs-6 fw-bold" id="videoTitle">Video hướng dẫn</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 bg-black">
                    <div class="ratio ratio-16x9">
                        <video id="previewVideo" controls controlsList="nodownload">
                            <source src="" type="video/mp4">
                            Trình duyệt không hỗ trợ xem video.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM XÓA ẨN -->
    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endsection
<style>
    /* Hiệu ứng phóng nhẹ khi di chuột vào thumbnail */
    .img-hover-zoom {
        transition: transform 0.2s;
    }

    .img-hover-zoom:hover {
        transform: scale(1.1);
        z-index: 10;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .cursor-pointer:hover {
        background-color: #e9ecef !important;
    }

    /* Làm mờ nền modal để nổi bật ảnh */
    #imageModal {
        backdrop-filter: blur(5px);
    }
</style>

@push('scripts')
    <script>
        // Hiển thị ảnh to
        window.showImage = function(url) {
            if (!url) return;
            const $modalElement = document.getElementById('imageModal');
            const $previewImg = document.getElementById('previewImage');

            // Gán nguồn ảnh
            $previewImg.src = url;

            // Khởi tạo và show modal
            const modal = new bootstrap.Modal($modalElement);
            modal.show();
        };

        // Reset ảnh khi đóng modal để tránh lag ảnh cũ
        document.getElementById('imageModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('previewImage').src = '';
        });

        // Các hàm khác giữ nguyên...
        window.showLyrics = function(title, content) {
            $('#lyricsTitle').text(title);
            $('#lyricsBody').html(content);
            new bootstrap.Modal(document.getElementById('lyricsModal')).show();
        };

        window.confirmDelete = function(url) {
            if (confirm(
                    'Báo cáo Chỉ huy: Đồng chí có chắc chắn muốn xóa dữ liệu này? Thao tác sẽ xóa sạch file vật lý.')) {
                let form = document.getElementById('deleteForm');
                form.action = url;
                form.submit();
            }
        };
    </script>
    <script>
        // Xử lý Video Modal
        window.showVideo = function(url, title) {
            const modal = new bootstrap.Modal(document.getElementById('videoModal'));
            const videoElement = document.getElementById('previewVideo');

            document.getElementById('videoTitle').innerText = title;
            videoElement.src = url;
            videoElement.load();

            modal.show();
        };

        // QUAN TRỌNG: Dừng video khi đóng Modal để tránh tiếng vẫn phát
        document.getElementById('videoModal').addEventListener('hidden.bs.modal', function() {
            const videoElement = document.getElementById('previewVideo');
            videoElement.pause();
            videoElement.src = "";
        });

        // Các hàm showImage, confirmDelete giữ nguyên như cũ...
        window.showImage = function(url) {
            if (!url) return;
            document.getElementById('previewImage').src = url;
            new bootstrap.Modal(document.getElementById('imageModal')).show();
        };
    </script>
@endpush
