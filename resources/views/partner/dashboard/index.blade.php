@extends('layouts.portal')

@section('title', 'Partner Dashboard')

@section('content')
@component('partner.partials.shell')
    @include('partner.partials.page-header', [
        'title' => 'Tong quan van hanh',
        'description' => 'Theo doi booking, doanh thu, ti le lap day va cac viec can xu ly trong ngay.'
    ])

    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @include('partner.partials.metric', ['label' => 'Doanh thu hom nay', 'value' => '8.420.000d', 'icon' => 'fa-coins', 'tone' => 'emerald'])
        @include('partner.partials.metric', ['label' => 'Booking moi', 'value' => '26', 'icon' => 'fa-calendar-plus', 'tone' => 'blue'])
        @include('partner.partials.metric', ['label' => 'Cho xac nhan', 'value' => '5', 'icon' => 'fa-hourglass-half', 'tone' => 'amber'])
        @include('partner.partials.metric', ['label' => 'Danh gia TB', 'value' => '4.8/5', 'icon' => 'fa-star', 'tone' => 'stone'])
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.3fr_1fr]">
        <section class="portal-card p-4">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-extrabold text-stone-950">Lich san hom nay</h2>
                <a href="{{ route('partner.bookings') }}" class="text-sm font-bold text-emerald-700">Xem tat ca</a>
            </div>
            <div class="space-y-3">
                @foreach([
                    ['07:00 - 09:00', 'San 5A', 'Nguyen Van A', 'Da xac nhan'],
                    ['10:00 - 12:00', 'San 7B', 'Tran Thi B', 'Cho coc'],
                    ['17:00 - 19:00', 'San 5A', 'Le Hoang C', 'Da thanh toan'],
                    ['20:00 - 22:00', 'San Pickle 2', 'Pham Gia Bao', 'Cho xac nhan'],
                ] as [$time, $court, $customer, $status])
                    <div class="grid gap-3 rounded-md border border-stone-200 p-3 md:grid-cols-[120px_1fr_auto] md:items-center">
                        <strong class="text-emerald-800">{{ $time }}</strong>
                        <div>
                            <p class="font-bold text-stone-900">{{ $customer }}</p>
                            <p class="text-sm text-stone-500">{{ $court }}</p>
                        </div>
                        <span class="portal-badge {{ str_contains($status, 'Cho') ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $status }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="portal-card p-4">
            <h2 class="mb-4 font-extrabold text-stone-950">Viec can lam</h2>
            <div class="space-y-3">
                @foreach([
                    ['Xac nhan 5 booking cho gio toi', 'fa-calendar-check'],
                    ['Phan hoi 2 danh gia moi', 'fa-star-half-stroke'],
                    ['Kiem tra ton kho nuoc uong', 'fa-boxes-stacked'],
                    ['Duyet chuong trinh Happy Hour', 'fa-ticket'],
                ] as [$task, $icon])
                    <button class="flex w-full items-center gap-3 rounded-md border border-stone-200 p-3 text-left hover:border-emerald-700">
                        <span class="flex h-9 w-9 items-center justify-center rounded-md bg-stone-100 text-stone-700"><i class="fa-solid {{ $icon }}"></i></span>
                        <span class="text-sm font-semibold text-stone-800">{{ $task }}</span>
                    </button>
                @endforeach
            </div>
        </section>
    </div>
@endcomponent
@endsection
