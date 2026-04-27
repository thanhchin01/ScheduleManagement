@props(['label', 'value', 'change', 'dir' => '', 'icon', 'color'])

<div {{ $attributes->merge(['class' => 'stat-card']) }}>
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="stat-icon {{ $color }}">
            <i class="fas {{ $icon }}"></i>
        </div>
        <span class="stat-change {{ $dir }}">
            @if($dir === 'up') <i class="fas fa-arrow-up me-1"></i> @endif
            {{ $change }}
        </span>
    </div>
    <div class="stat-value">{{ $value }}</div>
    <div class="stat-label">{{ $label }}</div>
</div>
