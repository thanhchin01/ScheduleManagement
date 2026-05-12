@php
    $description = $description ?? null;
@endphp

<div class="mb-6 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-950">{{ $title }}</h1>
        @if($description)
            <p class="mt-1 max-w-2xl text-sm text-stone-600">{{ $description }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
