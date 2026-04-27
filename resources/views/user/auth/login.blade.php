<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập — SportBook</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Inter] bg-slate-50 min-h-screen flex">

    {{-- Left decorative panel --}}
    <div class="hidden lg:flex flex-1 bg-gradient-to-br from-slate-900 via-green-950 to-slate-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10"
             style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
        <div class="relative flex flex-col justify-center items-center text-center p-12 w-full">
            <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mb-6">
                <i class="fa-solid fa-futbol text-white text-3xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-white mb-4">SportBook</h2>
            <p class="text-slate-300 text-lg max-w-xs">Đặt sân thể thao nhanh chóng, không cần gọi điện</p>

            <div class="mt-10 grid grid-cols-1 gap-4 w-full max-w-sm">
                @foreach([
                    ['fa-bolt','Đặt sân trong vài giây'],
                    ['fa-location-dot','Tìm sân gần nhà'],
                    ['fa-people-group','Ghép đội dễ dàng'],
                    ['fa-shield-halved','Thanh toán an toàn'],
                ] as [$icon, $label])
                    <div class="flex items-center gap-3 text-left bg-white/10 rounded-xl px-4 py-3">
                        <div class="w-8 h-8 bg-green-500/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid {{ $icon }} text-green-400 text-sm"></i>
                        </div>
                        <span class="text-white text-sm font-medium">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right: Form --}}
    <div class="w-full lg:w-[440px] flex flex-col justify-center px-8 py-12">
        <div class="max-w-sm mx-auto w-full">
            {{-- Mobile logo --}}
            <div class="flex items-center gap-2 mb-8 lg:hidden">
                <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-futbol text-white text-sm"></i>
                </div>
                <span class="font-bold text-lg">Sport<span class="text-green-600">Book</span></span>
            </div>

            <h1 class="text-2xl font-extrabold text-slate-800 mb-1">Chào mừng trở lại!</h1>
            <p class="text-slate-500 text-sm mb-8">Đăng nhập để tiếp tục đặt sân</p>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl mb-4">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="form-label">Email</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="email@example.com" required
                               class="form-input pl-10 @error('email') border-red-400 @enderror">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="form-label mb-0">Mật khẩu</label>
                        <a href="#" class="text-xs text-green-600 hover:underline">Quên mật khẩu?</a>
                    </div>
                    <div class="relative" x-data="{ show: false }">
                        <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input :type="show ? 'text' : 'password'" name="password" required
                               placeholder="Nhập mật khẩu" class="form-input pl-10 pr-10">
                        <button type="button" @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i :class="show ? 'fa-eye-slash' : 'fa-eye'" class="fa-solid text-sm"></i>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-green-600">
                    <span class="text-sm text-slate-600">Nhớ đăng nhập</span>
                </label>

                <button type="submit" class="btn-primary w-full justify-center py-3 text-base mt-2">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i>Đăng nhập
                </button>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-3 text-xs text-slate-400">hoặc đăng nhập với</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button class="btn-secondary justify-center py-2.5">
                    <img src="https://www.google.com/favicon.ico" class="w-4 h-4"> Google
                </button>
                <button class="btn-secondary justify-center py-2.5">
                    <i class="fa-brands fa-facebook text-blue-600"></i> Facebook
                </button>
            </div>

            <p class="text-center text-sm text-slate-500 mt-6">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="text-green-600 font-semibold hover:underline">Đăng ký ngay</a>
            </p>
        </div>
    </div>

</body>
</html>
