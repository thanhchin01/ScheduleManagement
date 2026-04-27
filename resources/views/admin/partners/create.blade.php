@extends('layouts.admin')

@section('title', 'Tao doi tac moi')

@section('content')
<x-admin.page-header title="Tao doi tac moi" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Doi tac', 'url' => route('admin.partners.index')], ['label' => 'Tao moi']]" />

<div class="p-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ten doanh nghiep</label>
                    <input type="text" class="form-control" value="Cong ty San The Thao Alpha">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nguoi dai dien</label>
                    <input type="text" class="form-control" value="Nguyen Van Alpha">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="alpha@sportbook.vn">
                </div>
                <div class="col-md-6">
                    <label class="form-label">So dien thoai</label>
                    <input type="text" class="form-control" value="0909000111">
                </div>
                <div class="col-12">
                    <label class="form-label">Dia chi</label>
                    <input type="text" class="form-control" value="123 Nguyen Hue, Quan 1, TP.HCM">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Luu nhap</button>
                <a href="{{ route('admin.partners.index') }}" class="btn btn-outline-secondary">Quay lai</a>
            </div>
        </div>
    </div>
</div>
@endsection
