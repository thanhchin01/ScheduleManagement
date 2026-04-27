@extends('layouts.user')

@section('title', 'Quan ly san')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header
        title="Danh sach san cua ban"
        description="Quan ly thong tin chi nhanh, bang gia, trang thai hoat dong va lich cao diem."
        :action-href="route('partner.venues.create')"
        action-label="Them chi nhanh moi"
    />

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach([
            ['id' => 1, 'name' => 'San bong Kim Hoa', 'address' => '123 Kim Hoa, Dong Da, Ha Noi', 'type' => 'SOCCER', 'courts' => 4, 'price' => '350.000d', 'status' => 'Dang hoat dong', 'is_primary' => true],
            ['id' => 2, 'name' => 'Cum san Le Trong Tan', 'address' => 'Le Trong Tan, Thanh Xuan, Ha Noi', 'type' => 'SOCCER', 'courts' => 3, 'price' => '400.000d', 'status' => 'Het khung gio toi', 'is_primary' => false],
            ['id' => 3, 'name' => 'Nha thi dau Victory', 'address' => 'Thu Duc, TP.HCM', 'type' => 'BADMINTON', 'courts' => 6, 'price' => '120.000d', 'status' => 'Sap bao tri', 'is_primary' => false],
        ] as $venue)
            <div class="card p-0 flex flex-col">
                <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&q=80&w=800" class="w-full h-44 object-cover" alt="{{ $venue['name'] }}">
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div class="flex gap-2">
                            <span class="badge badge-green">{{ $venue['type'] }}</span>
                            @if($venue['is_primary'])
                                <span class="badge bg-blue-600 text-white border-0">Cơ sở chính</span>
                            @endif
                        </div>
                        <span class="badge {{ $venue['status'] === 'Dang hoat dong' ? 'badge-green' : ($venue['status'] === 'Het khung gio toi' ? 'badge-amber' : 'badge-red') }}">{{ $venue['status'] }}</span>
                    </div>

                    <h3 class="font-bold text-lg text-slate-800 mb-1">{{ $venue['name'] }}</h3>
                    <p class="text-sm text-slate-500 mb-4">{{ $venue['address'] }}</p>

                    <div class="grid grid-cols-2 gap-3 text-sm mb-5">
                        <div class="rounded-xl bg-slate-50 p-3">
                            <div class="text-xs text-slate-500">So san nho</div>
                            <div class="font-semibold text-slate-800">{{ $venue['courts'] }}</div>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <div class="text-xs text-slate-500">Gia tu</div>
                            <div class="font-semibold text-green-600">{{ $venue['price'] }}</div>
                        </div>
                    </div>

                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-100">
                        <button type="button" class="text-sm font-semibold text-slate-600 hover:text-slate-800">Xem lich gia</button>
                        <a href="{{ route('partner.venues.edit', $venue['id']) }}" class="btn-secondary py-2 px-4">Chinh sua</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-partner.page-shell>
@endsection
