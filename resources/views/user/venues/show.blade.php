@extends('layouts.portal')

@section('title', 'Chi tiet san')

@section('content')
<section class="bg-white">
    <div class="portal-container grid gap-1 py-4 md:grid-cols-4">
        <img class="h-72 w-full rounded-md object-cover md:col-span-2 md:h-96" src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=1200&q=80" alt="San">
        <img class="hidden h-96 w-full rounded-md object-cover md:block" src="https://images.unsplash.com/photo-1556056504-5c7696c4c28d?auto=format&fit=crop&w=800&q=80" alt="San phu">
        <img class="hidden h-96 w-full rounded-md object-cover md:block" src="https://images.unsplash.com/photo-1518604666860-9ed391f76460?auto=format&fit=crop&w=800&q=80" alt="Khu dich vu">
    </div>
</section>

<section class="portal-container grid gap-6 py-8 lg:grid-cols-[1fr_360px]">
    <div>
        <div class="mb-6">
            <span class="portal-badge bg-emerald-50 text-emerald-700">Bong da 5 nguoi</span>
            <h1 class="mt-3 text-3xl font-extrabold text-stone-950">San bong Kim Hoa</h1>
            <p class="mt-2 text-stone-600">123 Nguyen Hue, Quan 1, TP.HCM. San co nhan tao, den LED, bai xe va dich vu nuoc uong tai cho.</p>
        </div>

        <div class="portal-card p-4">
            <div class="mb-4 flex flex-wrap gap-2">
                <button data-tab-group="venue" data-tab-target="panel-slots" class="rounded-md bg-emerald-700 px-4 py-2 text-sm font-bold text-white">Lich va gia</button>
                <button data-tab-group="venue" data-tab-target="panel-services" class="rounded-md bg-white px-4 py-2 text-sm font-bold text-stone-700">Dich vu kem</button>
                <button data-tab-group="venue" data-tab-target="panel-reviews" class="rounded-md bg-white px-4 py-2 text-sm font-bold text-stone-700">Danh gia</button>
            </div>

            <div id="panel-slots" data-tab-panel="venue">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach($slots as [$time, $price])
                        <button type="button" data-slot-button data-time="{{ $time }}" data-price="{{ $price }}" class="rounded-md border border-stone-200 p-3 text-left {{ $price === 'Da dat' ? 'cursor-not-allowed bg-stone-100 text-stone-400' : 'hover:border-emerald-700' }}" @disabled($price === 'Da dat')>
                            <span class="block font-bold">{{ $time }}</span>
                            <span class="text-sm">{{ $price }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="panel-services" data-tab-panel="venue" class="hidden">
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach([['Nuoc suoi', '12.000d'], ['Ao bib', '25.000d'], ['Thue bong', '40.000d']] as [$name, $price])
                        <div class="rounded-md border border-stone-200 p-3">
                            <p class="font-bold">{{ $name }}</p>
                            <p class="text-sm text-emerald-700">{{ $price }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div id="panel-reviews" data-tab-panel="venue" class="hidden space-y-3">
                @foreach(['San dep, nhan vien ho tro nhanh.', 'Gia gio vang hop ly, bai xe rong.', 'Mat san tot, co khu nghi ro rang.'] as $comment)
                    <div class="rounded-md bg-stone-50 p-3 text-sm text-stone-700">
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <p class="mt-2">{{ $comment }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <aside class="portal-card h-fit p-5 lg:sticky lg:top-24">
        <p class="text-sm font-bold uppercase text-stone-500">Tom tat booking</p>
        <p class="mt-3 text-2xl font-extrabold text-emerald-800">Tu 280.000d/gio</p>
        <div class="mt-5 space-y-3">
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Ngay choi</label>
                <input type="date" class="portal-input" value="{{ date('Y-m-d') }}">
            </div>
            <div class="rounded-md bg-stone-50 p-3 text-sm">
                <span class="text-stone-500">Khung gio chon</span>
                <strong data-selected-slot class="mt-1 block text-stone-950">Chua chon</strong>
            </div>
            <button class="portal-btn-primary w-full"><i class="fa-solid fa-calendar-check"></i> Dat san</button>
            <button class="portal-btn-secondary w-full"><i class="fa-regular fa-message"></i> Chat voi doi tac</button>
        </div>
    </aside>
</section>
@endsection
