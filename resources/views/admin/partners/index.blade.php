@extends('layouts.admin')

@section('title', 'Quan ly doi tac')

@section('content')
<x-admin.page-header title="Quan ly doi tac" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Doi tac']]">
    <x-slot:actions>
        <a href="{{ route('admin.partners.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Them doi tac moi
        </a>
    </x-slot:actions>
</x-admin.page-header>

<div class="p-4">
    <x-admin.table-card title="Danh sach doi tac" :link="route('admin.partners.create')" link-text="Tao moi">
        <thead>
            <tr>
                <th>Doi tac</th>
                <th>Nguoi dai dien</th>
                <th>Co so chinh</th>
                <th>So san</th>
                <th>Doanh thu tong</th>
                <th>Vi hien tai</th>
                <th>Trang thai</th>
                <th class="text-end">Thao tac</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                ['id' => 1, 'biz' => 'Cong ty The thao Kim Hoa', 'owner' => 'Nguyen Van Kim', 'primary' => 'San bong Kim Hoa', 'venues' => 3, 'total' => '125.000.000d', 'wallet' => '5.400.000d', 'class' => 'status-active', 'text' => 'Dang hoat dong'],
                ['id' => 2, 'biz' => 'Hop tac xa Thang Loi', 'owner' => 'Tran Thang', 'primary' => 'Cum san Thang Loi', 'venues' => 1, 'total' => '45.000.000d', 'wallet' => '1.200.000d', 'class' => 'status-active', 'text' => 'Dang hoat dong'],
                ['id' => 3, 'biz' => 'Studio GenZ', 'owner' => 'Le Genz', 'primary' => 'GenZ Studio Q1', 'venues' => 1, 'total' => '12.000.000d', 'wallet' => '0d', 'class' => 'status-pending', 'text' => 'Cho duyet'],
            ] as $partner)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $partner['biz'] }}</div>
                        <small class="text-muted">Ma: PT-{{ 1200 + $partner['id'] }}</small>
                    </td>
                    <td>{{ $partner['owner'] }}</td>
                    <td><span class="text-primary fw-medium">{{ $partner['primary'] }}</span></td>
                    <td><span class="badge bg-secondary rounded-pill">{{ $partner['venues'] }}</span></td>
                    <td class="fw-bold">{{ $partner['total'] }}</td>
                    <td class="text-success fw-bold">{{ $partner['wallet'] }}</td>
                    <td><span class="status-badge {{ $partner['class'] }}">{{ $partner['text'] }}</span></td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('admin.partners.show', $partner['id']) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.partners.edit', $partner['id']) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table-card>
</div>
@endsection
