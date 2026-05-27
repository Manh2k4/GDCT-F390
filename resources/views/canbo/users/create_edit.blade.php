@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="mb-4">
            <h1 class="h3 mb-0 text-gray-800 fw-bold text-uppercase">
                {{ isset($user) ? 'Cập nhật hồ sơ quân nhân' : 'Khởi tạo hồ sơ quân nhân' }}
            </h1>
            <p class="text-muted">Hệ thống quản lý dữ liệu chính trị điện tử GDCT-390</p>
        </div>

        <!-- Thông báo lỗi/thành công -->
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ isset($user) ? route('canbo.users.update', $user->id) : route('canbo.users.store') }}"
            method="POST">
            @csrf
            @if (isset($user))
                @method('PUT')
            @endif

            <div class="row">
                <!-- Cột 1: Thông tin quân nhân -->
                <div class="col-lg-7">
                    <div class="card shadow mb-4" style="border-top: 5px solid #2E4732;">
                        <div class="card-header bg-white">
                            <h6 class="m-0 fw-bold text-success text-uppercase">Thông tin cơ bản</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">Họ và tên quân nhân <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="full_name"
                                        class="form-control @error('full_name') is-invalid @enderror"
                                        value="{{ old('full_name', $user->full_name ?? '') }}"
                                        placeholder="VD: Nguyễn Văn A" required>
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">Số hiệu quân nhân <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="military_id"
                                        class="form-control @error('military_id') is-invalid @enderror"
                                        value="{{ old('military_id', $user->military_id ?? '') }}" placeholder="VD: 390xxx"
                                        required>
                                    @error('military_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Đơn vị công tác <span
                                        class="text-danger">*</span></label>
                                <select name="unit_id" class="form-select @error('unit_id') is-invalid @enderror" required>
                                    <option value="">-- Chọn đơn vị --</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}"
                                            {{ old('unit_id', $user->unit_id ?? '') == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->unit_name_show ?? $unit->unit_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">Nhóm quyền hạn <span
                                            class="text-danger">*</span></label>
                                    <select name="role_id" class="form-select" required>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                                                {{ $role->role_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">Trạng thái tài khoản</label>
                                    <select name="status" class="form-select">
                                        <option value="ACTIVE"
                                            {{ old('status', $user->status ?? '') == 'ACTIVE' ? 'selected' : '' }}>HOẠT
                                            ĐỘNG</option>
                                        <option value="INACTIVE"
                                            {{ old('status', $user->status ?? '') == 'INACTIVE' ? 'selected' : '' }}>TẠM
                                            KHÓA</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cột 2: Thông tin đăng nhập -->
                <div class="col-lg-5">
                    <div class="card shadow mb-4" style="border-top: 5px solid #c5a059;">
                        <div class="card-header bg-white">
                            <h6 class="m-0 fw-bold text-warning text-uppercase">Bảo mật tài khoản</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Tên đăng nhập (Username) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user-shield"></i></span>
                                    <input type="text" name="username"
                                        class="form-control @error('username') is-invalid @enderror"
                                        value="{{ old('username', $user->username ?? '') }}"
                                        placeholder="VD: nguyenvana_390" required>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">
                                    {{ isset($user) ? 'Đổi mật khẩu (Bỏ trống nếu giữ nguyên)' : 'Mật khẩu khởi tạo *' }}
                                </label>
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Tối thiểu 6 ký tự" {{ isset($user) ? '' : 'required' }}>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold small">Xác nhận mật khẩu</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Nhập lại mật khẩu" {{ isset($user) ? '' : 'required' }}>
                            </div>

                            <hr>
                            <button type="submit" class="btn btn-success w-100 fw-bold py-2 mb-2">
                                <i class="fas fa-save me-2"></i>
                                {{ isset($user) ? 'CẬP NHẬT THÔNG TIN' : 'LƯU HỒ SƠ QUÂN NHÂN' }}
                            </button>
                            <a href="{{ route('canbo.users.index') }}" class="btn btn-light w-100 border small">Quay lại
                                danh
                                sách</a>
                        </div>
                    </div>

                    @if (!isset($user))
                        <div class="alert alert-warning small border-0 shadow-sm">
                            <i class="fas fa-info-circle me-1"></i> <strong>Lưu ý:</strong> Quân nhân mới sẽ dùng Tên đăng
                            nhập và Mật khẩu khởi tạo này để truy cập học tập.
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
@endsection
