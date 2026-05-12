@extends('layouts.portal')

@section('title', 'Khuyen mai')

@section('content')
@component('partner.partials.shell')
    @include('partner.partials.page-header', [
        'title' => 'Khuyen mai',
        'description' => 'Tao voucher, gio vang giam gia va campaign rieng cho tung chi nhanh.'
    ])

    <div class="grid gap-4 lg:grid-cols-3">
        @foreach([
            ['Happy Hour 14-17h', 'Giam 20% cho khung gio thap diem', 'Dang chay', 'bg-emerald-50 text-emerald-700'],
            ['Combo san + nuoc', 'Tang 6 chai nuoc cho booking tren 600.000d', 'Sap bat dau', 'bg-blue-50 text-blue-700'],
            ['Weekend Prime', 'Giam 10% neu dat truoc 72 gio', 'Tam dung', 'bg-amber-50 text-amber-700'],
        ] as [$name, $desc, $status, $tone])
            <article class="portal-card p-5">
                <span class="portal-badge {{ $tone }}">{{ $status }}</span>
                <h2 class="mt-4 text-lg font-extrabold text-stone-950">{{ $name }}</h2>
                <p class="mt-2 text-sm text-stone-600">{{ $desc }}</p>
                <div class="mt-5 grid grid-cols-2 gap-2">
                    <button class="portal-btn-primary">Chi tiet</button>
                    <button class="portal-btn-secondary">Tam dung</button>
                </div>
            </article>
        @endforeach
    </div>

    <section class="portal-card mt-6 p-5">
        <h2 class="mb-4 font-extrabold text-stone-950">Tao nhanh voucher</h2>
        <div class="grid gap-3 md:grid-cols-5">
            <input class="portal-input" value="GIAM20">
            <input class="portal-input" value="20%">
            <input class="portal-input" value="Toi da 80.000d">
            <input type="date" class="portal-input" value="{{ date('Y-m-d') }}">
            <button class="portal-btn-primary">Luu</button>
        </div>
    </section>
@endcomponent
@endsection
