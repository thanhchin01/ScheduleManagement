@extends('layouts.user')

@section('title', 'Them san / co so moi')

@section('content')
<x-partner.page-shell>
    <x-partner.page-header title="Them san / co so moi" description="Tao san moi cho co so cua ban. Chon loai mon the thao va kieu san phu hop." />

    <form action="#" method="POST" x-data="venueForm()">
        @csrf
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- Main Form --}}
            <div class="xl:col-span-2 space-y-6">

                {{-- Thong tin co ban --}}
                <div class="card p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-info-circle text-green-600"></i> Thong tin co ban
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="form-label">Ten san / phong <span class="text-red-500">*</span></label>
                            <input type="text" name="name" class="form-input" placeholder="VD: San 5 so 1, Ban bi-da A3...">
                        </div>
                        <div>
                            <label class="form-label">Loai mon <span class="text-red-500">*</span></label>
                            <select name="category" class="form-input" x-model="category" @change="onCategoryChange()">
                                <option value="">-- Chon loai --</option>
                                @foreach(\App\Models\Service::getAllCategories() as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div x-show="subTypes.length > 0" x-transition>
                            <label class="form-label">Loai san / ban <span class="text-red-500">*</span></label>
                            <select name="sub_type" class="form-input" x-model="subType">
                                <option value="">-- Chon loai phu --</option>
                                <template x-for="st in subTypes" :key="st.value">
                                    <option :value="st.value" x-text="st.label"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Gia ca --}}
                <div class="card p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-coins text-green-600"></i> Gia thue
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="form-label">Gia co ban / gio (VND) <span class="text-red-500">*</span></label>
                            <input type="number" name="base_price_per_hour" class="form-input" placeholder="150000" step="10000">
                        </div>
                        <div>
                            <label class="form-label">Gia gio vang (VND)</label>
                            <input type="number" name="peak_price" class="form-input" placeholder="250000" step="10000">
                        </div>
                    </div>
                </div>

                {{-- Mo ta --}}
                <div class="card p-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-pen text-green-600"></i> Mo ta
                    </h3>
                    <textarea name="description" class="form-input h-32" placeholder="Mo ta chi tiet ve san nay (mat san, tien ich, huong dan...)"></textarea>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Huong dan sub_type --}}
                <div class="card p-5">
                    <h3 class="font-bold text-slate-800 mb-3 text-sm">Huong dan phan loai</h3>
                    <div class="space-y-3 text-xs text-slate-500">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <div class="font-bold text-slate-700 mb-1">Bong da</div>
                            <p>Chon loai phu: San 5, San 7 hoac San 11 nguoi.</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <div class="font-bold text-slate-700 mb-1">Bi-da</div>
                            <p>Chon loai phu: Ban lo (Pool) hoac Ban phang (Carom).</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <div class="font-bold text-slate-700 mb-1">Cau long, Pickleball, Bong ban...</div>
                            <p>Khong can chon loai phu. Chi can nhap ten san la du.</p>
                        </div>
                    </div>
                </div>

                {{-- Thao tac --}}
                <div class="card p-5">
                    <h3 class="font-bold text-slate-800 mb-3 text-sm">Thao tac</h3>
                    <div class="space-y-3">
                        <button type="submit" class="btn-primary w-full justify-center">
                            <i class="fa-solid fa-plus mr-2"></i> Tao san moi
                        </button>
                        <a href="{{ route('partner.venues.index') }}" class="btn-secondary w-full justify-center">
                            Quay lai danh sach
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-partner.page-shell>

@push('scripts')
<script>
    function venueForm() {
        // Danh sach sub_type theo category (tu PHP)
        const subTypeMap = @json([
            'SOCCER'    => [['value' => '5v5', 'label' => 'San 5 nguoi'], ['value' => '7v7', 'label' => 'San 7 nguoi'], ['value' => '11v11', 'label' => 'San 11 nguoi']],
            'BILLIARDS' => [['value' => 'pocket', 'label' => 'Ban lo (Pool)'], ['value' => 'carom', 'label' => 'Ban phang (Carom)']],
        ]);

        return {
            category: '',
            subType: '',
            subTypes: [],

            onCategoryChange() {
                this.subTypes = subTypeMap[this.category] || [];
                this.subType = '';
            }
        };
    }
</script>
@endpush

@endsection
