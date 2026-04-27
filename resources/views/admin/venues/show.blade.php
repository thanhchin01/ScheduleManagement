@extends('layouts.admin')

@section('title', 'Chi tiet san')

@section('content')
<x-admin.page-header :title="'Chi tiet san #' . $id" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'San the thao', 'url' => route('admin.venues.index')], ['label' => 'Chi tiet']]" />

<div class="p-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm"><div class="card-body p-4">
                <h5 class="fw-bold mb-3">Thong tin san</h5>
                <div class="row g-3">
                    <div class="col-md-6"><div class="text-muted text-xs">Ten san</div><div class="fw-semibold">San Demo {{ $id }}</div></div>
                    <div class="col-md-6"><div class="text-muted text-xs">Chu san</div><div class="fw-semibold">Victory Group</div></div>
                    <div class="col-md-6"><div class="text-muted text-xs">Loai</div><div class="fw-semibold">SOCCER</div></div>
                    <div class="col-md-6"><div class="text-muted text-xs">Gia TB</div><div class="fw-semibold text-success">220.000d / gio</div></div>
                </div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body p-4">
                <h5 class="fw-bold mb-3">Tinh trang</h5>
                <span class="status-badge status-active">Dang mo ban</span>
                <div class="mt-3 text-sm text-muted">Ty le lap day: 79%</div>
                <div class="text-sm text-muted">Danh gia trung binh: 4.7/5</div>
            </div></div>
        </div>
    </div>
</div>
@endsection
