@extends('layouts.user')

@section('title', 'Danh gia tu khach hang')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header title="Danh gia tu khach hang" description="Tong hop review moi de doi tac co the phan hoi nhanh va cai thien chat luong.">
        <x-slot:actions>
            <span class="badge badge-green">Ty le phan hoi 92%</span>
        </x-slot:actions>
    </x-partner.page-header>

    <div class="space-y-4">
        @foreach([
            ['Tran Minh', 5, 'San rat sach va giu gio tot, se quay lai cuoi tuan sau.', '2 gio truoc'],
            ['Le Ha', 4, 'Can them chi dan bai xe ro hon vao buoi toi.', 'Hom qua'],
            ['Gia Bao', 5, 'Nhan vien check-in nhanh, co nuoc uong day du.', '2 ngay truoc'],
        ] as [$name, $rating, $comment, $time])
            <div class="card p-5">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div class="flex gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold">
                            {{ strtoupper(substr($name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-semibold text-slate-800">{{ $name }}</div>
                            <div class="flex gap-1 text-amber-400 text-xs mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $rating ? '' : 'text-slate-200' }}"></i>
                                @endfor
                            </div>
                            <p class="text-sm text-slate-600 mt-3">{{ $comment }}</p>
                        </div>
                    </div>
                    <div class="text-sm text-slate-500">{{ $time }}</div>
                </div>
                <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                    Goi y phan hoi: Cam on khach hang, xac nhan da ghi nhan va se cai thien neu co van de.
                </div>
            </div>
        @endforeach
    </div>
</x-partner.page-shell>
@endsection
