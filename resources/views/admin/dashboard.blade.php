@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- Header --}}
<div class="admin-page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active text-xs">Tổng quan hệ thống</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <select class="form-select form-select-sm text-sm w-auto">
                <option>Tháng này</option>
                <option>Tháng trước</option>
                <option>Quý này</option>
            </select>
            <button class="btn btn-primary btn-sm px-3">
                <i class="fas fa-download me-2"></i>Xuất báo cáo
            </button>
        </div>
    </div>
</div>

<div class="p-4">
    {{-- Summary Stats --}}
    <div class="row g-4 mb-4">
        @php
            $stats = [
                ['label'=>'Tổng doanh thu', 'value'=>'850.000.000đ', 'change'=>'+12.5%', 'dir'=>'up', 'icon'=>'fa-coins', 'color'=>'bg-primary bg-opacity-10 text-primary'],
                ['label'=>'Đơn đặt sân', 'value'=>'4.287', 'change'=>'+8.2%', 'dir'=>'up', 'icon'=>'fa-calendar-check', 'color'=>'bg-success bg-opacity-10 text-success'],
                ['label'=>'Đối tác chờ duyệt', 'value'=>'5', 'change'=>'Cần xử lý', 'dir'=>'', 'icon'=>'fa-store', 'color'=>'bg-warning bg-opacity-10 text-warning'],
                ['label'=>'Tranh chấp mở', 'value'=>'2', 'change'=>'Cần xử lý', 'dir'=>'', 'icon'=>'fa-triangle-exclamation', 'color'=>'bg-danger bg-opacity-10 text-danger'],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="col-6 col-xl-3">
                <x-admin.stat-card 
                    :label="$stat['label']" 
                    :value="$stat['value']" 
                    :change="$stat['change']" 
                    :dir="$stat['dir']" 
                    :icon="$stat['icon']" 
                    :color="$stat['color']" 
                />
            </div>
        @endforeach
    </div>

    {{-- Analytics Section --}}
    <div class="row g-4 mb-4">
        {{-- Revenue Chart --}}
        <div class="col-12 col-xl-8">
            <div class="chart-card">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="fw-bold mb-0">Doanh thu theo tháng</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-primary btn-sm">Tháng</button>
                        <button class="btn btn-outline-secondary btn-sm">Tuần</button>
                        <button class="btn btn-outline-secondary btn-sm">Ngày</button>
                    </div>
                </div>
                <div class="chart-wrapper" style="height: 300px;">
                    <canvas id="revenueChart" 
                        data-labels='["T1","T2","T3","T4","T5","T6","T7","T8","T9","T10","T11","T12"]'
                        data-values='[45,52,38,68,72,80,88,76,90,95,78,102]'>
                    </canvas>
                </div>
            </div>
        </div>

        {{-- Category Breakdown --}}
        <div class="col-12 col-xl-4">
            <div class="chart-card h-100">
                <h6 class="fw-bold mb-4">Tỷ lệ loại sân</h6>
                <div class="chart-wrapper mb-4" style="height: 200px;">
                    <canvas id="categoryChart" 
                        data-labels='["Bóng đá","Cầu lông","Bóng chuyền","Pickleball"]'
                        data-values='[45,30,15,10]'>
                    </canvas>
                </div>
                <div class="mt-3 space-y-2">
                    @foreach([
                        ['Bóng đá','#16a34a','45%'],
                        ['Cầu lông','#3b82f6','30%'],
                        ['Bóng chuyền','#f59e0b','15%'],
                        ['Pickleball','#8b5cf6','10%'],
                    ] as [$name,$color,$pct])
                        <div class="d-flex align-items-center justify-content-between text-xs">
                            <div class="d-flex align-items-center gap-2">
                                <span class="dot" style="background:{{ $color }}"></span>
                                <span class="text-slate-600">{{ $name }}</span>
                            </div>
                            <span class="fw-bold">{{ $pct }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Management Tables --}}
    <div class="row g-4">
        {{-- Pending Partners --}}
        <div class="col-12 col-xl-6">
            <x-admin.table-card title="Đối tác chờ duyệt" :link="route('admin.partners.index', ['status'=>'PENDING'])">
                <thead>
                    <tr>
                        <th>Tên đối tác</th>
                        <th>Đăng ký</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPartners ?? [] as $partner)
                        <tr>
                            <td class="fw-semibold text-sm">{{ $partner->business_name }}</td>
                            <td class="text-sm">{{ $partner->created_at->format('d/m/Y') }}</td>
                            <td><span class="status-badge status-pending">Chờ duyệt</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.partners.show', $partner) }}" class="btn btn-xs btn-primary">Xem</a>
                            </td>
                        </tr>
                    @empty
                        @foreach(range(1, 4) as $i)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-sm">Công ty Demo {{ $i }}</div>
                                    <div class="text-xs text-muted">MST: 010123456{{ $i }}</div>
                                </td>
                                <td class="text-sm text-slate-500">{{ now()->subDays($i)->format('d/m/Y') }}</td>
                                <td><span class="status-badge status-pending">Chờ duyệt</span></td>
                                <td class="text-end">
                                    <button class="btn btn-xs btn-primary">Xem</button>
                                </td>
                            </tr>
                        @endforeach
                    @endforelse
                </tbody>
            </x-admin.table-card>
        </div>

        {{-- Recent Bookings --}}
        <div class="col-12 col-xl-6">
            <x-admin.table-card title="Đơn đặt sân gần đây">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(range(0, 4) as $i)
                        @php
                            $statusMap = [
                                ['class'=>'status-active', 'label'=>'Hoàn thành'],
                                ['class'=>'status-pending', 'label'=>'Đã xác nhận'],
                                ['class'=>'status-inactive', 'label'=>'Chờ xử lý']
                            ];
                            $status = $statusMap[$i % 3];
                        @endphp
                        <tr>
                            <td><code class="text-xs">BKG-{{ strtoupper(substr(md5($i), 0, 6)) }}</code></td>
                            <td class="text-sm">Nguyễn Văn Khách {{ $i + 1 }}</td>
                            <td class="text-sm font-bold">{{ number_format(rand(150, 500) * 1000) }}đ</td>
                            <td>
                                <span class="status-badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-admin.table-card>
        </div>
    </div>
</div>

@push('scripts')
    @vite(['resources/js/admin/dashboard.js'])
@endpush

@endsection
