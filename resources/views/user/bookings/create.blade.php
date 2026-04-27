@extends('layouts.user')

@section('title', 'Tao booking moi')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="mb-8">
        <h1 class="section-title">Tao booking moi</h1>
        <p class="section-sub">Man hinh xem truoc luong dat san, chua can du lieu that.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 card p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="form-label">San duoc chon</label>
                    <input type="text" class="form-input" value="San bong Kim Hoa - San 5A">
                </div>
                <div>
                    <label class="form-label">Ngay choi</label>
                    <input type="date" class="form-input" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="form-label">Khung gio</label>
                    <select class="form-input">
                        <option>18:00 - 19:00</option>
                        <option selected>19:00 - 20:00</option>
                        <option>20:00 - 21:00</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Nguoi lien he</label>
                    <input type="text" class="form-input" value="Nguyen Van Demo">
                </div>
                <div>
                    <label class="form-label">So dien thoai</label>
                    <input type="text" class="form-input" value="0909123456">
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">Ghi chu</label>
                    <textarea class="form-input h-28">Can giu san gan bai xe va them 6 chai nuoc suoi.</textarea>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <h3 class="font-bold text-slate-800 mb-4">Tam tinh don hang</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Tien san</span><span class="font-medium">350.000d</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Nuoc suoi</span><span class="font-medium">72.000d</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Dat coc</span><span class="font-medium text-green-600">211.000d</span></div>
                <div class="border-t border-slate-100 pt-3 flex justify-between font-bold text-base"><span>Tong cong</span><span>422.000d</span></div>
            </div>
            <button type="button" class="btn-primary w-full justify-center mt-6">Xac nhan giao dien</button>
        </div>
    </div>
</div>
@endsection
