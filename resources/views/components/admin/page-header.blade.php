@props([
    'title',
    'items' => [],
])

<div class="admin-page-header">
    <div class="d-flex align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">{{ $title }}</h1>

            @if(!empty($items))
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        @foreach($items as $item)
                            @php
                                $label = $item['label'] ?? '';
                                $url = $item['url'] ?? null;
                            @endphp

                            @if($url && ! $loop->last)
                                <li class="breadcrumb-item">
                                    <a href="{{ $url }}">{{ $label }}</a>
                                </li>
                            @else
                                <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
                                    {{ $label }}
                                </li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            @endif
        </div>

        @isset($actions)
            <div class="d-flex align-items-center gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
