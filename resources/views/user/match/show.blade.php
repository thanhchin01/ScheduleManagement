@extends('layouts.user')

@section('title', 'Chi tiet bai dang tim dong doi')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 card p-6">
            <span class="badge badge-green">Cau long</span>
            <h1 class="text-3xl font-extrabold text-slate-800 mt-4">Tim 2 nguoi danh giao luu toi nay tai San Thang Loi</h1>
            <p class="text-slate-500 mt-3">Bai dang demo de review trang chi tiet match, bao gom thong tin tran, nguoi dang va nut tham gia.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 text-sm">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-slate-500">Thoi gian</div>
                    <div class="font-semibold text-slate-800 mt-1">20:00 - 22:00, 27/04/2026</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-slate-500">Dia diem</div>
                    <div class="font-semibold text-slate-800 mt-1">Quan 3, TP.HCM</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-slate-500">So luong can them</div>
                    <div class="font-semibold text-slate-800 mt-1">2 nguoi</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-slate-500">Chi phi du kien</div>
                    <div class="font-semibold text-green-600 mt-1">50.000d / nguoi</div>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="font-bold text-slate-800 mb-3">Mo ta them</h3>
                <p class="text-sm text-slate-600 leading-7">
                    Uu tien ban danh trinh do trung binh kha, co the den dung gio va san sang giao luu vui ve.
                    Nhom da dat san va chia deu chi phi, chi can mang vot va giay the thao.
                </p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold">MT</div>
                    <div>
                        <div class="font-semibold text-slate-800">Minh Tuan</div>
                        <div class="text-sm text-slate-500">Da tao 14 tran trong thang nay</div>
                    </div>
                </div>
                <button type="button" class="btn-primary w-full justify-center mt-6">Gui yeu cau tham gia</button>
                <button type="button" class="btn-secondary w-full justify-center mt-3">Nhan tin truoc</button>
            </div>

            <div class="card p-6">
                <h3 class="font-bold text-slate-800 mb-3">Thanh vien hien tai</h3>
                <div class="space-y-3 text-sm text-slate-600">
                    <div class="flex items-center justify-between"><span>Minh Tuan</span><span class="badge badge-blue">Chu phong</span></div>
                    <div class="flex items-center justify-between"><span>Hai Dang</span><span class="badge badge-green">Da xac nhan</span></div>
                    <div class="flex items-center justify-between"><span>Con trong</span><span class="badge badge-amber">2 cho</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
