@extends('layouts.portal')

@section('title', 'Tai chinh')

@section('content')
@component('partner.partials.shell')
    @include('partner.partials.page-header', [
        'title' => 'Tai chinh va doi soat',
        'description' => 'Quan ly so du vi doi tac, doanh thu cho doi soat, phi nen tang va lenh rut tien.'
    ])

    <div class="mb-6 grid gap-4 md:grid-cols-3">
        @include('partner.partials.metric', ['label' => 'So du kha dung', 'value' => '12.580.000d', 'icon' => 'fa-wallet', 'tone' => 'emerald'])
        @include('partner.partials.metric', ['label' => 'Cho doi soat', 'value' => '8.420.000d', 'icon' => 'fa-clock-rotate-left', 'tone' => 'blue'])
        @include('partner.partials.metric', ['label' => 'Phi nen tang', 'value' => '842.000d', 'icon' => 'fa-percent', 'tone' => 'rose'])
    </div>

    <section class="portal-card p-4">
        <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h2 class="font-extrabold text-stone-950">Lich su giao dich</h2>
            <button class="portal-btn-primary"><i class="fa-solid fa-money-bill-transfer"></i> Rut tien</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Ngay</th>
                        <th class="px-4 py-3">Noi dung</th>
                        <th class="px-4 py-3">So tien</th>
                        <th class="px-4 py-3">Trang thai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach([
                        ['29/04/2026', 'Doi soat booking ngay 28/04', '+4.200.000d', 'Da cong vi'],
                        ['28/04/2026', 'Rut tien ve VCB ***6688', '-5.000.000d', 'Dang xu ly'],
                        ['27/04/2026', 'Phi nen tang tuan 4', '-842.000d', 'Da tru'],
                    ] as [$date, $content, $amount, $status])
                        <tr>
                            <td class="px-4 py-3">{{ $date }}</td>
                            <td class="px-4 py-3 font-semibold text-stone-900">{{ $content }}</td>
                            <td class="px-4 py-3 font-bold {{ str_starts_with($amount, '+') ? 'text-emerald-800' : 'text-rose-700' }}">{{ $amount }}</td>
                            <td class="px-4 py-3"><span class="portal-badge bg-stone-100 text-stone-700">{{ $status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endcomponent
@endsection
