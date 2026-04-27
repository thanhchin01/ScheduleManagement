@extends('layouts.user')

@section('title', 'Vi va thanh toan')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header title="Vi va thanh toan" description="Theo doi doanh thu du kien, yeu cau rut tien va lich su doi soat.">
        <x-slot:actions>
            <button type="button" class="btn-primary"><i class="fa-solid fa-money-bill-transfer"></i> Tao yeu cau rut tien</button>
        </x-slot:actions>
    </x-partner.page-header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <x-partner.metric-card label="So du kha dung" value="2.500.000d" sub="Co the rut ngay" color="green" icon="fa-wallet" />
        <x-partner.metric-card label="Doanh thu cho doi soat" value="8.400.000d" sub="Se ve vi sau 24h" color="blue" icon="fa-clock-rotate-left" />
        <x-partner.metric-card label="Phi nen tang" value="620.000d" sub="Tam tinh thang nay" color="red" icon="fa-percent" />
    </div>

    <x-partner.table-card title="Lich su thanh toan">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Ngay</th>
                        <th class="px-5 py-4">Noi dung</th>
                        <th class="px-5 py-4">So tien</th>
                        <th class="px-5 py-4">Trang thai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['27/04/2026', 'Rut tien ve VCB ***6688', '1.500.000d', 'Thanh cong', 'badge-green'],
                        ['26/04/2026', 'Doi soat booking ngay 25/04', '3.200.000d', 'Da cong vi', 'badge-blue'],
                        ['25/04/2026', 'Phi nen tang tuan 4', '-180.000d', 'Da tru', 'badge-red'],
                    ] as [$date, $content, $amount, $status, $badge])
                        <tr>
                            <td class="px-5 py-4">{{ $date }}</td>
                            <td class="px-5 py-4 font-medium text-slate-800">{{ $content }}</td>
                            <td class="px-5 py-4 font-semibold {{ str_starts_with($amount, '-') ? 'text-red-600' : 'text-green-600' }}">{{ $amount }}</td>
                            <td class="px-5 py-4"><span class="badge {{ $badge }}">{{ $status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-partner.table-card>
</x-partner.page-shell>
@endsection
