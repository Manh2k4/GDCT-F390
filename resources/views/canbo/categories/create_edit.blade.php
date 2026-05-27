@extends('canbo.layouts.app')

@section('style')
    <style>
        .card-military {
            border: none;
            border-top: 5px solid #2E4732;
            /* Màu xanh quân đội */
            border-radius: 8px;
        }

        .form-label {
            font-size: 0.9rem;
            color: #495057;
        }

        .select-hierarchy {
            font-family: 'Courier New', Courier, monospace;
            /* Giúp các dấu gạch nối thẳng hàng hơn */
        }

        .required-star {
            color: #e74a3b;
            font-size: 0.8rem;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- Breadcrumb & Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 fw-bold text-uppercase">
                {{ isset($category) ? 'Cập nhật danh mục' : 'Thêm danh mục mới' }}
            </h1>
            <a href="{{ route('canbo.categories.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại danh sách
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card card-military shadow mb-4">
                    <div class="card-body p-4">
                        <form
                            action="{{ isset($category) ? route('canbo.categories.update', $category->id) : route('canbo.categories.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($category))
                                @method('PUT')
                            @endif

                            <div class="row">
                                <!-- Tên danh mục -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">Tên danh mục <span
                                            class="required-star">*</span></label>
                                    <input type="text" name="title"
                                        class="form-control form-control-lg @error('title') is-invalid @enderror"
                                        placeholder="Ví dụ: Kỹ thuật chiến đấu bộ binh"
                                        value="{{ old('title', $category->title ?? '') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Danh mục cha -->
                                <div class="col-md-8 mb-4">
                                    <label class="form-label fw-bold">Thuộc danh mục (Cấp trên)</label>
                                    <select name="parent_id"
                                        class="form-select select-hierarchy @error('parent_id') is-invalid @enderror">
                                        <option value="">-- Là danh mục gốc (Cấp cao nhất) --</option>
                                        @foreach ($parentCategories as $parent)
                                            <option value="{{ $parent->id }}"
                                                {{ old('parent_id', $category->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->title_show }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text mt-2 text-muted italic">
                                        <i class="fas fa-info-circle me-1"></i> Để trống nếu muốn tạo một mục lớn mới.
                                    </div>
                                    @error('parent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Thứ tự hiển thị -->
                                <div class="col-md-4 mb-4">
                                    <label class="form-label fw-bold">Thứ tự hiển thị</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i
                                                class="fas fa-sort-numeric-down"></i></span>
                                        <input type="number" name="order_index" class="form-control"
                                            value="{{ old('order_index', $category->order_index ?? 0) }}" min="0">
                                    </div>
                                </div>

                                <!-- Mô tả -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">Mô tả ngắn</label>
                                    <textarea name="description" class="form-control" rows="4"
                                        placeholder="Nhập ghi chú hoặc mô tả về danh mục này...">{{ old('description', $category->description ?? '') }}</textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Nút hành động -->
                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-light px-4 border">
                                    <i class="fas fa-undo me-2"></i> Làm lại
                                </button>
                                <button type="submit" class="btn btn-primary px-5 fw-bold shadow">
                                    <i class="fas fa-save me-2"></i>
                                    {{ isset($category) ? 'CẬP NHẬT DỮ LIỆU' : 'XÁC NHẬN LƯU' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Ghi chú thêm (Tùy chọn) -->
                <div class="alert alert-light border shadow-sm">
                    <h6 class="fw-bold text-army"><i class="fas fa-lightbulb me-2 text-warning"></i> Lưu ý về phân cấp:</h6>
                    <ul class="mb-0 small">
                        <li>Danh mục gốc sẽ hiển thị ở menu chính.</li>
                        <li>Danh mục con sẽ được thụt lề trong danh sách bài giảng.</li>
                        <li>Bạn không thể chọn một danh mục con làm danh mục cha của chính nó.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('style')
    <style>
        .select-hierarchy {
            /* Dùng font chữ đơn cách để các ký tự gạch nối thẳng hàng */
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace !important;
            font-size: 0.9rem;
        }

        /* Tùy chọn: Làm đậm các mục gốc cho dễ nhìn */
        .select-hierarchy option {
            padding: 5px;
        }
    </style>
@endsection
<script>
    $(document).ready(function() {
        $('.select-hierarchy').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Chọn danh mục --',
            allowClear: true,
            templateResult: formatState // Hàm này giúp hiển thị đúng khoảng trắng
        });
    });

    function formatState(state) {
        if (!state.id) {
            return state.text;
        }
        // Giữ nguyên các khoảng trắng và ký tự đặc biệt
        var $state = $('<span>' + state.text + '</span>');
        return $state;
    };
</script>
