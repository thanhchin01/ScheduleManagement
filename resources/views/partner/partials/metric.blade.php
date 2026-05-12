@php
    $tone = $tone ?? 'emerald';
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'blue' => 'bg-blue-50 text-blue-700',
        'rose' => 'bg-rose-50 text-rose-700',
        'stone' => 'bg-stone-100 text-stone-700',
    ];
@endphp

<div class="portal-card p-4">
    <div class="mb-4 flex items-center justify-between">
        <span class="text-xs font-bold uppercase text-stone-500">{{ $label }}</span>
        <span class="flex h-9 w-9 items-center justify-center rounded-md {{ $tones[$tone] ?? $tones['emerald'] }}">
            <i class="fa-solid {{ $icon }}"></i>
        </span>
    </div>
    <div class="text-2xl font-extrabold text-stone-950">{{ $value }}</div>
    @if(!empty($hint))
        <div class="mt-1 text-xs font-semibold text-emerald-700">{{ $hint }}</div>
    @endif
</div>
