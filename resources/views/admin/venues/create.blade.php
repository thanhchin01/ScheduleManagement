@extends('layouts.admin')

@section('title', 'Tao san moi')

@section('content')
<x-admin.page-header title="Tao san moi" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'San the thao', 'url' => route('admin.venues.index')], ['label' => 'Tao moi']]" />

<div class="p-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Ten san</label><input type="text" class="form-control" value="San bong Victory 01"></div>
                <div class="col-md-6"><label class="form-label">Chu san</label><input type="text" class="form-control" value="Victory Group"></div>
                <div class="col-md-4"><label class="form-label">Loai san</label><select class="form-select"><option>Bong da</option><option selected>Cau long</option><option>Pickleball</option></select></div>
                <div class="col-md-4"><label class="form-label">Gia co ban</label><input type="text" class="form-control" value="200.000"></div>
                <div class="col-md-4"><label class="form-label">Trang thai</label><select class="form-select"><option selected>Hoat dong</option><option>Bao tri</option></select></div>
                <div class="col-12"><label class="form-label">Dia chi</label><input type="text" class="form-control" value="88 Vo Van Ngan, Thu Duc"></div>
            </div>
            <div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Luu nhap</button><a href="{{ route('admin.venues.index') }}" class="btn btn-outline-secondary">Quay lai</a></div>
        </div>
    </div>
</div>
@endsection
