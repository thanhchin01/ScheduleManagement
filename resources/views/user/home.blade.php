@extends('layouts.user')

@section('title', 'SportBook — Đặt sân thể thao dễ dàng')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="relative bg-gradient-to-br from-slate-900 via-green-950 to-slate-900 text-white overflow-hidden">
    {{-- Background pattern --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 py-20 text-center">
        <div class="inline-flex items-center gap-2 bg-green-600/20 border border-green-500/30 text-green-400 px-4 py-1.5 rounded-full text-sm font-medium mb-6">
            <i class="fa-solid fa-location-dot"></i>
            Hiện có sân gần bạn
        </div>
        <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight tracking-tight">
            Đặt sân thể thao<br>
            <span class="text-green-400">không còn phức tạp</span>
        </h1>
        <p class="text-slate-300 text-lg max-w-2xl mx-auto mb-10">
            Tìm & đặt sân bóng đá, cầu lông, bóng chuyền trong vài giây. Không cần gọi điện, không cần chờ đợi.
        </p>

        {{-- Search Bar --}}
        <div class="bg-white rounded-2xl shadow-2xl p-2 max-w-3xl mx-auto">
            <form action="{{ route('venues.index') }}" method="GET">
                <div class="flex flex-col sm:flex-row gap-2">
                    {{-- Location --}}
                    <div class="flex items-center gap-2 flex-1 bg-slate-50 rounded-xl px-4 py-3">
                        <i class="fa-solid fa-location-dot text-green-600"></i>
                        <input type="text" name="city" placeholder="Thành phố / Tỉnh"
                               value="{{ auth()->user()?->city ?? '' }}"
                               class="bg-transparent flex-1 text-slate-700 text-sm outline-none placeholder:text-slate-400">
                    </div>
                    {{-- Category --}}
                    <div class="flex items-center gap-2 bg-slate-50 rounded-xl px-4 py-3 min-w-40">
                        <i class="fa-solid fa-futbol text-green-600"></i>
                        <select name="category" class="bg-transparent flex-1 text-slate-700 text-sm outline-none">
                            <option value="">Loại sân</option>
                            <option value="SOCCER">⚽ Bóng đá</option>
                            <option value="BADMINTON">🏸 Cầu lông</option>
                            <option value="VOLLEYBALL">🏐 Bóng chuyền</option>
                            <option value="PICKLEBALL">🎾 Pickleball</option>
                        </select>
                    </div>
                    {{-- Date --}}
                    <div class="flex items-center gap-2 bg-slate-50 rounded-xl px-4 py-3 min-w-36">
                        <i class="fa-solid fa-calendar text-green-600"></i>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}"
                               class="bg-transparent text-slate-700 text-sm outline-none">
                    </div>
                    {{-- Submit --}}
                    <button type="submit" class="btn-primary rounded-xl px-6 whitespace-nowrap">
                        <i class="fa-solid fa-magnifying-glass"></i> Tìm sân
                    </button>
                </div>
            </form>
        </div>

        {{-- Quick stats --}}
        <div class="flex justify-center gap-8 mt-10 text-sm text-slate-400">
            <div><span class="text-white font-bold text-lg">500+</span> Sân hoạt động</div>
            <div class="w-px bg-slate-700"></div>
            <div><span class="text-white font-bold text-lg">50K+</span> Đơn đặt mỗi tháng</div>
            <div class="w-px bg-slate-700"></div>
            <div><span class="text-white font-bold text-lg">4.8</span> ⭐ Đánh giá trung bình</div>
        </div>
    </div>
</section>

{{-- ===== SÂN GẦN BẠN ===== --}}
<section class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="section-title">
                <i class="fa-solid fa-location-dot text-green-600 mr-2"></i>
                Sân gần bạn
            </h2>
            <p class="section-sub">Khu vực {{ auth()->user()?->city ?? 'TP. Hồ Chí Minh' }}</p>
        </div>
        <a href="{{ route('venues.index') }}" class="btn-secondary text-sm py-2">
            Xem tất cả <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        {{-- Venue Card (lặp lại 4 lần, thực tế sẽ là @foreach $venues) --}}
        @forelse($nearbyVenues ?? [] as $venue)
            <a href="{{ route('venues.show', $venue) }}" class="venue-card block">
                <div class="relative">
                    <img src="{{ $venue->image_urls[0] ?? 'https://images.unsplash.com/photo-1556056504-5c7696c4c28d?w=400&h=250&fit=crop' }}"
                         class="venue-card-img" alt="{{ $venue->name }}">
                    <span class="absolute top-3 left-3 badge badge-green">
                        {{ $venue->category }}
                    </span>
                    @if($venue->has_promotion)
                        <span class="absolute top-3 right-3 badge badge-amber">
                            <i class="fa-solid fa-tag mr-1"></i>Ưu đãi
                        </span>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800 mb-1 truncate">{{ $venue->location->name }}</h3>
                    <p class="text-sm text-slate-500 mb-3 truncate">
                        <i class="fa-solid fa-location-dot mr-1 text-green-500"></i>
                        {{ $venue->location->district }}, {{ $venue->location->city }}
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1">
                            @for($i=1;$i<=5;$i++)
                                <i class="fa-solid fa-star text-xs {{ $i <= ($venue->average_rating ?? 4) ? 'star-filled' : 'star-empty' }}"></i>
                            @endfor
                            <span class="text-xs text-slate-500 ml-1">({{ $venue->reviews_count ?? 0 }})</span>
                        </div>
                        <span class="font-bold text-green-600 text-sm">
                            {{ number_format($venue->base_price_per_hour) }}đ/h
                        </span>
                    </div>
                </div>
            </a>
        @empty
            {{-- Placeholder cards khi chưa có dữ liệu --}}
            @for($i = 0; $i < 4; $i++)
                <div class="venue-card">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1556056504-5c7696c4c28d?w=400&h=250&fit=crop"
                             class="venue-card-img" alt="Sân thể thao">
                        <span class="absolute top-3 left-3 badge badge-green">SOCCER</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-slate-800 mb-1">Sân bóng đá Quận {{ $i+1 }}</h3>
                        <p class="text-sm text-slate-500 mb-3">
                            <i class="fa-solid fa-location-dot mr-1 text-green-500"></i>
                            Quận {{ $i+1 }}, TP. HCM
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1">
                                @for($s=1;$s<=5;$s++)
                                    <i class="fa-solid fa-star text-xs star-filled"></i>
                                @endfor
                                <span class="text-xs text-slate-500 ml-1">({{ rand(20,150) }})</span>
                            </div>
                            <span class="font-bold text-green-600 text-sm">150.000đ/h</span>
                        </div>
                    </div>
                </div>
            @endfor
        @endforelse
    </div>
</section>

{{-- ===== THỂ LOẠI ===== --}}
<section class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="section-title text-center mb-2">Chọn loại sân</h2>
        <p class="section-sub text-center mb-8">Đa dạng môn thể thao, đặt ngay hôm nay</p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                ['icon'=>'⚽','name'=>'Bóng đá','count'=>'250+ sân','category'=>'SOCCER','color'=>'from-green-500 to-green-600'],
                ['icon'=>'🏸','name'=>'Cầu lông','count'=>'180+ sân','category'=>'BADMINTON','color'=>'from-blue-500 to-blue-600'],
                ['icon'=>'🏐','name'=>'Bóng chuyền','count'=>'80+ sân','category'=>'VOLLEYBALL','color'=>'from-amber-500 to-amber-600'],
                ['icon'=>'🎾','name'=>'Pickleball','count'=>'40+ sân','category'=>'PICKLEBALL','color'=>'from-purple-500 to-purple-600'],
            ] as $sport)
                <a href="{{ route('venues.index', ['category' => $sport['category']]) }}"
                   class="group relative bg-gradient-to-br {{ $sport['color'] }} rounded-2xl p-6 text-white text-center hover:shadow-lg hover:scale-105 transition-all duration-200 cursor-pointer">
                    <div class="text-4xl mb-3">{{ $sport['icon'] }}</div>
                    <div class="font-bold text-lg">{{ $sport['name'] }}</div>
                    <div class="text-sm opacity-80 mt-1">{{ $sport['count'] }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== MATCHMAKING ===== --}}
