@extends('layouts.user')

@section('title', 'Chinh sua chi nhanh')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header :title="'Chinh sua chi nhanh #' . $id" description="Man hinh edit su dung du lieu gia lap de review luong cap nhat thong tin." />

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 card p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="form-label">Ten chi nhanh</label>
                    <input type="text" class="form-input" value="San bong Kim Hoa - Co so {{ $id }}">
                </div>
                <div>
                    <label class="form-label">Trang thai</label>
                    <select class="form-input">
                        <option selected>Dang hoat dong</option>
                        <option>Het lich toi</option>
                        <option>Bao tri</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Quan ly ca truc</label>
                    <input type="text" class="form-input" value="Nguyen Quoc Bao">
                </div>
                <div>
                    <label class="form-label">Gia co ban / gio</label>
                    <input type="text" class="form-input" value="350.000">
                </div>
                <div>
                    <label class="form-label">Gia cuoi tuan</label>
                    <input type="text" class="form-input" value="420.000">
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">Ghi chu noi bo</label>
                    <textarea class="form-input h-32">Can bo sung them 1 khu tu do va 2 bo luoi moi truoc dip cao diem 30/4.</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <x-partner.metric-card label="Ty le lap day" value="82%" sub="3 ngay gan nhat" color="green" icon="fa-chart-column" />
            <x-partner.metric-card label="Danh gia khach" value="4.7/5" sub="48 review da dang" color="amber" icon="fa-star-half-stroke" />
            <div class="card p-6">
                <h3 class="font-bold text-slate-800 mb-3">Thao tac nhanh</h3>
                <div class="space-y-3">
                    <button type="button" class="btn-primary w-full justify-center">Cap nhat thong tin</button>
                    <button type="button" class="btn-secondary w-full justify-center">Tam dung mo ban</button>
                </div>
            </div>
        </div>
    </div>
</x-partner.page-shell>
@endsection
