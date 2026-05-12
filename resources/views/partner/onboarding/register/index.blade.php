@extends('layouts.portal')

@section('title', 'Dang ky doi tac')

@section('content')
<section class="border-b border-stone-200 bg-white">
    <div class="portal-container grid gap-8 py-10 lg:grid-cols-[1fr_420px] lg:items-center">
        <div>
            <p class="text-sm font-bold uppercase text-emerald-700">Kenh doi tac</p>
            <h1 class="mt-3 max-w-3xl text-3xl font-extrabold text-stone-950 md:text-5xl">Dang ky tro thanh doi tac truoc khi quan ly san.</h1>
            <p class="mt-4 max-w-2xl text-base text-stone-600">
                User can gui thong tin kinh doanh, giay phep va tai khoan nhan tien. Sau khi admin duyet thanh `ACTIVE`, user moi vao duoc khu quan ly doi tac.
            </p>
        </div>

        <div class="portal-card p-5">
            <h2 class="text-lg font-extrabold text-stone-950">Quy trinh duyet</h2>
            <div class="mt-4 space-y-3">
                @foreach([
                    ['Gui ho so', 'Thong tin chu san va phap ly co ban.'],
                    ['Admin kiem tra', 'Doi chieu dia diem, lien he va chinh sach phi.'],
                    ['Mo kenh quan ly', 'Ho so ACTIVE thi moi quan ly san, booking va tai chinh.'],
                ] as [$title, $text])
                    <div class="flex gap-3 rounded-md bg-stone-50 p-3">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full bg-emerald-700"></span>
                        <div>
                            <p class="font-bold text-stone-900">{{ $title }}</p>
                            <p class="text-sm text-stone-600">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="portal-container py-8">
    <form class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="portal-card p-5">
            <h2 class="mb-5 text-xl font-extrabold text-stone-950">Thong tin ho so doi tac</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Ten doanh nghiep / ho kinh doanh</label>
                    <input class="portal-input" value="Cong ty The thao Kim Hoa">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Ma so thue</label>
                    <input class="portal-input" value="0312345678">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Nguoi dai dien</label>
                    <input class="portal-input" value="Nguyen Van Kim">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">So dien thoai lien he</label>
                    <input class="portal-input" value="0909 123 456">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Dia chi co so dau tien</label>
                    <input class="portal-input" value="123 Nguyen Hue, Quan 1, TP.HCM">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Ngan hang</label>
                    <input class="portal-input" value="VCB">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">So tai khoan</label>
                    <input class="portal-input" value="0011006688">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-stone-500">Mo ta ngan</label>
                    <textarea class="portal-input min-h-28">Cum san co 4 san bong mini, bai xe rieng, mo cua 06:00 - 23:00.</textarea>
                </div>
            </div>
        </div>

        <aside class="portal-card h-fit p-5">
            <h2 class="font-extrabold text-stone-950">Kiem tra truoc khi gui</h2>
            <div class="mt-4 space-y-3 text-sm text-stone-700">
                <label class="flex gap-2"><input type="checkbox" class="mt-1 rounded border-stone-300 text-emerald-700" checked> Thong tin lien he dung va co the xac minh.</label>
                <label class="flex gap-2"><input type="checkbox" class="mt-1 rounded border-stone-300 text-emerald-700" checked> Dong y ty le phi nen tang theo hop dong.</label>
                <label class="flex gap-2"><input type="checkbox" class="mt-1 rounded border-stone-300 text-emerald-700"> Da co anh/giay phep kinh doanh de bo sung sau.</label>
            </div>
            <a href="{{ route('partner.pending') }}" class="portal-btn-primary mt-5 w-full">
                <i class="fa-solid fa-paper-plane"></i> Gui ho so demo
            </a>
        </aside>
    </form>
</section>
@endsection
