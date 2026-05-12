@php
    $partnerNav = [
        ['route' => 'partner.dashboard', 'label' => 'Tong quan', 'icon' => 'fa-gauge-high'],
        ['route' => 'partner.venues', 'label' => 'San va lich gia', 'icon' => 'fa-location-dot'],
        ['route' => 'partner.bookings', 'label' => 'Don dat san', 'icon' => 'fa-calendar-check'],
        ['route' => 'partner.products', 'label' => 'Dich vu di kem', 'icon' => 'fa-mug-hot'],
        ['route' => 'partner.promotions', 'label' => 'Khuyen mai', 'icon' => 'fa-ticket'],
        ['route' => 'partner.reviews', 'label' => 'Danh gia', 'icon' => 'fa-star'],
        ['route' => 'partner.payouts', 'label' => 'Tai chinh', 'icon' => 'fa-wallet'],
    ];
@endphp

<div class="portal-container py-6">
    <div class="grid gap-6 lg:grid-cols-[260px_1fr]">
        <aside class="portal-card h-fit p-4 lg:sticky lg:top-24">
            <div class="mb-5 border-b border-stone-200 pb-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-md bg-stone-900 text-white font-bold">K</div>
                    <div>
                        <p class="font-bold text-stone-900">Kim Hoa Sports</p>
                        <p class="text-xs font-semibold text-emerald-700">Doi tac dang hoat dong</p>
                    </div>
                </div>
            </div>

            <nav class="grid gap-1">
                @foreach($partnerNav as $item)
                    <a href="{{ route($item['route']) }}" class="partner-nav {{ request()->routeIs($item['route']) ? 'partner-nav-active' : '' }}">
                        <i class="fa-solid {{ $item['icon'] }} w-4"></i>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <section>
            {{ $slot }}
        </section>
    </div>
</div>
