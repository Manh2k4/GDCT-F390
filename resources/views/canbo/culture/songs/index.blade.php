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

        .img-thumbnail-custom {
            width: 70px;
            height: 70px;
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

        .slim-player {
            height: 32px;
            width: 220px;
            border-radius: 20px;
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

        #imageModal {
            backdrop-filter: blur(5px);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800 fw-black text-uppercase">15 Bài hát quy định</h1>
                <p class="text-muted small mb-0">Quản lý danh mục bài hát truyền thống Quân đội</p>
            </div>
            <a href="{{ route('canbo.culture.songs.create') }}" class="btn btn-success shadow-sm rounded-pill px-4">
                <i class="fas fa-plus-circle me-2"></i> THÊM BÀI HÁT MỚI
            </a>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card card-military p-3 border-start border-4 border-success">
                    <div class="text-xs font-bold text-muted uppercase">Trạng thái nạp dữ liệu</div>
                    <div class="h4 mb-0 font-weight-bold">{{ $stats['songs_has_audio'] }}/15 Bài</div>
                </div>
            </div>
        </div>

        <div class="card card-military overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4" width="60">STT</th>
                                <th width="100">Ảnh bìa</th>
                                <th>Tên bài hát / Ngày cập nhật</th>
                                <th width="250">Nghe thử (Audio)</th>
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
                                        <small class="text-muted">Cập nhật: {{ $song->updated_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        @if ($song->audio_path)
                                            <audio controls class="slim-player">
                                                <source src="{{ asset('storage/' . $song->audio_path) }}" type="audio/mpeg">
                                            </audio>
                                        @else
                                            <span class="text-muted small"><em>Chưa có tệp âm thanh</em></span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('canbo.culture.songs.edit', $song->id) }}"
                                                class="btn-action border border-primary text-primary" title="Sửa"><i
                                                    class="fas fa-edit"></i></a>
                                            <button type="button" class="btn-action border border-danger text-danger"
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
        </div>
    </div>

    <!-- Modal Xem Ảnh -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-transparent border-0 shadow-none text-center">
                <button type="button" class="btn-close btn-close-white ms-auto mb-2" data-bs-dismiss="modal"></button>
                <img id="previewImage" src="" class="img-fluid rounded shadow-lg">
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
        window.confirmDelete = function(url) {
            if (confirm('Báo cáo Chỉ huy: Đồng chí có chắc chắn muốn xóa bài hát này?')) {
                let form = document.getElementById('deleteForm');
                form.action = url;
                form.submit();
            }
        };
    </script>
@endpush
