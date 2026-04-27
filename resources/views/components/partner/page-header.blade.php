@props([
    'title',
    'description' => null,
    'actionHref' => null,
    'actionLabel' => null,
    'actionIcon' => 'fa-plus',
])

<div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between mb-8">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">{{ $title }}</h1>
        @if($description)
            <p class="text-sm text-slate-500 mt-1">{{ $description }}</p>
        @endif
    </div>

    @if($actionHref && $actionLabel)
        <a href="{{ $actionHref }}" class="btn-primary">
            <i class="fa-solid {{ $actionIcon }}"></i> {{ $actionLabel }}
        </a>
    @elseif(isset($actions))
        <div class="flex flex-wrap gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
