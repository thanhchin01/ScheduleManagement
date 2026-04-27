@extends('layouts.user')

@section('title', 'Tìm sân thể thao')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- ===== SIDEBAR BỘ LỌC ===== --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="card p-5 sticky top-20">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-green-600"></i> Bộ lọc
                </h3>

                <form action="{{ route('venues.index') }}" method="GET" id="filterForm">
                    {{-- Tìm kiếm --}}
                    <div class="mb-5">
                        <label class="form-label">Tìm kiếm</label>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                            <input type="text" name="q" value="{{ request('q') }}"
                                   placeholder="Tên sân, địa chỉ..."
                                   class="form-input pl-9">
                        </div>
                    </div>

                    {{-- Khu vực --}}
                    <div class="mb-5">
                        <label class="form-label">Thành phố / Tỉnh</label>
                        <select name="city" class="form-input">
                            <option value="">Toàn quốc</option>
                            @foreach(['TP. Hồ Chí Minh','Hà Nội','Đà Nẵng','Cần Thơ','Bình Dương'] as $city)
                                <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Quận/Huyện --}}
                    <div class="mb-5">
                        <label class="form-label">Quận / Huyện</label>
                        <input type="text" name="district" value="{{ request('district') }}"
                               placeholder="Nhập quận/huyện..." class="form-input">
                    </div>

                    {{-- Loại sân --}}
                    <div class="mb-5">
                        <label class="form-label">Loại sân</label>
                        <div class="space-y-2">
                            @foreach([
                                ['value'=>'SOCCER','label'=>'⚽ Bóng đá'],
                                ['value'=>'BADMINTON','label'=>'🏸 Cầu lông'],
                                ['value'=>'VOLLEYBALL','label'=>'🏐 Bóng chuyền'],
                                ['value'=>'PICKLEBALL','label'=>'🎾 Pickleball'],
                                ['value'=>'STUDIO','label'=>'📸 Studio'],
                            ] as $cat)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="category[]" value="{{ $cat['value'] }}"
                                           {{ in_array($cat['value'], request('category', [])) ? 'checked' : '' }}
                                           class="rounded border-slate-300 text-green-600 focus:ring-green-500">
                                    <span class="text-sm text-slate-700">{{ $cat['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Khoảng giá --}}
                    <div class="mb-5">
                        <label class="form-label">
                            Giá/giờ
                            <span class="font-normal text-slate-400 ml-1" id="priceDisplay">
                                0đ — 500.000đ
                            </span>
                        </label>
                        <input type="range" name="max_price" min="50000" max="1000000" step="50000"
                               value="{{ request('max_price', 500000) }}" id="priceRange"
                               class="w-full accent-green-600">
                    </div>

                    {{-- Ngày --}}
                    <div class="mb-5">
                        <label class="form-label">Ngày chơi</label>
                        <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}"
                               class="form-input">
                    </div>

                    {{-- Đánh giá --}}
                    <div class="mb-5">
                        <label class="form-label">Đánh giá tối thiểu</label>
                        <div class="flex gap-2">
                            @foreach([1,2,3,4,5] as $star)
                                <label class="cursor-pointer">
                                    <input type="radio" name="min_rating" value="{{ $star }}"
                                           {{ request('min_rating') == $star ? 'checked' : '' }} class="sr-only peer">
                                    <span class="text-xl peer-checked:text-amber-400 text-slate-300 hover:text-amber-400 transition-colors">★</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center">
                        <i class="fa-solid fa-magnifying-glass"></i> Áp dụng
                    </button>
                    <a href="{{ route('venues.index') }}" class="btn-secondary w-full justify-center mt-2 text-sm">
                        Xóa bộ lọc
                    </a>
                </form>
            </div>
        </aside>

        {{-- ===== DANH SÁCH SÂN ===== --}}
        <div class="flex-1 min-w-0">
            {{-- Toolbar --}}
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h1 class="section-title">Danh sách sân</h1>
                    <p class="section-sub">
                        Tìm thấy <span class="font-semibold text-green-600">{{ $services->total() ?? 24 }}</span> sân
                        @if(request('city')) tại <strong>{{ request('city') }}</strong> @endif
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    {{-- Toggle View --}}
                    <button id="gridView" class="p-2 rounded-lg bg-green-600 text-white">
                        <i class="fa-solid fa-grid-2"></i>
                    </button>
                    <button id="listView" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                        <i class="fa-solid fa-list"></i>
                    </button>
                    {{-- Sort --}}
                    <select name="sort" id="sortSelect" form="filterForm" class="form-input py-2 w-auto">
                        <option value="nearest">Gần nhất</option>
                        <option value="price_asc">Giá thấp → cao</option>
                        <option value="price_desc">Giá cao → thấp</option>
                        <option value="rating">Đánh giá cao nhất</option>
                    </select>
                </div>
            </div>

            {{-- Active filters --}}
            @if(request()->anyFilled(['q','city','category','max_price','date']))
                <div class="flex flex-wrap gap-2 mb-4">
                    @if(request('city'))
                        <span class="badge badge-green">{{ request('city') }} <a href="{{ request()->url() }}?{{ http_build_query(request()->except('city')) }}" class="ml-1">×</a></span>
                    @endif
                    @if(request('q'))
                        <span class="badge badge-blue">"{{ request('q') }}" <a href="{{ request()->url() }}?{{ http_build_query(request()->except('q')) }}" class="ml-1">×</a></span>
                    @endif
                </div>
            @endif

            {{-- Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5" id="venueGrid">
                @forelse($services ?? [] as $service)
                    <a href="{{ route('venues.show', $service) }}" class="venue-card block">
                        <div class="relative">
                            <img src="{{ ($service->image_urls[0] ?? null) ?: 'https://images.unsplash.com/photo-1556056504-5c7696c4c28d?w=400&h=250&fit=crop' }}"
                                 class="venue-card-img" alt="{{ $service->name }}">
                            <span class="absolute top-3 left-3 badge badge-green">{{ $service->category }}</span>
                            <span class="absolute bottom-3 left-3 badge bg-black/60 text-white">
                                <i class="fa-solid fa-location-dot mr-1"></i>{{ $service->location->district ?? '' }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-slate-800 mb-1 truncate">{{ $service->name }}</h3>
                            <p class="text-xs text-slate-500 mb-3 truncate">{{ $service->location->address ?? '' }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1">
                                    <span class="text-amber-400 text-xs">★</span>
                                    <span class="text-xs font-medium">{{ number_format($service->average_rating ?? 4.7, 1) }}</span>
                                    <span class="text-xs text-slate-400">({{ $service->reviews_count ?? rand(10,100) }})</span>
                                </div>
                                <span class="font-bold text-green-600 text-sm">{{ number_format($service->base_price_per_hour) }}đ/h</span>
                            </div>
                        </div>
                    </a>
                @empty
                    {{-- Demo placeholders --}}
                    @for($i = 0; $i < 6; $i++)
                        <div class="venue-card">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-{{ ['1459865264687-595d652de67e','1574629810360-7efbbe195018','1438565434616-3ef039228b15','1566223291096-af8e0c4ee7f4','1571008887538-b36bb32f4571','1542349314-7702bae4e60c'][$i] }}?w=400&h=250&fit=crop" class="venue-card-img" alt="">
                                <span class="absolute top-3 left-3 badge badge-green">{{ ['SOCCER','BADMINTON','VOLLEYBALL','PICKLEBALL','SOCCER','BADMINTON'][$i] }}</span>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-slate-800 mb-1">Sân thể thao #{{ $i+1 }}</h3>
                                <p class="text-xs text-slate-500 mb-3">Quận {{ $i+1 }}, TP. HCM</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1 text-amber-400 text-xs">★★★★★ <span class="text-slate-400">({{ rand(10,80) }})</span></div>
                                    <span class="font-bold text-green-600 text-sm">{{ number_format(rand(100,300)*1000) }}đ/h</span>
                                </div>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>

            {{-- Pagination --}}
            @if(isset($services) && $services->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $services->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
    @vite(['resources/js/client/venue-index.js'])
@endpush

@endsection
