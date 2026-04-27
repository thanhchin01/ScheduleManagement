@extends('layouts.admin')

@section('title', 'Quan ly san')

@section('content')
<x-admin.page-header title="Quan ly san the thao" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'San the thao']]">
    <x-slot:actions>
        <a href="{{ route('admin.venues.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Them san moi
        </a>
    </x-slot:actions>
</x-admin.page-header>

<div class="p-4">
    <x-admin.table-card title="Danh sach san" :link="route('admin.venues.create')" link-text="Tao moi">
        <thead>
            <tr>
                <th>San</th>
                <th>Chu san</th>
                <th>Loai</th>
                <th>Dia chi</th>
                <th>Gia TB</th>
                <th>Trang thai</th>
                <th class="text-end">Thao tac</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                ['id' => 1, 'name' => 'San bong Kim Hoa', 'partner' => 'Cty Kim Hoa', 'cat' => 'SOCCER', 'loc' => 'Quan 1', 'price' => '200k/h', 'status' => 'Hoat dong'],
                ['id' => 2, 'name' => 'Cau long Thang Loi', 'partner' => 'Tran Thang', 'cat' => 'BADMINTON', 'loc' => 'Quan 3', 'price' => '80k/h', 'status' => 'Hoat dong'],
                ['id' => 3, 'name' => 'Victory Arena', 'partner' => 'Victory Group', 'cat' => 'PICKLEBALL', 'loc' => 'Thu Duc', 'price' => '150k/h', 'status' => 'Bao tri'],
            ] as $venue)
                <tr>
                    <td><strong>{{ $venue['name'] }}</strong></td>
                    <td>{{ $venue['partner'] }}</td>
                    <td><span class="badge bg-info bg-opacity-10 text-info">{{ $venue['cat'] }}</span></td>
                    <td>{{ $venue['loc'] }}</td>
                    <td>{{ $venue['price'] }}</td>
                    <td><span class="status-badge {{ $venue['status'] === 'Hoat dong' ? 'status-active' : 'status-pending' }}">{{ $venue['status'] }}</span></td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('admin.venues.show', $venue['id']) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.venues.edit', $venue['id']) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table-card>
</div>
@endsection
