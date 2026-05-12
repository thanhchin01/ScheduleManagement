@extends('layouts.portal')

@section('title', 'Tim san')

@section('content')
<section class="border-b border-stone-200 bg-white">
    <div class="portal-container grid gap-8 py-8 lg:grid-cols-[1fr_360px] lg:items-end">
        <div>
            <p class="text-sm font-bold uppercase text-emerald-700">Dat san nhanh</p>
            <h1 class="mt-3 max-w-3xl text-3xl font-extrabold text-stone-950 md:text-5xl">Tim san phu hop theo mon, khu vuc va khung gio trong mot man hinh.</h1>
            <p class="mt-4 max-w-2xl text-base text-stone-600">Luon co san trong, gia theo gio vang, danh gia va dich vu di kem de user ra quyet dinh nhanh.</p>
        </div>

        <div class="portal-card p-4">
            <div class="mb-3 flex items-center justify-between">
                <span class="text-sm font-bold text-stone-900">Lich dat hien tai</span>
                <span class="portal-badge bg-emerald-50 text-emerald-700">3 san trong gan ban</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center text-xs">
                <div class="rounded-md bg-stone-50 p-3"><strong class="block text-lg text-stone-950">24</strong>ket qua</div>
                <div class="rounded-md bg-stone-50 p-3"><strong class="block text-lg text-stone-950">12</strong>quan</div>
                <div class="rounded-md bg-stone-50 p-3"><strong class="block text-lg text-stone-950">4.7</strong>danh gia</div>
            </div>
        </div>
    </div>
</section>

<section class="portal-container py-6">
    <form class="portal-card grid gap-3 p-4 lg:grid-cols-[1.3fr_1fr_1fr_1fr_auto]">
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Tu khoa</label>
            <input class="portal-input" value="{{ request('q') }}" placeholder="Ten san, dia chi, doi tac">
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Mon the thao</label>
            <select class="portal-input">
                <option>Tat ca</option>
                <option>Bong da</option>
                <option>Cau long</option>
                <option>Pickleball</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Khu vuc</label>
            <select class="portal-input">
                <option>TP.HCM</option>
                <option>Ha Noi</option>
                <option>Da Nang</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Ngay choi</label>
            <input type="date" class="portal-input" value="{{ date('Y-m-d') }}">
        </div>
        <div class="flex items-end">
            <button type="button" class="portal-btn-primary w-full"><i class="fa-solid fa-magnifying-glass"></i> Tim</button>
        </div>
    </form>
</section>

<section class="portal-container grid gap-6 pb-10 lg:grid-cols-[280px_1fr]">
    <aside class="portal-card h-fit p-4 lg:sticky lg:top-24">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-bold text-stone-950">Bo loc</h2>
            <button class="text-xs font-bold text-emerald-700">Dat lai</button>
        </div>
        <div class="space-y-5">
            <div>
                <label class="mb-2 block text-sm font-bold">Gia toi da</label>
                <input type="range" class="w-full accent-emerald-700" min="50000" max="600000" value="300000">
                <div class="mt-1 text-xs text-stone-500">50.000d - 600.000d/gio</div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-bold">Khung gio</label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach(['06-09', '09-12', '14-17', '17-21'] as $time)
                        <button type="button" class="rounded-md border border-stone-200 px-3 py-2 text-xs font-semibold hover:border-emerald-700">{{ $time }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="mb-2 block text-sm font-bold">Tien ich</label>
                <div class="space-y-2 text-sm text-stone-700">
                    @foreach(['Bai xe', 'Phong thay do', 'Cho thue dung cu', 'Do an nuoc uong'] as $item)
                        <label class="flex items-center gap-2"><input type="checkbox" class="rounded border-stone-300 text-emerald-700"> {{ $item }}</label>
                    @endforeach
                </div>
            </div>
        </div>
    </aside>

    <div>
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-stone-950">San phu hop</h2>
                <p class="text-sm text-stone-600">Sap xep theo san con trong va diem danh gia.</p>
            </div>
            <select class="portal-input max-w-48">
                <option>Gan nhat</option>
                <option>Gia thap truoc</option>
                <option>Danh gia cao</option>
            </select>
        </div>

        <div class="grid gap-4">
            @foreach($venues as $venue)
                <article class="portal-card overflow-hidden">
                    <div class="grid gap-4 md:grid-cols-[240px_1fr_auto]">
                        <img src="{{ $venue['image'] }}" alt="{{ $venue['name'] }}" class="h-56 w-full object-cover md:h-full">
                        <div class="p-4">
                            <div class="mb-2 flex flex-wrap items-center gap-2">
                                <span class="portal-badge bg-emerald-50 text-emerald-700">{{ $venue['type'] }}</span>
                                <span class="portal-badge bg-amber-50 text-amber-700"><i class="fa-solid fa-star mr-1"></i>{{ $venue['rating'] }} ({{ $venue['reviews'] }})</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-stone-950">{{ $venue['name'] }}</h3>
                            <p class="mt-1 text-sm text-stone-600"><i class="fa-solid fa-location-dot mr-1 text-emerald-700"></i>{{ $venue['district'] }}, TP.HCM</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach($venue['features'] as $feature)
                                    <span class="rounded-md bg-stone-100 px-2 py-1 text-xs font-semibold text-stone-600">{{ $feature }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex flex-col justify-between border-t border-stone-200 p-4 md:w-52 md:border-l md:border-t-0">
                            <div>
                                <p class="text-xs font-bold uppercase text-stone-500">Gia tu</p>
                                <p class="mt-1 text-xl font-extrabold text-emerald-800">{{ $venue['price'] }}</p>
                                <p class="mt-2 text-xs text-stone-500">Con 6 khung gio hom nay</p>
                            </div>
                            <a href="{{ route('user.venues.show', $venue['id']) }}" class="portal-btn-primary mt-4 w-full">Xem lich</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
