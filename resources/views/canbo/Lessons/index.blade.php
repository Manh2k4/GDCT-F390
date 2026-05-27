@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4 bg-light min-vh-100">
        <!-- Header Section (Giữ nguyên cấu trúc của bạn) -->
        <div class="row mb-4">
            <div class="col-12">
                <div
                    class="d-flex align-items-center justify-content-between bg-white p-3 shadow-sm border-start border-4 border-success rounded">
                    <div>
                        <h4 class="text-uppercase fw-bold mb-1" style="color: #2E4732;">
                            <i class="fas fa-shield-alt me-2"></i>Hệ thống giáo dục chính trị điện tử
                        </h4>
                        <p class="text-muted mb-0">Quản lý nội dung huấn luyện phân cấp</p>
                    </div>
                    <div>
                        <a href="{{ route('canbo.lessons.create') }}" class="btn btn-success px-4 shadow-sm fw-bold">
                            <i class="fas fa-plus-circle me-1"></i> THÊM BÀI GIẢNG
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cây danh mục -->
        <div class="row">
            <div class="col-12">
                <div id="category-tree">
                    @foreach ($categories as $index => $category)
                        @include('canbo.lessons._category_item', [
                            'category' => $category,
                            'level' => 0,
                            'index' => $index,
                        ])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <style>
        :root {
            --army-green: #2E4732;
            --army-olive: #4B5320;
        }

        /* Hiệu ứng xoay icon */
        .transition-all {
            transition: all 0.3s ease;
        }

        .rotate-90 {
            transform: rotate(90deg);
        }

        /* Hiệu ứng Header khi mở */
        .header-active {
            filter: brightness(1.1);
            border-bottom: 2px solid #ffc107 !important;
            /* Điểm nhấn vàng quân đội */
        }

        /* Đường kẻ phân cấp */
        .category-content {
            border-left: 2px dashed #cbd5e0 !important;
        }

        /* Hover bài học */
        .lesson-row:hover {
            background-color: #f0f4f1;
            cursor: pointer;
        }

        .hover-success:hover {
            border-color: var(--army-green) !important;
            color: var(--army-green) !important;
            background: #f0fff4 !important;
        }

        .lesson-icon {
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.05);
        }

        .x-small {
            font-size: 0.75rem;
        }

        .btn-xs {
            padding: 0.25rem 0.6rem;
            font-size: 0.75rem;
        }

        /* Custom scrollbar cho đẹp */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--army-green);
            border-radius: 10px;
        }
    </style>

    <!-- Đảm bảo đã nhúng Alpine.js trong layout hoặc nhúng tại đây -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
