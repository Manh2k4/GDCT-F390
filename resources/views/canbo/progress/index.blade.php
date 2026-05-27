@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <h1 class="h4 mb-4 text-gray-800 fw-bold text-uppercase">Theo dõi tiến độ huấn luyện</h1>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body bg-light">
                <form action="{{ route('canbo.progress.index') }}" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="keyword" class="form-control" placeholder="Tên hoặc Mã quân nhân..."
                            value="{{ request('keyword') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="unit_id" class="form-select">
                            <option value="">-- Tất cả đơn vị --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" {{ request('unit_id') == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->unit_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100 font-bold">LỌC</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>Chiến sĩ</th>
                        <th>Đơn vị</th>
                        <th>Tiến độ tổng</th>
                        <th>Đang học bài</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $user->full_name }}</div>
                                <div class="small text-muted">{{ $user->military_id }}</div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $user->unit->unit_name ?? 'N/A' }}</span>
                            </td>
                            <td style="width: 250px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: {{ $user->overall_progress }}%">
                                        </div>
                                    </div>
                                    <span class="small fw-bold">{{ $user->overall_progress }}%</span>
                                </div>
                            </td>
                            <td><span class="text-truncate d-inline-block"
                                    style="max-width: 200px;">{{ $user->current_lesson }}</span></td>
                            <td class="text-center">
                                <a href="{{ route('canbo.progress.show', $user->id) }}"
                                    class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="fas fa-eye me-1"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
