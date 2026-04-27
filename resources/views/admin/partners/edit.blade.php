@extends('layouts.admin')

@section('title', 'Cap nhat doi tac')

@section('content')
<x-admin.page-header :title="'Cap nhat doi tac #' . $id" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Doi tac', 'url' => route('admin.partners.index')], ['label' => 'Chinh sua']]" />

<div class="p-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Ten doanh nghiep</label><input type="text" class="form-control" value="Cong ty Demo {{ $id }}"></div>
                <div class="col-md-6"><label class="form-label">Trang thai</label><select class="form-select"><option selected>Dang hoat dong</option><option>Cho duyet</option><option>Tam khoa</option></select></div>
                <div class="col-md-6"><label class="form-label">Han muc rut tien</label><input type="text" class="form-control" value="50.000.000"></div>
                <div class="col-md-6"><label class="form-label">Ty le phi</label><input type="text" class="form-control" value="8%"></div>
            </div>
            <div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Cap nhat</button><a href="{{ route('admin.partners.show', $id) }}" class="btn btn-outline-secondary">Xem chi tiet</a></div>
        </div>
    </div>
</div>
@endsection
