@extends('layouts.user')

@section('title', 'Tìm đồng đội — SportBook')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="section-title">Tìm đồng đội / Đối thủ</h1>
            <p class="section-sub">Tìm các trận đấu vãng lai đang thiếu người hoặc đăng tin tìm đối thủ cho đội của bạn.</p>
        </div>
        <a href="{{ route('match.create') }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Đăng tin mới
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Filters --}}
        <div class="lg:col-span-1">
            <div class="card p-6 sticky top-24">
                <h3 class="font-bold mb-4">Bộ lọc</h3>
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Môn thể thao</label>
                        <select class="form-input">
                            <option>Tất cả</option>
                            <option>Bóng đá</option>
                            <option>Cầu lông</option>
                            <option>Bóng chuyền</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Trình độ</label>
                        <div class="flex flex-wrap gap-2">
                            <button class="badge badge-slate border">Nhập môn</button>
                            <button class="badge badge-green">Trung bình</button>
                            <button class="badge badge-slate border">Bán chuyên</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Match List --}}
        <div class="lg:col-span-2 space-y-4">
            @foreach([1, 2, 3] as $i)
                <div class="card p-5 hover:border-green-300 transition-colors">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="badge badge-green">CẦU LÔNG</span>
                                <span class="text-xs text-slate-400">Đăng 2 giờ trước</span>
                            </div>
                            <h3 class="font-bold text-lg mb-2">Tìm 2 người đánh giao lưu tối nay @ Sân Thắng Lợi</h3>
                            <div class="grid grid-cols-2 gap-y-2 text-sm text-slate-600">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-calendar text-green-600 w-4"></i>
                                    20:00 - 22:00, Hôm nay
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-location-dot text-green-600 w-4"></i>
                                    Quận 3, TP. HCM
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-user-group text-green-600 w-4"></i>
                                    Cần: 2 người (Đã có 2)
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-coins text-green-600 w-4"></i>
                                    Chi phí: 50k/người
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center font-bold text-slate-500 mx-auto mb-2">MT</div>
                            <div class="text-xs font-medium">Minh Tuấn</div>
                            <a href="{{ route('match.show', $i) }}" class="btn-primary py-1 px-4 text-xs mt-3">Tham gia</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
