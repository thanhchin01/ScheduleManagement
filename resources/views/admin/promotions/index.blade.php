@extends('layouts.admin')

@section('title', 'Khuyen mai')

@section('content')
<x-admin.page-header title="Khuyen mai tren he thong" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Khuyen mai']]" />

<div class="p-4">
    <div class="row g-4">
        @foreach([
            ['Summer Flash Sale', 'Giam 20% cho khung gio 14h-17h', 'Dang chay', 'bg-success-subtle text-success'],
            ['Weekend Sport Combo', 'Voucher 50k cho booking tu 700k', 'Sap kich hoat', 'bg-warning-subtle text-warning'],
            ['New Partner Launch', 'Mien phi phi nen tang 7 ngay dau', 'Noi bo', 'bg-info-subtle text-info'],
        ] as [$name, $desc, $status, $class])
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <span class="badge {{ $class }}">{{ $status }}</span>
                        <h5 class="fw-bold mt-3">{{ $name }}</h5>
                        <p class="text-muted mb-0">{{ $desc }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
