@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow border-0" style="border-top: 5px solid #2E4732 !important;">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 fw-bold text-uppercase text-success">
                            <i class="fas fa-building me-2"></i>{{ isset($unit) ? 'Cập nhật đơn vị' : 'Thêm đơn vị mới' }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <form
                            action="{{ isset($unit) ? route('canbo.units.update', $unit->id) : route('canbo.units.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($unit))
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên đơn vị <span class="text-danger">*</span></label>
                                <input type="text" name="unit_name" class="form-control"
                                    value="{{ old('unit_name', $unit->unit_name ?? '') }}"
                                    placeholder="VD: Đại đội 1, Tiểu đoàn 4..." required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Đơn vị cấp trên (Trực thuộc)</label>
                                <select name="parent_id" class="form-select">
                                    <option value="">-- Là đơn vị cao nhất (Gốc) --</option>
                                    @foreach ($parentUnits as $p)
                                        <option value="{{ $p->id }}"
                                            {{ old('parent_id', $unit->parent_id ?? '') == $p->id ? 'selected' : '' }}>
                                            {{ $p->unit_name_show }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text mt-2 small text-muted">
                                    <i class="fas fa-info-circle"></i> Hệ thống sẽ tự động tính toán cấp độ (Level) dựa trên
                                    đơn vị cha.
                                </div>
                            </div>

                            <div class="d-flex justify-content-between border-top pt-3">
                                <a href="{{ route('canbo.units.index') }}" class="btn btn-secondary px-4">Hủy bỏ</a>
                                <button type="submit" class="btn btn-success px-4" style="background-color: #2E4732;">
                                    <i class="fas fa-save me-1"></i> XÁC NHẬN LƯU
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
