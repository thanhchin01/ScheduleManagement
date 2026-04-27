@extends('layouts.admin')

@section('title', 'Quan ly Bai dang tim nguoi')

@section('content')

<div class="admin-page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h1 class="page-title">Quan ly Bai dang tim nguoi</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 text-xs">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Matchmaking</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" placeholder="Tim theo ID, noi dung..." style="width:200px">
            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-filter me-1"></i>Loc</button>
        </div>
    </div>
</div>

<div class="p-4">
    <div class="admin-table">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Thong tin bai dang</th>
                    <th>Nguoi dang</th>
                    <th>Mon choi</th>
                    <th>Thoi gian</th>
                    <th>Trang thai</th>
                    <th class="text-end pe-3">Thao tac</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['ID-MP201', 'Tim nguoi da san 5 toi nay', 'Hoang Minh', 'Bong da', '19:00 - 20/04/2026', 'ACTIVE'],
                    ['ID-MP202', 'Keo cau long trung binh yeu', 'Thanh Nga', 'Cau long', '17:00 - 21/04/2026', 'REPORTED'],
                    ['ID-MP203', 'Thieu 2 nguoi danh tennis', 'Quoc Bao', 'Tennis', '08:00 - 22/04/2026', 'CLOSED'],
                ] as [$id, $title, $user, $type, $time, $status])
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-sm">{{ $title }}</div>
                            <small class="text-muted">{{ $id }}</small>
                        </td>
                        <td class="text-sm">{{ $user }}</td>
                        <td><span class="badge bg-info bg-opacity-10 text-info text-[10px]">{{ $type }}</span></td>
                        <td class="text-sm text-slate-500">{{ $time }}</td>
                        <td>
                            @php
                                $cls = match($status) {
                                    'ACTIVE' => 'status-active',
                                    'REPORTED' => 'status-rejected',
                                    default => 'status-inactive',
                                };
                            @endphp
                            <span class="status-badge {{ $cls }}">{{ $status }}</span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group">
                                <button class="btn btn-xs btn-outline-primary"><i class="fas fa-eye"></i></button>
                                @if($status === 'REPORTED')
                                    <button class="btn btn-xs btn-danger"><i class="fas fa-ban"></i> Go bai</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
