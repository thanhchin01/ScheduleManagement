@extends('layouts.user')

@section('title', 'Dang ky Doi tac')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">

    <div class="text-center mb-10">
        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-store text-green-600 text-2xl"></i>
        </div>
        <h1 class="text-3xl font-extrabold text-slate-800">Dang ky Doi tac</h1>
        <p class="text-slate-500 mt-2">Dang ky de bat dau cho thue san va quan ly dat cho tren SportBook.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-6">
            <div class="flex items-center gap-2 text-red-700 font-bold text-sm mb-2">
                <i class="fa-solid fa-circle-exclamation"></i> Co loi xay ra
            </div>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('partner.register.submit') }}" method="POST" class="space-y-8">
        @csrf

        {{-- Thong tin doanh nghiep --}}
        <div class="card p-6">
            <h2 class="text-lg font-bold text-slate-800 mb-1 flex items-center gap-2">
                <i class="fa-solid fa-building text-green-600"></i>
                Thong tin doanh nghiep
            </h2>
            <p class="text-xs text-slate-400 mb-5">Thong tin co ban ve doanh nghiep hoac ho kinh doanh cua ban.</p>

            <div class="space-y-4">
                <div>
                    <label class="form-label">Ten doanh nghiep / Ho kinh doanh <span class="text-red-500">*</span></label>
                    <input type="text" name="business_name" value="{{ old('business_name') }}"
                           class="form-input" placeholder="VD: Cong ty TNHH The Thao ABC">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Ma so thue</label>
                        <input type="text" name="tax_code" value="{{ old('tax_code') }}"
                               class="form-input" placeholder="VD: 0123456789">
                    </div>
                    <div>
                        <label class="form-label">Link giay phep kinh doanh (URL)</label>
                        <input type="text" name="business_license_url" value="{{ old('business_license_url') }}"
                               class="form-input" placeholder="https://drive.google.com/...">
                    </div>
                </div>
            </div>
        </div>

        {{-- Thong tin co so chinh --}}
        <div class="card p-6">
            <h2 class="text-lg font-bold text-slate-800 mb-1 flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-green-600"></i>
                Co so chinh
            </h2>
            <p class="text-xs text-slate-400 mb-5">Day la co so dau tien va chinh cua ban. Ban co the them co so phu sau khi duoc duyet.</p>

            <div class="space-y-4">
                <div>
                    <label class="form-label">Ten co so / Ten san <span class="text-red-500">*</span></label>
                    <input type="text" name="location_name" value="{{ old('location_name') }}"
                           class="form-input" placeholder="VD: San bong da Thang Loi">
                </div>

                <div>
                    <label class="form-label">Dia chi <span class="text-red-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}"
                           class="form-input" placeholder="VD: 123 Nguyen Hue">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Phuong / Xa</label>
                        <input type="text" name="ward" value="{{ old('ward') }}"
                               class="form-input" placeholder="VD: Phuong Ben Nghe">
                    </div>
                    <div>
                        <label class="form-label">Quan / Huyen</label>
                        <input type="text" name="district" value="{{ old('district') }}"
                               class="form-input" placeholder="VD: Quan 1">
                    </div>
                    <div>
                        <label class="form-label">Thanh pho / Tinh <span class="text-red-500">*</span></label>
                        <select name="city" class="form-input">
                            <option value="">-- Chon thanh pho --</option>
                            @foreach(['TP. Ho Chi Minh', 'Ha Noi', 'Da Nang', 'Can Tho', 'Binh Duong', 'Dong Nai', 'Hai Phong', 'Hue'] as $c)
                                <option value="{{ $c }}" {{ old('city') === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="form-label">So dien thoai co so</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', auth()->user()->phone) }}"
                           class="form-input" placeholder="VD: 0909 123 456">
                </div>
            </div>
        </div>

        {{-- Luu y --}}
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm text-amber-800">
            <i class="fa-solid fa-circle-info mr-2"></i>
            <strong>Luu y:</strong> Sau khi gui ho so, doi ngu Admin se xem xet va duyet trong vong 1-2 ngay lam viec.
            Khi duoc duyet, ban co the bat dau tao san va nhan dat cho tu khach hang.
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
            <i class="fa-solid fa-paper-plane mr-2"></i> Gui ho so dang ky
        </button>
    </form>
</div>
@endsection
