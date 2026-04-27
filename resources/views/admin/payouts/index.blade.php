@extends('layouts.admin')

@section('title', 'Chi tra doi tac')

@section('content')
<x-admin.page-header title="Chi tra doi tac" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Chi tra doi tac']]" />

<div class="p-4">
    <x-admin.table-card title="Lenh chi tra" link="#" link-text="Tao lenh moi">
        <thead>
            <tr>
                <th>Doi tac</th>
                <th>Ky doi soat</th>
                <th>So tien</th>
                <th>Tai khoan nhan</th>
                <th>Trang thai</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                ['San Kim Hoa', 'Tuan 4 - Thang 4', '12.500.000d', 'VCB ***6688', 'status-pending', 'Cho duyet'],
                ['Victory Group', 'Ngay 26/04', '8.200.000d', 'ACB ***2211', 'status-active', 'Da chuyen'],
                ['Thang Loi Club', 'Ngay 25/04', '4.100.000d', 'TCB ***8821', 'status-inactive', 'Tam giu'],
            ] as [$partner, $period, $amount, $bank, $class, $status])
                <tr>
                    <td>{{ $partner }}</td>
                    <td>{{ $period }}</td>
                    <td class="fw-bold text-success">{{ $amount }}</td>
                    <td>{{ $bank }}</td>
                    <td><span class="status-badge {{ $class }}">{{ $status }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table-card>
</div>
@endsection