<section class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="section-title">
                <i class="fa-solid fa-people-group text-green-600 mr-2"></i>
                Tìm người chơi cùng
            </h2>
            <p class="section-sub">Ghép đội, chơi vui — không cần lo thiếu người</p>
        </div>
        <a href="{{ route('match.index') }}" class="btn-secondary text-sm py-2">Xem tất cả</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($matchPosts ?? [] as $post)
            <a href="{{ route('match.show', $post) }}" class="card p-5 hover:shadow-md hover:-translate-y-1 transition-all duration-200 block">
                <div class="flex items-start justify-between mb-3">
                    <span class="badge badge-green">{{ $post->service->category }}</span>
                    <span class="badge {{ $post->status === 'OPEN' ? 'badge-green' : 'badge-slate' }}">
                        {{ $post->status === 'OPEN' ? 'Còn chỗ' : 'Đầy' }}
                    </span>
                </div>
                <h3 class="font-semibold text-slate-800 mb-1">{{ $post->title }}</h3>
                <p class="text-sm text-slate-500 mb-3">
                    <i class="fa-solid fa-location-dot mr-1"></i>{{ $post->service->location->name }}
                </p>
                <div class="flex items-center gap-4 text-sm text-slate-600">
                    <span><i class="fa-solid fa-calendar mr-1 text-green-500"></i>{{ \Carbon\Carbon::parse($post->play_date)->format('d/m') }}</span>
                    <span><i class="fa-solid fa-clock mr-1 text-green-500"></i>{{ $post->start_time }}</span>
                    <span class="ml-auto font-semibold text-green-600">{{ $post->current_players }}/{{ $post->max_players }} người</span>
                </div>
            </a>
        @empty
            {{-- Placeholder --}}
            @for($i = 0; $i < 3; $i++)
                <div class="card p-5">
                    <div class="flex items-start justify-between mb-3">
                        <span class="badge badge-green">SOCCER</span>
                        <span class="badge badge-green">Còn chỗ</span>
                    </div>
                    <h3 class="font-semibold text-slate-800 mb-1">Tìm 2 người đá sân 5 buổi tối</h3>
                    <p class="text-sm text-slate-500 mb-3"><i class="fa-solid fa-location-dot mr-1"></i>Sân bóng Quận 1</p>
                    <div class="flex items-center gap-4 text-sm text-slate-600">
                        <span><i class="fa-solid fa-calendar mr-1 text-green-500"></i>30/04</span>
                        <span><i class="fa-solid fa-clock mr-1 text-green-500"></i>19:00</span>
                        <span class="ml-auto font-semibold text-green-600">3/5 người</span>
                    </div>
                </div>
            @endfor
        @endforelse
    </div>

    {{-- CTA --}}
    <div class="text-center mt-8">
        <a href="{{ route('match.create') }}" class="btn-accent">
            <i class="fa-solid fa-plus"></i> Đăng bài tìm người chơi
        </a>
    </div>
</section>

@endsection
