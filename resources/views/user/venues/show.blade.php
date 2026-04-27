@extends('layouts.user')

@section('title', ($service->name ?? 'Chi tiết sân') . ' — SportBook')

@section('content')

{{-- Gallery --}}
<section class="bg-black">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-4 grid-rows-2 gap-1 h-80 md:h-[420px]">
            @php $imgs = $service->image_urls ?? [
                'https://images.unsplash.com/photo-1556056504-5c7696c4c28d?w=800&h=500&fit=crop',
                'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=400&h=250&fit=crop',
                'https://images.unsplash.com/photo-1438565434616-3ef039228b15?w=400&h=250&fit=crop',
                'https://images.unsplash.com/photo-1566223291096-af8e0c4ee7f4?w=400&h=250&fit=crop',
                'https://images.unsplash.com/photo-1571008887538-b36bb32f4571?w=400&h=250&fit=crop',
            ]; @endphp
            <div class="col-span-2 row-span-2">
                <img src="{{ $imgs[0] }}" class="w-full h-full object-cover" alt="Sân chính">
            </div>
            @foreach(array_slice($imgs, 1, 4) as $img)
                <div class="col-span-1 row-span-1">
                    <img src="{{ $img }}" class="w-full h-full object-cover" alt="">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Main Content --}}
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Left: Info --}}
        <div class="flex-1 min-w-0">

            {{-- Header --}}
            <div class="mb-6">
                <div class="flex items-start gap-3 mb-2">
                    <span class="badge badge-green text-sm mt-1">{{ $service->category ?? 'SOCCER' }}</span>
                </div>
                <h1 class="text-3xl font-bold text-slate-800 mb-2">
                    {{ $service->location->name ?? 'Sân bóng đá Trung tâm' }}
                </h1>
                <p class="text-slate-500 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot text-green-500"></i>
                    {{ $service->location->address ?? '123 Nguyễn Huệ' }},
                    {{ $service->location->district ?? 'Quận 1' }},
                    {{ $service->location->city ?? 'TP. HCM' }}
                    <a href="#" class="text-green-600 text-sm ml-2 hover:underline">Xem bản đồ</a>
                </p>
                <div class="flex items-center gap-4 mt-3">
                    <div class="flex items-center gap-1">
                        @for($i=1;$i<=5;$i++)
                            <i class="fa-solid fa-star text-sm {{ $i <= 4 ? 'star-filled' : 'star-empty' }}"></i>
                        @endfor
                        <span class="text-sm font-semibold ml-1">4.8</span>
                        <span class="text-sm text-slate-400">(125 đánh giá)</span>
                    </div>
                    <span class="text-slate-300">•</span>
                    <span class="text-sm text-slate-500"><i class="fa-solid fa-phone mr-1"></i>{{ $service->location->contact_phone ?? '0909 123 456' }}</span>
                </div>
            </div>

            {{-- Tabs --}}
            <div x-data="{ tab: 'info' }">
                <div class="flex border-b border-slate-200 mb-6 gap-1">
                    @foreach([['info','Thông tin'],['schedule','Lịch & Giá'],['reviews','Đánh giá'],['food','Đồ ăn & Uống']] as [$id, $label])
                        <button @click="tab = '{{ $id }}'"
                                :class="tab === '{{ $id }}' ? 'border-b-2 border-green-600 text-green-600 font-semibold' : 'text-slate-500 hover:text-slate-700'"
                                class="px-4 py-3 text-sm transition-colors whitespace-nowrap">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Tab: Thông tin --}}
                <div x-show="tab === 'info'" x-transition>
                    <div class="prose prose-sm max-w-none text-slate-600 mb-6">
                        <p>{{ $service->description ?? 'Sân thể thao chất lượng cao, cơ sở vật chất hiện đại, đảm bảo trải nghiệm tuyệt vời cho người chơi.' }}</p>
                    </div>
                    <h3 class="font-semibold text-slate-800 mb-3">Tiện ích</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($service->location->amenities ?? [] as $amenity)
                            <div class="flex items-center gap-2 text-sm text-slate-600">
                                <i class="{{ $amenity->icon_class }} text-green-500 w-4"></i>
                                {{ $amenity->name }}
                            </div>
                        @endforeach
                        {{-- Demo amenities --}}
                        @foreach([
                            ['fa-solid fa-wifi','WiFi miễn phí'],
                            ['fa-solid fa-car','Bãi đỗ xe'],
                            ['fa-solid fa-shower','Phòng tắm'],
                            ['fa-solid fa-droplet','Nước uống'],
                            ['fa-solid fa-shirt','Cho thuê áo'],
                            ['fa-solid fa-lightbulb','Đèn chiếu sáng'],
                        ] as [$icon, $name])
                            <div class="flex items-center gap-2 text-sm text-slate-600">
                                <i class="{{ $icon }} text-green-500 w-4"></i> {{ $name }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tab: Lịch & Giá --}}
                <div x-show="tab === 'schedule'" x-transition>
                    <p class="text-sm text-slate-500 mb-4">Chọn khung giờ muốn đặt cho ngày <strong>{{ date('d/m/Y') }}</strong></p>

                    {{-- Legend --}}
                    <div class="flex flex-wrap gap-3 mb-4 text-xs">
                        <div class="flex items-center gap-1.5"><div class="w-4 h-4 rounded bg-green-50 border border-green-200"></div>Còn trống</div>
                        <div class="flex items-center gap-1.5"><div class="w-4 h-4 rounded bg-amber-50 border border-amber-200"></div>Giờ vàng</div>
                        <div class="flex items-center gap-1.5"><div class="w-4 h-4 rounded bg-slate-100 border border-slate-200"></div>Đã đặt</div>
                    </div>

                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2">
                        @foreach($timeSlots ?? [] as $slot)
                            @php $isBooked = false; /* kiểm tra booking */ @endphp
                            <button class="time-slot {{ $isBooked ? 'time-slot-booked' : ($slot->price_modifier > 1 ? 'time-slot-peak' : 'time-slot-available') }}"
                                    data-slot-button
                                    data-slot="{{ $slot->id }}"
                                    data-time="{{ $slot->start_time }}"
                                    data-price="{{ $slot->price_modifier * $service->base_price_per_hour }}">
                                <div>{{ $slot->start_time }}</div>
                                <div class="text-xs opacity-75">{{ number_format($slot->price_modifier * ($service->base_price_per_hour ?? 150000)) }}đ</div>
                            </button>
                        @endforeach
                        {{-- Demo time slots --}}
                        @for($h = 6; $h < 22; $h++)
                            @php $isPeak = $h >= 17 && $h <= 21; $isBooked = in_array($h, [8,9,14,15,18]); @endphp
                            <button class="time-slot {{ $isBooked ? 'time-slot-booked' : ($isPeak ? 'time-slot-peak' : 'time-slot-available') }}"
                                    data-slot-button
                                    data-time="{{ sprintf('%02d:00', $h) }}"
                                    data-price="{{ ($isPeak ? 200 : 150) * 1000 }}"
                                    {{ $isBooked ? 'disabled' : '' }}>
                                <div>{{ sprintf('%02d:00', $h) }}</div>
                                <div class="text-xs opacity-75">{{ number_format(($isPeak ? 200 : 150) * 1000) }}đ</div>
                                @if($isPeak)<div class="text-[9px] font-bold">Giờ vàng</div>@endif
                            </button>
                        @endfor
                    </div>
                </div>

                {{-- Tab: Đánh giá --}}
                <div x-show="tab === 'reviews'" x-transition>
                    {{-- Summary --}}
                    <div class="flex items-center gap-6 p-5 bg-slate-50 rounded-2xl mb-6">
                        <div class="text-center">
                            <div class="text-5xl font-extrabold text-slate-800">4.8</div>
                            <div class="flex justify-center gap-0.5 my-1">
                                @for($i=0;$i<5;$i++)<i class="fa-solid fa-star text-amber-400 text-sm"></i>@endfor
                            </div>
                            <div class="text-xs text-slate-500">125 đánh giá</div>
                        </div>
                        <div class="flex-1 space-y-1.5">
                            @foreach([5=>78,4=>30,3=>12,2=>3,1=>2] as $star => $count)
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="text-slate-500 w-4">{{ $star }}★</span>
                                    <div class="flex-1 bg-slate-200 rounded-full h-2">
                                        <div class="bg-amber-400 h-2 rounded-full" style="width:{{ ($count/125)*100 }}%"></div>
                                    </div>
                                    <span class="text-slate-400 text-xs w-4">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Review list --}}
                    <div class="space-y-4">
                        @forelse($reviews ?? [] as $review)
                            <div class="card p-5">
                                <div class="flex items-start gap-3 mb-2">
                                    <img src="{{ $review->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($review->user->full_name ?? 'U').'&size=40&background=e2e8f0&color=64748b' }}"
                                         class="w-10 h-10 rounded-full" alt="">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-semibold text-sm text-slate-800">{{ $review->user->full_name ?? 'Người dùng' }}</span>
                                            <span class="text-xs text-slate-400">{{ $review->created_at?->diffForHumans() }}</span>
                                        </div>
                                        <div class="flex gap-0.5 mt-0.5">
                                            @for($i=1;$i<=5;$i++)
                                                <i class="fa-solid fa-star text-xs {{ $i <= ($review->rating ?? 5) ? 'star-filled' : 'star-empty' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-slate-600">{{ $review->comment ?? 'Sân rất tốt, dịch vụ chuyên nghiệp!' }}</p>
                                @if($review->partner_reply ?? false)
                                    <div class="mt-3 pl-4 border-l-2 border-green-300 bg-green-50 p-3 rounded-r-lg">
                                        <p class="text-xs font-semibold text-green-700 mb-1">Phản hồi từ chủ sân:</p>
                                        <p class="text-sm text-green-800">{{ $review->partner_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            {{-- Demo reviews --}}
                            @foreach(['Anh Minh','Chị Lan','Bạn Hùng'] as $name)
                                <div class="card p-5">
                                    <div class="flex items-start gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center font-bold text-green-600">{{ $name[0] }}</div>
                                        <div>
                                            <div class="font-semibold text-sm">{{ $name }}</div>
                                            <div class="flex gap-0.5 text-amber-400 text-xs">★★★★★</div>
                                        </div>
                                    </div>
                                    <p class="text-sm text-slate-600">Sân rất tốt, sạch sẽ và rộng rãi. Nhân viên nhiệt tình hỗ trợ. Sẽ quay lại lần sau!</p>
                                </div>
                            @endforeach
                        @endforelse
                    </div>
                </div>

                {{-- Tab: Đồ ăn & Uống --}}
                <div x-show="tab === 'food'" x-transition>
                    <p class="text-sm text-slate-500 mb-4">Đặt kèm đồ ăn & thức uống khi booking để nhận ưu đãi.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @forelse($products ?? [] as $product)
                            <div class="card p-4 flex flex-col">
                                <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1547496502-affa22d38842?w=200&h=150&fit=crop' }}"
                                     class="w-full h-32 object-cover rounded-xl mb-3" alt="{{ $product->name }}">
                                <div class="font-semibold text-sm text-slate-800">{{ $product->name }}</div>
                                <div class="text-green-600 font-bold text-sm mt-1">{{ number_format($product->price) }}đ</div>
                                <button class="btn-secondary text-xs py-1.5 mt-2 justify-center">+ Thêm vào đơn</button>
                            </div>
                        @empty
                            @foreach(['Nước suối Lavie','Pocari Sweat','Nước tăng lực','Bánh mì'] as $name)
                                <div class="card p-4">
                                    <img src="https://images.unsplash.com/photo-1547496502-affa22d38842?w=200&h=150&fit=crop" class="w-full h-32 object-cover rounded-xl mb-3" alt="">
                                    <div class="font-semibold text-sm">{{ $name }}</div>
                                    <div class="text-green-600 font-bold text-sm mt-1">{{ number_format(rand(10,30)*1000) }}đ</div>
                                    <button class="btn-secondary text-xs py-1.5 mt-2 w-full justify-center">+ Thêm</button>
                                </div>
                            @endforeach
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Booking Widget --}}
        <div class="w-full lg:w-80 flex-shrink-0">
            <div class="card p-5 sticky top-20" id="bookingWidget">
                <div class="text-center mb-4">
                    <div class="text-sm text-slate-500">Giá từ</div>
                    <div class="text-3xl font-extrabold text-green-600">{{ number_format($service->base_price_per_hour ?? 150000) }}<span class="text-base font-normal text-slate-500">đ/giờ</span></div>
                </div>

                <form action="{{ route('bookings.create') }}" method="GET">
                    <input type="hidden" name="service_id" value="{{ $service->id ?? 1 }}">

                    <div class="mb-4">
                        <label class="form-label">Ngày chơi</label>
                        <input type="date" name="booking_date" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" class="form-input">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Khung giờ đã chọn</label>
                        <div id="selectedSlots" class="min-h-12 p-3 bg-slate-50 rounded-xl text-sm text-slate-400 italic">
                            Chọn khung giờ từ bên trái...
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-4 mb-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Tiền sân</span>
                            <span id="subtotal" class="font-medium">0đ</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Đồ ăn kèm</span>
                            <span class="font-medium">0đ</span>
                        </div>
                        <div class="flex justify-between font-bold text-base border-t border-slate-100 pt-2 mt-2">
                            <span>Tổng cộng</span>
                            <span id="totalPrice" class="text-green-600">0đ</span>
                        </div>
                    </div>

                    @auth
                        <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
                            <i class="fa-solid fa-calendar-check mr-2"></i> Đặt sân ngay
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full justify-center py-3 text-base block text-center">
                            <i class="fa-solid fa-right-to-bracket mr-2"></i> Đăng nhập để đặt sân
                        </a>
                    @endauth

                    <p class="text-xs text-slate-400 text-center mt-3">Miễn phí hủy trước 24 giờ</p>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    @vite(['resources/js/client/venue-show.js'])
@endpush
@endsection
