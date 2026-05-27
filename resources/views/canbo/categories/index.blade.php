@extends('canbo.layouts.app')

@section('content')
    <style>
        /* Style đồng bộ với hệ thống */
        .category-banner {
            border-left: 6px solid #198754;
            background: white;
            border-radius: 1.25rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .main-card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .table-modern thead th {
            background-color: #f8f9fa;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
            padding: 15px;
        }

        .table-modern tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f1f1;
        }

        .row-parent {
            background-color: #fafafa;
            font-weight: 700;
        }

        .hierarchy-line {
            color: #dee2e6;
            margin-right: 10px;
            font-weight: normal;
        }

        .id-badge {
            background: #e9ecef;
            color: #495057;
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #0d6efd;
            border: none;
        }

        .btn-edit:hover {
            background: #0d6efd;
            color: white;
        }

        .btn-delete {
            background: #fff5f5;
            color: #e03131;
            border: none;
        }

        .btn-delete:hover {
            background: #e03131;
            color: white;
        }
    </style>

    <div class="container-fluid py-4 px-4">
        <!-- HEADER BANNER (Style bài giảng) -->
        <div class="category-banner p-4 mb-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="bg-success text-white p-3 rounded-3 me-3 shadow-sm">
                    <i class="fas fa-folder-tree fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 text-dark uppercase tracking-tight">QUẢN LÝ DANH MỤC HỌC TẬP</h4>
                    <p class="text-muted small mb-0">Phân cấp tài liệu huấn luyện bài bản và khoa học</p>
                </div>
            </div>
            <a href="{{ route('canbo.categories.create') }}"
                class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm border-0">
                <i class="fas fa-plus-circle me-1"></i> THÊM DANH MỤC
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        <!-- MAIN CONTENT CARD -->
        <div class="card main-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="80">ID</th>
                                <th>Tên danh mục / Chuyên đề</th>
                                <th>Mô tả chi tiết</th>
                                <th class="text-center" width="100">Thứ tự</th>
                                <th class="text-center" width="120">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                if (!function_exists('renderModernRows')) {
                                    function renderModernRows($categories, $level = 0)
                                    {
                                        foreach ($categories as $category) {
                                            $isParent = $level === 0;
                                            $rowClass = $isParent ? 'row-parent' : '';
                                            $indent = str_repeat('<span class="ms-4"></span>', $level);

                                            $icon = $isParent
                                                ? '<i class="fas fa-folder text-warning me-2"></i>'
                                                : '<span class="hierarchy-line">└──</span><i class="fas fa-file-alt text-primary opacity-75 me-2"></i>';

                                            echo '<tr class="' . $rowClass . '">';
                                            echo '<td class="text-center"><span class="id-badge">' .
                                                $category->id .
                                                '</span></td>';
                                            echo '<td>' .
                                                $indent .
                                                $icon .
                                                '<span class="text-dark">' .
                                                $category->title .
                                                '</span></td>';
                                            echo '<td><small class="text-muted">' .
                                                ($category->description ?? '---') .
                                                '</small></td>';
                                            echo '<td class="text-center"><span class="fw-bold text-secondary">' .
                                                $category->order_index .
                                                '</span></td>';
                                            echo '<td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="' .
                                                route('canbo.categories.edit', $category->id) .
                                                '" class="btn-action btn-edit" title="Sửa">
                                                        <i class="fas fa-pen-nib"></i>
                                                    </a>
                                                    <form action="' .
                                                route('canbo.categories.destroy', $category->id) .
                                                '" method="POST" onsubmit="return confirm(\'Xác nhận xóa?\')">
                                                        ' .
                                                csrf_field() .
                                                '
                                                        ' .
                                                method_field('DELETE') .
                                                '
                                                        <button type="submit" class="btn-action btn-delete" title="Xóa">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                              </td>';
                                            echo '</tr>';

                                            if (
                                                $category->childrenRecursive &&
                                                $category->childrenRecursive->count() > 0
                                            ) {
                                                renderModernRows($category->childrenRecursive, $level + 1);
                                            }
                                        }
                                    }
                                }
                            @endphp

                            @if ($categories->count() > 0)
                                {!! renderModernRows($categories) !!}
                            @else
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60"
                                            class="opacity-25 mb-3 d-block mx-auto">
                                        Chưa có danh mục nào.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- FOOTER INFO -->
        <div class="mt-4 text-center">
            <p class="text-muted small uppercase tracking-widest opacity-50">Hệ thống quản lý nội dung huấn luyện phân cấp
            </p>
        </div>
    </div>
@endsection
