@extends('layouts.admin')

@section('title', 'Quản lý khách hàng')

@section('content')
<div class="admin-page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h1 class="page-title">Quản lý Khách hàng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Khách hàng</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Thêm khách hàng
        </button>
    </div>
</div>

<div class="p-4">
    <div class="admin-table">
        <div class="p-3 border-bottom d-flex gap-3">
            <input type="text" class="form-control form-control-sm" placeholder="Tìm tên, email, SĐT..." style="max-width:300px">
        </div>
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Khách hàng</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Ngày tham gia</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    [1, 'Nguyễn Văn An', 'an@example.com', '0901234567', 'Quận 1, TP. HCM', '12/01/2026', 'Hoạt động'],
                    [2, 'Trần Thị Bình', 'binh@example.com', '0912345678', 'Quận 7, TP. HCM', '15/01/2026', 'Hoạt động'],
                    [3, 'Lê Văn Cường', 'cuong@example.com', '0923456789', 'Hà Nội', '20/01/2026', 'Bị khoá'],
                ] as [$id, $name, $email, $phone, $addr, $date, $status])
                    <tr>
                        <td>#{{ $id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar avatar-sm bg-secondary">{{ $name[0] }}</div>
                                <span class="fw-semibold">{{ $name }}</span>
                            </div>
                        </td>
                        <td>{{ $email }}</td>
                        <td>{{ $phone }}</td>
                        <td>{{ $addr }}</td>
                        <td>{{ $date }}</td>
                        <td>
                            <span class="status-badge {{ $status === 'Hoạt động' ? 'status-active' : 'status-rejected' }}">
                                {{ $status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('admin.users.show', $id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
