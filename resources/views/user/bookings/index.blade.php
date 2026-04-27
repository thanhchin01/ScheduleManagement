@extends('layouts.user')

@section('title', 'Lịch sử đặt sân — SportBook')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="section-title mb-6">Lịch sử đặt sân của bạn</h1>

    <div class="space-y-4">
        @forelse([
            ['Sân bóng Kim Hoa', 'Sân 5A', '18:00 - 19:00', '27/04/2026', '350.000đ', 'CONFIRMED'],
            ['Cầu lông Thắng Lợi', 'Sân 2', '20:00 - 21:00', '25/04/2026', '80.000đ', 'COMPLETED'],
        ] as [$venue, $sub, $time, $date, $price, $status])
            <div class="card p-5 flex flex-col md:flex-row items-center gap-6">
                <div class="w-20 h-20 bg-green-50 rounded-2xl flex items-center justify-center text-green-600">
                    <i class="fa-solid fa-calendar-check text-3xl"></i>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-1">
                        <h3 class="font-bold text-lg text-slate-800">{{ $venue }}</h3>
                        <span class="badge {{ $status === 'CONFIRMED' ? 'badge-green' : 'badge-slate' }} text-[10px]">
                            {{ $status === 'CONFIRMED' ? 'Đã xác nhận' : ($status === 'COMPLETED' ? 'Đã hoàn thành' : $status) }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500">{{ $sub }} • {{ $time }} • {{ $date }}</p>
                </div>
                <div class="text-right">
                    <div class="text-lg font-extrabold text-slate-800">{{ $price }}</div>
                    <button class="text-green-600 text-sm font-semibold hover:underline">Chi tiết hóa đơn</button>
                </div>
            </div>
        @empty
            <div class="text-center py-12 card bg-slate-50 border-dashed">
                <p class="text-slate-400">Bạn chưa có lịch đặt sân nào.</p>
                <a href="{{ route('venues.index') }}" class="btn-primary mt-4">Đặt sân ngay</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
