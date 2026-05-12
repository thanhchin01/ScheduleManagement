@php
    $navItems = [
        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Tổng quan', 'icon' => 'fa-house-chimney'],
        ['route' => 'admin.partners.index', 'active' => 'admin.partners.*', 'label' => 'Đối tác (Chủ sân)', 'icon' => 'fa-handshake'],
        ['route' => 'admin.venues.index', 'active' => 'admin.venues.*', 'label' => 'Cơ sở & Sân', 'icon' => 'fa-location-dot'],
        ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'label' => 'Loại hình thể thao', 'icon' => 'fa-shapes'],
        ['route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'label' => 'Lịch đặt (Bookings)', 'icon' => 'fa-calendar-check'],
        ['route' => 'admin.withdrawals.index', 'active' => 'admin.withdrawals.*', 'label' => 'Tài chính & Hoa hồng', 'icon' => 'fa-money-bill-transfer'],
        ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => 'Khách hàng', 'icon' => 'fa-users'],
        ['route' => 'admin.chat.index', 'active' => 'admin.chat.*', 'label' => 'Hỗ trợ khách hàng', 'icon' => 'fa-headset'],
    ];
@endphp

<div class="admin-sidebar-backdrop" data-sidebar-close></div>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar__header">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="admin-brand__mark">SM</span>
            <span class="admin-brand__text">
                <strong>Schedule Mgmt</strong>
                <small>Admin Control</small>
            </span>
        </a>

        <button type="button" class="admin-sidebar__close d-lg-none" data-sidebar-close aria-label="Đóng menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="admin-sidebar__section">
        <p class="admin-sidebar__label">Điều hướng</p>

        <nav class="admin-sidebar__nav">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                    class="admin-sidebar__link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}">
                    <i class="fa-solid {{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="admin-sidebar__footer">
        <div class="admin-user-card">
            <div class="admin-user-card__avatar">
                {{ strtoupper(mb_substr(optional(auth('admin')->user())->name ?? 'A', 0, 1)) }}
            </div>
            <div class="admin-user-card__meta">
                <strong>{{ optional(auth('admin')->user())->name ?? 'Admin' }}</strong>
                <span>Quản trị hệ thống</span>
            </div>

            <a href="#"
                onclick="return confirm('Bạn có chắc muốn đăng xuất?') && (event.preventDefault(), document.getElementById('logout-form').submit());"
                class="admin-user-card__logout"
                aria-label="Đăng xuất">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>

        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
            @csrf
        </form>

    </div>
</aside>
