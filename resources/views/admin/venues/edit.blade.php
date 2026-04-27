@extends('layouts.admin')

@section('title', 'Cap nhat san')

@section('content')
<x-admin.page-header :title="'Cap nhat san #' . $id" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'San the thao', 'url' => route('admin.venues.index')], ['label' => 'Chinh sua']]" />

<div class="p-4">
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Ten san</label><input type="text" class="form-control" value="San Demo {{ $id }}"></div>
            <div class="col-md-6"><label class="form-label">Trang thai</label><select class="form-select"><option selected>Hoat dong</option><option>Bao tri</option><option>Tam khoa</option></select></div>
            <div class="col-md-6"><label class="form-label">Gia co ban</label><input type="text" class="form-control" value="220.000"></div>
            <div class="col-md-6"><label class="form-label">Gia cao diem</label><input type="text" class="form-control" value="320.000"></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Cap nhat</button><a href="{{ route('admin.venues.show', $id) }}" class="btn btn-outline-secondary">Xem chi tiet</a></div>
    </div></div>
</div>
@endsection
