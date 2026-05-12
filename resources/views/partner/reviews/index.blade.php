@extends('layouts.portal')

@section('title', 'Danh gia')

@section('content')
@component('partner.partials.shell')
    @include('partner.partials.page-header', [
        'title' => 'Danh gia khach hang',
        'description' => 'Theo doi diem chat luong, phan hoi review moi va danh dau viec can cai thien.'
    ])

    <div class="mb-6 grid gap-4 md:grid-cols-3">
        @include('partner.partials.metric', ['label' => 'Diem trung binh', 'value' => '4.8/5', 'icon' => 'fa-star', 'tone' => 'amber'])
        @include('partner.partials.metric', ['label' => 'Review moi', 'value' => '12', 'icon' => 'fa-comment-dots', 'tone' => 'blue'])
        @include('partner.partials.metric', ['label' => 'Ty le phan hoi', 'value' => '92%', 'icon' => 'fa-reply', 'tone' => 'emerald'])
    </div>

    <div class="space-y-4">
        @foreach([
            ['Tran Minh', 5, 'San sach, den sang, nhan vien ho tro nhanh.', 'Chua phan hoi'],
            ['Ha Linh', 4, 'Bai xe hoi kho tim vao buoi toi.', 'Da ghi nhan'],
            ['Bao Tran', 5, 'Gia hop ly, dat lich nhanh.', 'Da phan hoi'],
        ] as [$name, $rating, $comment, $status])
            <article class="portal-card p-4">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-md bg-emerald-50 font-bold text-emerald-700">{{ substr($name, 0, 1) }}</div>
                            <div>
                                <p class="font-bold text-stone-950">{{ $name }}</p>
                                <p class="text-xs text-amber-500">{{ str_repeat('★', $rating) }}</p>
                            </div>
                        </div>
                        <p class="mt-3 text-sm text-stone-700">{{ $comment }}</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="portal-badge bg-stone-100 text-stone-700">{{ $status }}</span>
                        <button class="portal-btn-primary py-1.5">Tra loi</button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endcomponent
@endsection
