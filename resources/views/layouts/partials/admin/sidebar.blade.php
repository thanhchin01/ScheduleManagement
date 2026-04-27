{{-- ===== SIDEBAR ===== --}}
<div class="admin-sidebar d-flex flex-column flex-shrink-0" id="adminSidebar">
    {{-- Brand --}}
    <div class="sidebar-brand d-flex align-items-center justify-content-between">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
            <div class="brand-name">SportBook</div>
            <span class="brand-badge">Admin</span>
        </a>
        <button class="btn btn-sm d-lg-none text-white opacity-50" id="sidebarClose">
            <i class="fas fa-times"></i>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-grow-1 py-2 overflow-auto">
        <div class="nav-section-title">Tổng quan</div>
        <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-gauge-high"></i> Dashboard
        </a>

        <div class="nav-section-title mt-2">Quản lý người dùng</div>
        <a href="{{ route('admin.users.index') }}" class="admin-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Khách hàng
        </a>
        <a href="{{ route('admin.partners.index') }}" class="admin-nav-item {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
            <i class="fas fa-store"></i> Đối tác
            @php $pendingPartners = 5; @endphp
            @if($pendingPartners > 0)
                <span class="badge-count">{{ $pendingPartners }}</span>
            @endif
        </a>

        <div class="nav-section-title mt-2">Nội dung</div>
        <a href="{{ route('admin.venues.index') }}" class="admin-nav-item {{ request()->routeIs('admin.venues.*') ? 'active' : '' }}">
            <i class="fas fa-building"></i> Quản lý sân
        </a>
        <a href="{{ route('admin.match-posts.index') }}" class="admin-nav-item {{ request()->routeIs('admin.match-posts.*') ? 'active' : '' }}">
            <i class="fas fa-people-group"></i> Bài đăng tìm người
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="admin-nav-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <i class="fas fa-star"></i> Kiểm duyệt review
        </a>
        <a href="{{ route('admin.disputes.index') }}" class="admin-nav-item {{ request()->routeIs('admin.disputes.*') ? 'active' : '' }}">
            <i class="fas fa-triangle-exclamation"></i> Tranh chấp
            <span class="badge-count">2</span>
        </a>

        <div class="nav-section-title mt-2">Tài chính</div>
        <a href="{{ route('admin.payouts.index') }}" class="admin-nav-item {{ request()->routeIs('admin.payouts.*') ? 'active' : '' }}">
            <i class="fas fa-money-bill-transfer"></i> Chi trả đối tác
        </a>
        <a href="{{ route('admin.promotions.index') }}" class="admin-nav-item {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
            <i class="fas fa-tag"></i> Khuyến mãi sàn
        </a>

        <div class="nav-section-title mt-2">Hệ thống</div>
        <a href="{{ route('admin.reports.index') }}" class="admin-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Báo cáo & Thống kê
        </a>
        <a href="#" class="admin-nav-item">
            <i class="fas fa-gear"></i> Cấu hình hệ thống
        </a>
    </nav>

    {{-- Admin user info --}}
    <div class="p-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar avatar-sm bg-primary">
                {{ strtoupper(substr(auth('admin')->user()?->full_name ?? 'A', 0, 1)) }}
            </div>
            <div class="flex-grow-1" style="overflow:hidden">
                <div class="text-white fw-semibold text-truncate" style="font-size:0.8rem">
                    {{ auth('admin')->user()?->full_name ?? 'Admin' }}
                </div>
                <div class="text-truncate" style="font-size:0.7rem; color:rgba(255,255,255,0.4)">
                    {{ auth('admin')->user()?->role ?? 'ADMIN' }}
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-sm text-white opacity-50 hover:opacity-100 p-1" title="Đăng xuất">
                    <i class="fas fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</div>
