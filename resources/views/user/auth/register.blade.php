@extends('layouts.user')

@section('title', 'Đăng ký tài khoản — SportBook')

@section('content')
<div class="min-h-[calc(100vh-16rem)] flex items-center justify-center py-12 px-4 bg-slate-50">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-slate-800">Tạo tài khoản mới</h1>
            <p class="text-slate-500 mt-2">Tham gia cộng đồng thể thao lớn nhất Việt Nam</p>
        </div>

        <div class="card p-8">
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="full_name" class="form-input" placeholder="Nguyễn Văn A" required>
                </div>

                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="name@example.com" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    <div>
                        <label class="form-label">Xác nhận</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="••••••••" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Địa chỉ (Tỉnh/Thành)</label>
                    <select name="city" class="form-input">
                        <option value="Hồ Chí Minh">TP. Hồ Chí Minh</option>
                        <option value="Hà Nội">Hà Nội</option>
                        <option value="Đà Nẵng">Đà Nẵng</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3 mt-4">
                    Đăng ký ngay
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-slate-500">
                Đã có tài khoản? <a href="{{ route('login') }}" class="text-green-600 font-semibold hover:underline">Đăng nhập</a>
            </div>
        </div>
    </div>
</div>
@endsection
