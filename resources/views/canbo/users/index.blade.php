@extends('canbo.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 fw-bold text-uppercase">Danh sách quân nhân hệ thống</h1>
            <a href="{{ route('canbo.users.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-user-plus fa-sm text-white-50"></i> Thêm quân nhân mới
            </a>
        </div>

        <div class="card shadow mb-4 border-left-success">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover border">
                        <thead style="background-color: #2E4732; color: white;">
                            <tr>
                                <th>STT</th>
                                <th>Số hiệu</th>
                                <th>Họ và tên</th>
                                <th>Tài khoản</th>
                                <th>Chức vụ/Quyền</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-bold">{{ $user->military_id }}</td>
                                    <td>{{ $user->full_name }}</td>
                                    <td><code>{{ $user->username }}</code></td>
                                    <td><span class="badge bg-secondary">{{ $user->role->role_name }}</span></td>
                                    <td>
                                        @if ($user->status == 'ACTIVE')
                                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Hoạt
                                                động</span>
                                        @else
                                            <span class="badge bg-danger">Khóa</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('canbo.users.edit', $user->id) }}"
                                            class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i></a>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
