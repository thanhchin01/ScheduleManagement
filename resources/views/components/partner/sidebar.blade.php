@php
    $partnerName = auth()->user()?->partnerProfile?->business_name ?? 'San The Thao Demo';
    $ownerName = auth()->user()?->full_name ?? 'Doi tac Demo';
    $wallet = auth()->user()?->partnerProfile?->balance ?? 2500000;

    $navItems = [
        ['route' => 'partner.dashboard', 'icon' => 'fa-gauge-high', 'label' => 'Dashboard', 'active' => 'partner.dashboard'],
        ['group' => 'Quan ly'],
        ['route' => 'partner.venues.index', 'icon' => 'fa-location-dot', 'label' => 'San the thao', 'active' => 'partner.venues.*'],
        ['route' => 'partner.bookings.index', 'icon' => 'fa-calendar-check', 'label' => 'Don dat san', 'active' => 'partner.bookings.*', 'badge' => '3'],
        ['route' => 'partner.products.index', 'icon' => 'fa-mug-hot', 'label' => 'Dich vu di kem', 'active' => 'partner.products.*'],
        ['route' => 'partner.promotions.index', 'icon' => 'fa-tag', 'label' => 'Khuyen mai', 'active' => 'partner.promotions.*'],
        ['group' => 'Cong dong'],
        ['route' => 'partner.reviews.index', 'icon' => 'fa-star', 'label' => 'Danh gia', 'active' => 'partner.reviews.*'],
        ['route' => 'partner.match-posts.index', 'icon' => 'fa-people-group', 'label' => 'Bai dang ghep doi', 'active' => 'partner.match-posts.*'],
        ['group' => 'Tai chinh'],
        ['route' => 'partner.payouts', 'icon' => 'fa-wallet', 'label' => 'Vi va thanh toan', 'active' => 'partner.payouts'],
    ];
@endphp

<aside class="w-64 bg-white border-r border-slate-100 hidden lg:flex flex-col sticky top-16 h-[calc(100vh-4rem)]">
    <div class="p-5 border-b border-slate-100">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white font-bold">
                {{ strtoupper(substr($partnerName, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-bold text-sm text-slate-800 truncate">{{ $partnerName }}</div>
                <div class="text-xs text-slate-500 truncate">{{ $ownerName }}</div>
            </div>
        </div>
    </div>

    <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
        @foreach($navItems as $item)
            @if(isset($item['group']))
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-4 mb-2 mt-4">{{ $item['group'] }}</p>
            @else
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['active']) ? 'nav-item-active' : 'nav-item' }}">
                    <i class="fa-solid {{ $item['icon'] }} w-4"></i>
                    {{ $item['label'] }}
                    @if(isset($item['badge']))
                        <span class="ml-auto badge badge-amber text-[10px]">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endif
        @endforeach
    </nav>

    <div class="p-4 m-3 bg-gradient-to-br from-green-600 to-green-700 rounded-2xl text-white">
        <p class="text-[10px] opacity-80 mb-1">So du kha dung</p>
        <p class="text-lg font-extrabold">{{ number_format($wallet) }}d</p>
        <a href="{{ route('partner.payouts') }}" class="text-[10px] underline opacity-80 mt-2 block">Xem lich su thanh toan -></a>
    </div>
</aside>
