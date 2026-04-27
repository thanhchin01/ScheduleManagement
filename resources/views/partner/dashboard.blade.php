@extends('layouts.user')

@section('title', 'Partner Dashboard')

@section('content')
<x-partner.page-shell>
    @php
        $displayName = auth()->user()?->full_name ?? 'Doi tac Demo';
        $stats = [
            ['label' => 'Don dat thang nay', 'value' => '142', 'sub' => '+8 hom nay', 'color' => 'green', 'icon' => 'fa-calendar-check'],
            ['label' => 'Doanh thu thang', 'value' => '15.5M', 'sub' => '+12% so voi thang truoc', 'color' => 'blue', 'icon' => 'fa-coins'],
            ['label' => 'Danh gia trung binh', 'value' => '4.8/5', 'sub' => '125 luot danh gia', 'color' => 'amber', 'icon' => 'fa-star'],
            ['label' => 'Khung gio can xu ly', 'value' => '3', 'sub' => 'Co 2 yeu cau moi', 'color' => 'red', 'icon' => 'fa-clock'],
        ];
    @endphp

    <x-partner.page-header
        :title="'Xin chao, ' . $displayName"
        description="Day la dashboard preview voi du lieu cung de kiem tra UI partner."
        :action-href="route('partner.venues.create')"
        action-label="Them san moi"
    />

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        @foreach($stats as $stat)
            <x-partner.metric-card
                :label="$stat['label']"
                :value="$stat['value']"
                :sub="$stat['sub']"
                :color="$stat['color']"
                :icon="$stat['icon']"
            />
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <x-partner.table-card title="Lich dat hom nay" :action-href="route('partner.bookings.index')" action-label="Xem tat ca" class="xl:col-span-2">
            <div class="divide-y divide-slate-100">
                @foreach([
                    ['07:00 - 09:00', 'San 5A', 'Nguyen Van A', 'Da coc 50%', 'badge-green'],
                    ['10:00 - 12:00', 'San 7B', 'Tran Thi B', 'Cho xac nhan', 'badge-amber'],
                    ['17:00 - 19:00', 'San 5A', 'Le Hoang C', 'Thanh toan du', 'badge-blue'],
                ] as [$time, $court, $customer, $status, $badge])
                    <div class="flex flex-col gap-3 p-5 md:flex-row md:items-center">
                        <div class="w-full md:w-36">
                            <div class="text-sm font-bold text-slate-800">{{ $time }}</div>
                            <div class="text-xs text-slate-500">{{ $court }}</div>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold text-slate-800">{{ $customer }}</div>
                            <div class="text-xs text-slate-500">Yeu cau them nuoc va ao bib</div>
                        </div>
                        <span class="badge {{ $badge }}">{{ $status }}</span>
                    </div>
                @endforeach
            </div>
        </x-partner.table-card>

        <x-partner.table-card title="Danh gia moi nhat" :action-href="route('partner.reviews.index')" action-label="Phan hoi">
            <div class="p-5 space-y-4">
                @foreach([
                    ['Minh Tuan', 'San sach, den sang va nhan vien ho tro nhanh.', 5],
                    ['Ha Linh', 'Khung gio vang kin nhanh nhung trai nghiem tot.', 4],
                    ['Anh Quan', 'Can bo sung them cho xe may vao cuoi tuan.', 4],
                ] as [$user, $comment, $rating])
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr($user, 0, 1)) }}
                                </div>
                                <span class="text-sm font-semibold text-slate-800">{{ $user }}</span>
                            </div>
                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $rating ? '' : 'text-slate-200' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-slate-600">{{ $comment }}</p>
                    </div>
                @endforeach
            </div>
        </x-partner.table-card>
    </div>
</x-partner.page-shell>
@endsection
