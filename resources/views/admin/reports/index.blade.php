@extends('layouts.admin')

@section('title', 'Bao cao thong ke')

@section('content')

<div class="admin-page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h1 class="page-title">Bao cao thong ke doanh thu</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 text-xs">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Reports</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <input type="month" class="form-control form-control-sm" value="{{ date('Y-m') }}">
            <button class="btn btn-primary btn-sm"><i class="fas fa-file-export me-1"></i>Xuat Excel</button>
        </div>
    </div>
</div>

<div class="p-4">
    <div class="row g-4 mb-4">
        @foreach([
            ['Doanh thu tong', '1.250.000.000d', 'primary', 'fa-money-bill-wave'],
            ['Loi nhuan he thong (10%)', '125.000.000d', 'success', 'fa-chart-line'],
            ['So don thanh cong', '3,450', 'info', 'fa-check-circle'],
        ] as [$label, $val, $theme, $icon])
            <div class="col-md-4">
                <div class="card p-4 border-0 shadow-sm">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-{{ $theme }} bg-opacity-10 p-3 rounded-circle text-{{ $theme }}">
                            <i class="fas {{ $icon }} fa-lg"></i>
                        </div>
                        <div>
                            <div class="text-muted text-xs uppercase fw-bold">{{ $label }}</div>
                            <div class="h4 mb-0 fw-black">{{ $val }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="admin-table">
        <div class="p-3 border-bottom fw-bold">Chi tiet doanh thu theo doi tac</div>
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Doi tac</th>
                    <th>So don hang</th>
                    <th>Tong doanh thu</th>
                    <th>Hoa hong (10%)</th>
                    <th>Thuc nhan</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['Cty Kim Hoa', 120, '45.000.000d', '4.500.000d', '40.500.000d'],
                    ['San Thang Loi', 85, '28.000.000d', '2.800.000d', '25.200.000d'],
                ] as [$p, $count, $total, $fee, $net])
                    <tr>
                        <td><strong>{{ $p }}</strong></td>
                        <td>{{ $count }}</td>
                        <td class="fw-bold">{{ $total }}</td>
                        <td class="text-danger">{{ $fee }}</td>
                        <td class="text-success fw-bold">{{ $net }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
