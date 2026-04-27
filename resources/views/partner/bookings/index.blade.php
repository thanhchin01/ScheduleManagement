@extends('layouts.user')

@section('title', 'Quan ly don dat san')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header title="Quan ly don dat san" description="Theo doi lich dat, tinh trang thanh toan va ghi chu cua khach hang.">
        <x-slot:actions>
            <input type="date" class="form-input py-2 text-sm" value="{{ date('Y-m-d') }}">
            <button type="button" class="btn-secondary">Loc du lieu</button>
        </x-slot:actions>
    </x-partner.page-header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <x-partner.metric-card label="Cho xac nhan" value="08" sub="Can xu ly trong 30 phut" color="amber" icon="fa-hourglass-half" />
        <x-partner.metric-card label="Da xac nhan" value="21" sub="Hom nay" color="green" icon="fa-circle-check" />
        <x-partner.metric-card label="Doanh thu tam tinh" value="12.8M" sub="Tinh ca do an, nuoc uong" color="blue" icon="fa-wallet" />
    </div>

    <x-partner.table-card title="Danh sach booking">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Ma don</th>
                        <th class="px-5 py-4">Khach hang</th>
                        <th class="px-5 py-4">San va thoi gian</th>
                        <th class="px-5 py-4">Thanh toan</th>
                        <th class="px-5 py-4">Trang thai</th>
                        <th class="px-5 py-4 text-right">Thao tac</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['BK-1001', 'Nguyen Van A', 'San 5A', '18:00 - 19:00, 27/04', '350.000d', 'Cho xac nhan', 'badge-amber'],
                        ['BK-1002', 'Le Thi B', 'San 7B', '20:00 - 21:00, 27/04', '600.000d', 'Da xac nhan', 'badge-green'],
                        ['BK-1003', 'Tran Van C', 'San 5A', '17:00 - 18:00, 28/04', '300.000d', 'Da hoan thanh', 'badge-blue'],
                    ] as [$code, $name, $court, $time, $price, $status, $badge])
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $code }}</td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-800">{{ $name }}</div>
                                <div class="text-xs text-slate-500">SDT: 09{{ rand(10000000, 99999999) }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-800">{{ $court }}</div>
                                <div class="text-xs text-slate-500">{{ $time }}</div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-green-600">{{ $price }}</td>
                            <td class="px-5 py-4"><span class="badge {{ $badge }}">{{ $status }}</span></td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" class="text-sm font-semibold text-green-600 hover:underline">Chi tiet</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-partner.table-card>
</x-partner.page-shell>
@endsection
