@extends('layouts.portal')

@section('title', 'Dich vu di kem')

@section('content')
@component('partner.partials.shell')
    @include('partner.partials.page-header', [
        'title' => 'Dich vu di kem',
        'description' => 'Quan ly do uong, thue dung cu, combo va ton kho ban kem booking.'
    ])

    <div class="mb-6 flex flex-wrap gap-2">
        <button class="portal-btn-primary"><i class="fa-solid fa-plus"></i> Them san pham</button>
        <button class="portal-btn-secondary"><i class="fa-solid fa-file-import"></i> Nhap ton kho</button>
        <button class="portal-btn-secondary"><i class="fa-solid fa-tags"></i> Tao combo</button>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Nuoc suoi Lavie', '12.000d', '82 chai', 'DRINK'],
            ['Pocari Sweat', '18.000d', '34 chai', 'DRINK'],
            ['Ao bib doi tap', '25.000d', '18 bo', 'EQUIPMENT'],
            ['Thue vot cau long', '40.000d', '10 cay', 'EQUIPMENT'],
        ] as [$name, $price, $stock, $category])
            <article class="portal-card p-4">
                <div class="mb-4 flex h-28 items-center justify-center rounded-md bg-stone-100 text-3xl text-stone-500">
                    <i class="fa-solid {{ $category === 'DRINK' ? 'fa-bottle-water' : 'fa-shirt' }}"></i>
                </div>
                <span class="portal-badge bg-stone-100 text-stone-700">{{ $category }}</span>
                <h2 class="mt-3 font-extrabold text-stone-950">{{ $name }}</h2>
                <p class="mt-1 text-lg font-bold text-emerald-800">{{ $price }}</p>
                <p class="text-sm text-stone-500">Ton kho: {{ $stock }}</p>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    <button class="portal-btn-secondary py-1.5">Sua</button>
                    <button class="portal-btn-primary py-1.5">Bat ban</button>
                </div>
            </article>
        @endforeach
    </div>
@endcomponent
@endsection
