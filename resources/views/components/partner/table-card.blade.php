@props([
    'title',
    'actionHref' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'card p-0']) }}>
    <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-3">
        <h3 class="font-bold text-slate-800">{{ $title }}</h3>

        @if($actionHref && $actionLabel)
            <a href="{{ $actionHref }}" class="text-xs text-green-600 font-bold hover:underline">{{ $actionLabel }}</a>
        @endif
    </div>

    {{ $slot }}
</div>
