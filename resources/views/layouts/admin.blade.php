<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản lý') — SportBook Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/admin.scss', 'resources/js/app.js'])
    @stack('head')
</head>
<body style="font-family: 'Inter', sans-serif;">
<div class="d-flex">

    @include('layouts.partials.admin.sidebar')

    {{-- ===== MAIN AREA ===== --}}
    <div class="flex-grow-1 d-flex flex-column" style="min-width:0; min-height:100vh;">

        @include('layouts.partials.admin.topbar')

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible m-3 py-2 px-3 rounded-3" style="font-size:0.875rem" role="alert">
                <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible m-3 py-2 px-3 rounded-3" style="font-size:0.875rem" role="alert">
                <i class="fas fa-circle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Page Content --}}
        <div class="flex-grow-1 p-0">
            @yield('content')
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
