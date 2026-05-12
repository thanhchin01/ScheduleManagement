@extends('layouts.portal')

@section('title', 'Don dat san')

@section('content')
@component('partner.partials.shell')
    @include('partner.partials.page-header', [
        'title' => 'Don dat san',
        'description' => 'Xu ly booking theo trang thai thanh toan, check-in va yeu cau huy doi.'
    ])

    <div class="mb-4 grid gap-3 md:grid-cols-[1fr_160px_160px_auto]">
        <input class="portal-input" placeholder="Tim ma don, ten khach, so dien thoai">
        <select class="portal-input"><option>Tat ca trang thai</option><option>Cho xac nhan</option><option>Da coc</option></select>
        <input type="date" class="portal-input" value="{{ date('Y-m-d') }}">
        <button class="portal-btn-primary"><i class="fa-solid fa-filter"></i> Loc</button>
    </div>

    <section class="portal-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Ma don</th>
                        <th class="px-4 py-3">Khach</th>
                        <th class="px-4 py-3">San va gio</th>
                        <th class="px-4 py-3">Thanh toan</th>
                        <th class="px-4 py-3">Trang thai</th>
                        <th class="px-4 py-3 text-right">Thao tac</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach([
                        ['BK-1024', 'Nguyen Van A', 'San 5A, 18:00-19:00', 'Da coc 50%', 'Cho xac nhan'],
                        ['BK-1025', 'Tran Thi B', 'San 7B, 20:00-22:00', 'Da thanh toan', 'Da xac nhan'],
                        ['BK-1026', 'Le Hoang C', 'Pickle 1, 07:00-08:00', 'Chua thanh toan', 'Cho coc'],
                    ] as [$code, $customer, $slot, $payment, $status])
                        <tr>
                            <td class="px-4 py-3 font-bold text-stone-950">{{ $code }}</td>
                            <td class="px-4 py-3">{{ $customer }}<span class="block text-xs text-stone-500">0909 123 456</span></td>
                            <td class="px-4 py-3">{{ $slot }}</td>
                            <td class="px-4 py-3 font-semibold text-emerald-800">{{ $payment }}</td>
                            <td class="px-4 py-3"><span class="portal-badge bg-amber-50 text-amber-700">{{ $status }}</span></td>
                            <td class="px-4 py-3 text-right">
                                <button class="font-bold text-emerald-700">Xu ly</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endcomponent
@endsection
