@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4 bg-gray-50 min-h-screen">
        <!-- Header Thông tin quân nhân -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-emerald-100 text-emerald-700 p-3 rounded-circle">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                    <div>
                        <h2 class="h4 fw-bold text-gray-800 mb-1">{{ $user->full_name }}</h2>
                        <p class="text-muted mb-0 small uppercase tracking-wider">
                            <span class="badge bg-dark me-2">{{ $user->military_id }}</span>
                            {{ $user->unit->unit_name ?? 'N/A' }}
                        </p>
                    </div>
                </div>
                <div class="text-end">
                    <div class="small text-muted mb-1 font-bold uppercase">Tiến độ tổng quát</div>
                    <div class="d-flex align-items-center gap-3">
                        <h2 class="fw-black text-emerald-600 mb-0">{{ $avgProgress }}%</h2>
                        <div class="progress" style="width: 150px; height: 10px;">
                            <div class="progress-bar bg-emerald-500" style="width: {{ $avgProgress }}%"></div>
                        </div>
                    </div>
                    <div class="small text-muted mt-1">Hoàn thành {{ $completedLessons }}/{{ $totalLessons }} bài học</div>
                </div>
            </div>
        </div>

        <!-- Danh sách nội dung huấn luyện -->
        <div class="row">
            <div class="col-12">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-gray-700 uppercase tracking-tight m-0">Chi tiết lộ trình huấn luyện</h5>
                    <a href="{{ route('canbo.progress.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                </div>

                @foreach ($categories as $cat)
                    @include('canbo.progress._category_item', ['category' => $cat, 'level' => 0])
                @endforeach
            </div>
        </div>
    </div>

    <style>
        .text-gray-700 {
            color: #374151;
        }

        .bg-gray-50 {
            background-color: #f9fafb;
        }

        .fw-black {
            font-weight: 900;
        }

        .lesson-row:hover {
            background-color: #f8fafc;
        }
    </style>
@endsection
