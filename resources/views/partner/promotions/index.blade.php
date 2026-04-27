@extends('layouts.user')

@section('title', 'Khuyen mai')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header title="Chuong trinh khuyen mai" description="Theo doi voucher, khung gio giam gia va cac campaign sap den." />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @foreach([
            ['Happy Hour 14-17h', 'Giam 20% cho khung gio thap diem', '01/05 - 31/05', 'badge-green'],
            ['Combo san + nuoc', 'Tang voucher 30.000d cho don tu 500.000d', 'Bat dau ngay', 'badge-blue'],
            ['Weekend Prime', 'Giam 10% cho khach dat san truoc 3 ngay', 'Thu 7 - Chu nhat', 'badge-amber'],
        ] as [$name, $desc, $time, $badge])
            <div class="card p-6">
                <span class="badge {{ $badge }}">{{ $time }}</span>
                <h3 class="text-lg font-bold text-slate-800 mt-4">{{ $name }}</h3>
                <p class="text-sm text-slate-500 mt-2">{{ $desc }}</p>
                <div class="mt-6 flex gap-2">
                    <button type="button" class="btn-primary flex-1 justify-center">Chi tiet</button>
                    <button type="button" class="btn-secondary">Tam dung</button>
                </div>
            </div>
        @endforeach
    </div>
</x-partner.page-shell>
@endsection
