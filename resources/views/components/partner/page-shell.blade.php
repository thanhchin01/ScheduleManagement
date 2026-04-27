@props([
    'contentClass' => 'p-6 lg:p-8 min-w-0',
])

<div class="flex min-h-screen bg-slate-50">
    <x-partner.sidebar />

    <main class="flex-1 {{ $contentClass }}">
        @guest
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Dang xem giao dien partner o che do preview, khong can dang nhap.
            </div>
        @endguest

        {{ $slot }}
    </main>
</div>
