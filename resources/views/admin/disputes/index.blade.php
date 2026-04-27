@extends('layouts.admin')

@section('title', 'Tranh chap')

@section('content')
<x-admin.page-header title="Xu ly tranh chap" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Tranh chap']]" />

<div class="p-4">
    <x-admin.table-card title="Danh sach vu viec" link="#" link-text="Xuat danh sach">
        <thead>
            <tr>
                <th>Ma vu viec</th>
                <th>Khach hang</th>
                <th>Doi tac</th>
                <th>Noi dung</th>
                <th>Trang thai</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                ['DSP-101', 'Nguyen Van A', 'San Kim Hoa', 'Khieu nai ve gio san bi doi', 'status-pending', 'Cho xu ly'],
                ['DSP-102', 'Tran Thi B', 'Victory Arena', 'Hoan tien booking', 'status-active', 'Da lien he'],
                ['DSP-103', 'Le Minh C', 'Thang Loi Club', 'Chat luong san khong dung mo ta', 'status-rejected', 'Can escalte'],
            ] as [$code, $customer, $partner, $issue, $class, $status])
                <tr>
                    <td><strong>{{ $code }}</strong></td>
                    <td>{{ $customer }}</td>
                    <td>{{ $partner }}</td>
                    <td>{{ $issue }}</td>
                    <td><span class="status-badge {{ $class }}">{{ $status }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table-card>
</div>
@endsection
