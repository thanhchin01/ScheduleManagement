@extends('layouts.user')

@section('title', 'Đăng tin tìm đồng đội — SportBook')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-slate-800">Đăng tin tìm đồng đội</h1>
        <p class="text-slate-500 mt-2">Chia sẻ thông tin trận đấu để mọi người cùng tham gia</p>
    </div>

    <div class="card p-8">
        <form action="#" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">Môn thể thao</label>
                    <select class="form-input">
                        <option>Bóng đá (Sân 5)</option>
                        <option>Bóng đá (Sân 7)</option>
                        <option>Cầu lông</option>
                        <option>Bóng chuyền</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Trình độ mong muốn</label>
                    <select class="form-input">
                        <option>Mọi trình độ</option>
                        <option>Nhập môn / Yếu</option>
                        <option>Trung bình</option>
                        <option>Khá / Bán chuyên</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label">Tiêu đề tin đăng</label>
                <input type="text" class="form-input" placeholder="VD: Tìm 2 đối thủ đá giao lưu sân 5 tối nay">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="form-label">Ngày chơi</label>
                    <input type="date" class="form-input" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-label">Giờ bắt đầu</label>
                    <input type="time" class="form-input" value="18:00">
                </div>
                <div>
                    <label class="form-label">Giờ kết thúc</label>
                    <input type="time" class="form-input" value="19:00">
                </div>
            </div>

            <div>
                <label class="form-label">Địa điểm / Sân (Nếu đã đặt)</label>
                <input type="text" class="form-input" placeholder="VD: Sân bóng Kim Hoa, Quận Đống Đa">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">Số người đang thiếu</label>
                    <input type="number" class="form-input" placeholder="2">
                </div>
                <div>
                    <label class="form-label">Phí dự kiến (người/trận)</label>
                    <input type="text" class="form-input" placeholder="VD: 50.000đ">
                </div>
            </div>

            <div>
                <label class="form-label">Mô tả thêm</label>
                <textarea class="form-input h-32" placeholder="Ghi chú về nội quy trận đấu, cách thức liên lạc..."></textarea>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
                <button type="submit" class="btn-primary flex-1 justify-center py-3">
                    Đăng tin ngay
                </button>
                <a href="{{ route('match.index') }}" class="btn-secondary py-3 px-8 text-center">
                    Hủy bỏ
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
