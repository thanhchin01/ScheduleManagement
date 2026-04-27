@props(['title', 'link' => '#', 'linkText' => 'Xem tất cả'])

<div {{ $attributes->merge(['class' => 'admin-table h-100']) }}>
    <div class="p-3 d-flex align-items-center justify-content-between border-bottom">
        <h6 class="fw-bold mb-0">{{ $title }}</h6>
        <a href="{{ $link }}" class="btn btn-sm btn-outline-primary text-xs">
            {{ $linkText }}
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            {{ $slot }}
        </table>
    </div>
</div>
