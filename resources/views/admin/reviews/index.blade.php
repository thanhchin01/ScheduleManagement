@extends('layouts.admin')

@section('title', 'Kiem duyet review')

@section('content')
<x-admin.page-header title="Kiem duyet review" :items="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Review']]" />

<div class="p-4">
    <x-admin.table-card title="Review gan day" link="#" link-text="Loc noi dung">
        <thead>
            <tr>
                <th>Khach hang</th>
                <th>San</th>
                <th>So sao</th>
                <th>Noi dung</th>
                <th>Trang thai</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                ['Anh Khoa', 'San Kim Hoa', '5/5', 'San sach va phuc vu nhanh', 'status-active', 'Da duyet'],
                ['Linh Chi', 'Victory Arena', '2/5', 'Can xem lai anh minh hoa', 'status-pending', 'Cho xac minh'],
                ['Bao Tran', 'Thang Loi Club', '4/5', 'Trai nghiem tot, gia hop ly', 'status-active', 'Da duyet'],
            ] as [$user, $venue, $rating, $comment, $class, $status])
                <tr>
                    <td>{{ $user }}</td>
                    <td>{{ $venue }}</td>
                    <td><strong>{{ $rating }}</strong></td>
                    <td>{{ $comment }}</td>
                    <td><span class="status-badge {{ $class }}">{{ $status }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table-card>
</div>
@endsection
