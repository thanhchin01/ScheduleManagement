@extends('layouts.admin')

@section('title', 'Chi tiet doi tac')

@section('content')
<x-admin.page-header :title="'Chi tiet doi tac #' . $id" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Doi tac', 'url' => route('admin.partners.index')], ['label' => 'Chi tiet']]" />

<div class="p-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Thong tin tong quan</h5>
                    <div class="row g-3">
                        <div class="col-md-6"><div class="text-muted text-xs">Doanh nghiep</div><div class="fw-semibold">Cong ty Demo {{ $id }}</div></div>
                        <div class="col-md-6"><div class="text-muted text-xs">Nguoi dai dien</div><div class="fw-semibold">Tran Minh Partner</div></div>
                        <div class="col-md-6"><div class="text-muted text-xs">Email</div><div class="fw-semibold">partner{{ $id }}@sportbook.vn</div></div>
                        <div class="col-md-6"><div class="text-muted text-xs">Trang thai</div><span class="status-badge status-active">Dang hoat dong</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Chi so nhanh</h5>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">So san</span><strong>3</strong></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Vi hien tai</span><strong class="text-success">5.400.000d</strong></div>
                    <div class="d-flex justify-content-between"><span class="text-muted">Danh gia</span><strong>4.8 / 5</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
