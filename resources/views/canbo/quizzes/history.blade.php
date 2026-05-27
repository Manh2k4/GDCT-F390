@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold text-uppercase">Theo dõi kết quả huấn luyện</h1>
                <p class="text-muted small mb-0">Quản lý lịch sử làm bài kiểm tra của toàn đơn vị</p>
            </div>
        </div>

        <!-- BỘ LỌC (FILTER) -->
        <div class="card shadow-sm border-0 rounded-lg mb-4">
            <div class="card-body bg-light">
                <form action="{{ route('canbo.quizzes.history') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tìm kiếm chiến sĩ</label>
                        <input type="text" name="keyword" class="form-control form-control-sm"
                            value="{{ request('keyword') }}" placeholder="Tên hoặc Mã quân nhân...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Đơn vị</label>
                        <select name="unit_id" class="form-select form-select-sm">
                            <option value="">-- Tất cả đơn vị --</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}" {{ request('unit_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->unit_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Kết quả</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">-- Tất cả --</option>
                            <option value="PASSED" {{ request('status') == 'PASSED' ? 'selected' : '' }}>ĐẠT</option>
                            <option value="FAILED" {{ request('status') == 'FAILED' ? 'selected' : '' }}>KHÔNG ĐẠT</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Thời gian (Từ ngày - Đến ngày)</label>
                        <div class="input-group input-group-sm">
                            <input type="date" name="start_date" class="form-control"
                                value="{{ request('start_date') }}">
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">
                            <i class="fas fa-filter me-1"></i> LỌC
                        </button>
                        <a href="{{ route('canbo.quizzes.history') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- BẢNG DỮ LIỆU -->
        <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="px-3 py-3 text-uppercase small" style="width: 50px;">STT</th>
                            <th class="py-3 text-uppercase small">Chiến sĩ</th>
                            <th class="py-3 text-uppercase small">Đơn vị</th>
                            <th class="py-3 text-uppercase small">Bài kiểm tra</th>
                            <th class="py-3 text-uppercase small text-center">Thời gian làm</th>
                            <th class="py-3 text-uppercase small">Điểm số</th>
                            <th class="py-3 text-uppercase small text-center">Trạng thái</th>
                            <th class="py-3 text-uppercase small text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($submissions as $index => $sub)
                            <tr>
                                <td class="text-center text-muted small">
                                    {{ ($submissions->currentPage() - 1) * $submissions->perPage() + $index + 1 }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $sub->user->full_name }}</div>
                                    <div class="text-muted" style="font-size: 11px;">Mã QN: {{ $sub->user->military_id }}
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-light text-dark border">{{ $sub->user->unit->unit_name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="small fw-bold">{{ $sub->quiz->title }}</div>
                                    <div class="text-muted italic" style="font-size: 10px;">
                                        {{ $sub->quiz->lesson->title ?? '' }}</div>
                                </td>
                                <td class="text-center">
                                    <div class="small"><i
                                            class="far fa-clock me-1"></i>{{ floor($sub->time_spent / 60) }}p
                                        {{ $sub->time_spent % 60 }}s</div>
                                    <div class="text-muted" style="font-size: 10px;">
                                        {{ $sub->completed_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold {{ $sub->is_passed ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($sub->score, 1) }} / 10
                                    </div>
                                    <div class="text-muted" style="font-size: 10px;">Đúng
                                        {{ $sub->correct_answers }}/{{ $sub->total_questions }} câu</div>
                                </td>
                                <td class="text-center">
                                    @if ($sub->is_passed)
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 uppercase"
                                            style="font-size: 10px;">
                                            <i class="fas fa-check-circle me-1"></i> ĐẠT
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 uppercase"
                                            style="font-size: 10px;">
                                            <i class="fas fa-times-circle me-1"></i> KHÔNG ĐẠT
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('canbo.quizzes.submission_detail', $sub->id) }}"
                                        class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm"
                                        title="Xem chi tiết bài làm">
                                        <i class="fas fa-search-plus me-1"></i> CHI TIẾT
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-database fa-3x mb-3 opacity-25"></i>
                                    <p>Không tìm thấy dữ liệu làm bài nào phù hợp.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($submissions->hasPages())
                <div class="card-footer bg-white border-0 py-3">
                    {{ $submissions->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <style>
        .bg-dark {
            background-color: #1a2e1a !important;
        }

        .text-success {
            color: #198754 !important;
        }

        .bg-success-subtle {
            background-color: #e2f0e9 !important;
        }

        .bg-danger-subtle {
            background-color: #f8d7da !important;
        }

        .table thead th {
            font-weight: 800;
            letter-spacing: 0.05em;
            border: none;
        }

        .table tbody td {
            border-bottom: 1px solid #f8f9fa;
        }
    </style>
@endsection
