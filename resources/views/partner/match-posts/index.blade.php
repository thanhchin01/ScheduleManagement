@extends('layouts.user')

@section('title', 'Quan ly Bai dang tim nguoi')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header
        title="Bai dang ghep doi"
        description="Quan ly cac bai dang tim doi thu, ghep tran tai san cua ban."
    />

    <div class="card p-0 overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-white">
            <h3 class="font-bold text-slate-800 text-sm">Danh sach bai dang</h3>
            <div class="flex gap-2">
                <select class="form-input py-1.5 text-xs w-auto">
                    <option>Tat ca trang thai</option>
                    <option>Dang mo</option>
                    <option>Da day</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                    <tr>
                        <th class="p-4 border-b">Thong tin bai dang</th>
                        <th class="p-4 border-b">San thi dau</th>
                        <th class="p-4 border-b">Thoi gian</th>
                        <th class="p-4 border-b">Nguoi choi</th>
                        <th class="p-4 border-b">Trang thai</th>
                        <th class="p-4 border-b text-right">Thao tac</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach([
                        ['Tim keo bong da san 5', 'San Bong Thang Loi - San 1', '19:00 - 28/04', '4/10', 'OPEN'],
                        ['Ghep doi cau long trung binh', 'San Cau Long ABC - San 2', '17:30 - 29/04', '2/4', 'OPEN'],
                        ['Can thieu 2 nguoi choi Pickleball', 'Pickleball District 1 - San 1', '08:00 - 30/04', '4/4', 'FULL'],
                    ] as [$title, $venue, $time, $players, $status])
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-sm text-slate-800">{{ $title }}</div>
                                <div class="text-[10px] text-slate-400">ID: MP-{{ rand(1000, 9999) }}</div>
                            </td>
                            <td class="p-4 text-sm text-slate-600">{{ $venue }}</td>
                            <td class="p-4 text-sm text-slate-600 font-medium">{{ $time }}</td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                        @php $pct = $status === 'FULL' ? 100 : rand(30, 80); @endphp
                                        <div class="bg-green-500 h-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $players }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="badge {{ $status === 'OPEN' ? 'badge-green' : 'badge-slate' }} text-[10px]">
                                    {{ $status === 'OPEN' ? 'Dang mo' : 'Da day' }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <button class="text-slate-400 hover:text-green-600 transition-colors">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-partner.page-shell>
@endsection
