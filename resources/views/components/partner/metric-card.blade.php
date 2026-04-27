@props([
    'label',
    'value',
    'sub' => null,
    'color' => 'green',
    'icon' => 'fa-chart-line',
])

@php
    $colorClasses = [
        'green' => 'bg-green-50 text-green-600',
        'blue' => 'bg-blue-50 text-blue-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'red' => 'bg-red-50 text-red-600',
        'slate' => 'bg-slate-100 text-slate-600',
    ];

    $subClasses = [
        'green' => 'text-green-600',
        'blue' => 'text-blue-600',
        'amber' => 'text-amber-600',
        'red' => 'text-red-600',
        'slate' => 'text-slate-500',
    ];

    $iconClass = $colorClasses[$color] ?? $colorClasses['green'];
    $subClass = $subClasses[$color] ?? $subClasses['green'];
@endphp

<div {{ $attributes->merge(['class' => 'card p-5']) }}>
    <div class="flex items-center gap-3 mb-4">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $iconClass }}">
            <i class="fa-solid {{ $icon }}"></i>
        </div>
        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $label }}</span>
    </div>
    <div class="text-2xl font-black text-slate-800">{{ $value }}</div>
    @if($sub)
        <div class="text-xs {{ $subClass }} font-medium mt-1">{{ $sub }}</div>
    @endif
</div>
