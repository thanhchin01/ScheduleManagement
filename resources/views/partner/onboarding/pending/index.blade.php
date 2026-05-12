@extends('layouts.portal')

@section('title', 'Ho so dang cho duyet')

@section('content')
<section class="portal-container py-10">
    <div class="mx-auto max-w-3xl portal-card p-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-start">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-amber-50 text-amber-700">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <p class="text-sm font-bold uppercase text-amber-700">Dang cho admin duyet</p>
                <h1 class="mt-2 text-2xl font-extrabold text-stone-950">Ho so doi tac chua duoc kich hoat.</h1>
                <p class="mt-3 text-stone-600">
                    User chi co the vao khu quan ly doi tac khi `partner_profiles.status = ACTIVE`.
                    Neu ho so dang `PENDING`, `REJECTED` hoac `SUSPENDED`, he thong giu user o trang trang thai nay.
                </p>

                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-md bg-stone-50 p-3">
                        <p class="text-xs font-bold uppercase text-stone-500">Trang thai</p>
                        <p class="mt-1 font-bold text-amber-700">PENDING</p>
                    </div>
                    <div class="rounded-md bg-stone-50 p-3">
                        <p class="text-xs font-bold uppercase text-stone-500">Thoi gian duyet</p>
                        <p class="mt-1 font-bold text-stone-900">1-2 ngay</p>
                    </div>
                    <div class="rounded-md bg-stone-50 p-3">
                        <p class="text-xs font-bold uppercase text-stone-500">Ho so</p>
                        <p class="mt-1 font-bold text-stone-900">Can xac minh</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="{{ route('partner.register') }}" class="portal-btn-secondary">Cap nhat ho so</a>
                    <a href="{{ route('user.search') }}" class="portal-btn-primary">Quay lai trang user</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
