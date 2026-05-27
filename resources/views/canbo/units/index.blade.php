@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800 fw-bold text-uppercase"><i class="fas fa-sitemap me-2"></i>Cơ cấu tổ chức đơn vị
            </h1>
            <a href="{{ route('canbo.units.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus-circle me-1"></i> Thêm đơn vị mới
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow border-0" style="border-top: 5px solid #2E4732 !important;">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Tên đơn vị (Phân cấp)</th>
                                <th width="150">Cấp bậc</th>
                                <th width="200" class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                function renderUnitRows($units, $char = '')
                                {
                                    foreach ($units as $unit) {
                                        echo '<tr>';
                                        echo '<td>' .
                                            $char .
                                            ($char ? '↳ ' : '') .
                                            '<strong>' .
                                            $unit->unit_name .
                                            '</strong></td>';
                                        echo '<td><span class="badge bg-dark">Cấp ' . $unit->level . '</span></td>';
                                        echo '<td class="text-center">
                                            <a href="' .
                                            route('canbo.units.edit', $unit->id) .
                                            '" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                            <form action="' .
                                            route('canbo.units.destroy', $unit->id) .
                                            '" method="POST" class="d-inline ms-1" onsubmit="return confirm(\'Xác nhận xóa đơn vị này?\')">
                                                ' .
                                            csrf_field() .
                                            method_field('DELETE') .
                                            '
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                          </td>';
                                        echo '</tr>';
                                        if ($unit->children->count() > 0) {
                                            renderUnitRows($unit->children, $char . '&nbsp;&nbsp;&nbsp;&nbsp;');
                                        }
                                    }
                                }
                            @endphp
                            {!! renderUnitRows($units) !!}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
