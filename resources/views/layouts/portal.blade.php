<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SportBook') - Schedule Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur">
        <div class="portal-container flex h-16 items-center justify-between gap-4">
            <a href="{{ route('user.search') }}" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-emerald-700 text-white">
                    <i class="fa-solid fa-futbol"></i>
                </span>
                <span class="text-lg font-extrabold tracking-tight">SportBook</span>
            </a>

            <nav class="hidden items-center gap-6 md:flex">
                <a href="{{ route('user.search') }}" class="text-sm font-semibold text-stone-600 hover:text-emerald-800">Tim san</a>
                <a href="{{ route('partner.register') }}" class="text-sm font-semibold text-stone-600 hover:text-emerald-800">Dang ky doi tac</a>
            </nav>

            <div class="hidden items-center gap-2 md:flex">
                <button class="portal-btn-secondary"><i class="fa-regular fa-bell"></i></button>
                <button class="portal-btn-primary"><i class="fa-solid fa-right-to-bracket"></i> Dang nhap</button>
            </div>

            <button class="portal-btn-secondary md:hidden" data-toggle-target="#mobileNav">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        <div id="mobileNav" class="hidden border-t border-stone-200 bg-white md:hidden">
            <div class="portal-container grid gap-2 py-3">
                <a href="{{ route('user.search') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-stone-700">Tim san</a>
                <a href="{{ route('partner.register') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-stone-700">Dang ky doi tac</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
