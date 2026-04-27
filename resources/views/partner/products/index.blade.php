@extends('layouts.user')

@section('title', 'Dich vu di kem')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header title="Dich vu di kem" description="Quan ly menu nuoc uong, do an nhe va vat dung cho thue.">
        <x-slot:actions>
            <button type="button" class="btn-primary"><i class="fa-solid fa-plus"></i> Them san pham</button>
        </x-slot:actions>
    </x-partner.page-header>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach([
            ['Nuoc suoi Lavie', '12.000d', 'Con 82 chai', 'https://images.unsplash.com/photo-1561047029-3000c68339ca?w=400&h=250&fit=crop'],
            ['Pocari Sweat', '18.000d', 'Con 32 chai', 'https://images.unsplash.com/photo-1622484212850-eb596d769edc?w=400&h=250&fit=crop'],
            ['Ao bib doi tap', '25.000d', 'Con 18 bo', 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?w=400&h=250&fit=crop'],
            ['Bong da tap luyen', '90.000d', 'Con 06 qua', 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?w=400&h=250&fit=crop'],
        ] as [$name, $price, $stock, $image])
            <div class="card p-0 overflow-hidden">
                <img src="{{ $image }}" alt="{{ $name }}" class="h-36 w-full object-cover">
                <div class="p-4">
                    <div class="font-semibold text-slate-800">{{ $name }}</div>
                    <div class="text-green-600 font-bold mt-1">{{ $price }}</div>
                    <div class="text-xs text-slate-500 mt-2">{{ $stock }}</div>
                    <div class="mt-4 flex gap-2">
                        <button type="button" class="btn-secondary flex-1 justify-center">Sua</button>
                        <button type="button" class="btn-primary flex-1 justify-center">Bat ban</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-partner.page-shell>
@endsection
