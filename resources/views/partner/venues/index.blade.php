@extends('layouts.portal')

@section('title', 'Quan ly san')

@section('content')
@component('partner.partials.shell')
    @include('partner.partials.page-header', [
        'title' => 'San va lich gia',
        'description' => 'Quan ly chi nhanh, san nho, trang thai mo ban va bang gia theo khung gio.'
    ])

    <div class="mb-6 flex flex-wrap gap-2">
        <button class="portal-btn-primary"><i class="fa-solid fa-plus"></i> Them san</button>
        <button class="portal-btn-secondary"><i class="fa-solid fa-calendar-days"></i> Cau hinh lich tuan</button>
        <button class="portal-btn-secondary"><i class="fa-solid fa-ban"></i> Tao ngay nghi</button>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        @foreach([
            ['San bong Kim Hoa', '4 san nho', 'Bong da', 'Dang mo ban', '280.000d'],
            ['Victory Badminton Hall', '8 san nho', 'Cau long', 'Gan kin lich', '120.000d'],
            ['Pickleball Central', '3 san nho', 'Pickleball', 'Bao tri 1 san', '180.000d'],
        ] as [$name, $courts, $type, $status, $price])
            <article class="portal-card overflow-hidden">
                <div class="h-36 bg-[url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=900&q=80')] bg-cover bg-center"></div>
                <div class="p-4">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="portal-badge bg-emerald-50 text-emerald-700">{{ $type }}</span>
                        <span class="text-xs font-bold text-stone-500">{{ $courts }}</span>
                    </div>
                    <h2 class="text-lg font-extrabold text-stone-950">{{ $name }}</h2>
                    <p class="mt-1 text-sm text-stone-600">Gia tu <strong class="text-emerald-800">{{ $price }}/gio</strong></p>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="portal-badge {{ str_contains($status, 'Bao') ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $status }}</span>
                        <button class="portal-btn-secondary py-1.5"><i class="fa-solid fa-pen"></i> Sua</button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <section class="portal-card mt-6 p-4">
        <h2 class="mb-4 font-extrabold text-stone-950">Bang gia nhanh</h2>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-3 py-3">San</th>
                        <th class="px-3 py-3">06:00-12:00</th>
                        <th class="px-3 py-3">12:00-17:00</th>
                        <th class="px-3 py-3">17:00-21:00</th>
                        <th class="px-3 py-3">Cuoi tuan</th>
                        <th class="px-3 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach(['San 5A', 'San 5B', 'Pickle 1'] as $court)
                        <tr>
                            <td class="px-3 py-3 font-bold">{{ $court }}</td>
                            <td class="px-3 py-3">180.000d</td>
                            <td class="px-3 py-3">220.000d</td>
                            <td class="px-3 py-3">320.000d</td>
                            <td class="px-3 py-3">350.000d</td>
                            <td class="px-3 py-3 text-right"><button class="font-bold text-emerald-700">Cap nhat</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endcomponent
@endsection
