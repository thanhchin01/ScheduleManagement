{{-- ===== TOPBAR ===== --}}
<div class="admin-topbar d-flex align-items-center gap-3 sticky-top">
    <button class="btn btn-sm text-secondary d-lg-none" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    <div class="search-box-wrapper d-none d-md-block">
        <input type="text" class="search-box" placeholder="Tìm kiếm nhanh...">
    </div>
    <div class="ms-auto d-flex align-items-center gap-3">
        {{-- Notifications --}}
        <div class="dropdown">
            <button class="btn btn-sm position-relative text-secondary" data-bs-toggle="dropdown">
                <i class="fas fa-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem">4</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-0 overflow-hidden" style="width: 300px;">
                <div class="bg-light p-2 px-3 fw-bold text-xs border-bottom">Thông báo mới</div>
                <div class="max-h-300 overflow-auto">
                    <a href="#" class="dropdown-item p-3 border-bottom">
                        <div class="text-xs fw-bold mb-1 text-primary">Đối tác mới đăng ký</div>
                        <div class="text-xs text-muted">Sân bóng Thắng Lợi vừa gửi hồ sơ duyệt...</div>
                        <div class="text-[10px] text-muted mt-1">2 phút trước</div>
                    </a>
                </div>
                <a href="#" class="dropdown-item text-center p-2 text-xs text-primary fw-bold bg-light">Xem tất cả</a>
            </div>
        </div>
        <div class="d-flex flex-column text-end d-none d-sm-flex">
            <span class="text-xs fw-bold text-dark">{{ now()->format('H:i') }}</span>
            <span class="text-[10px] text-muted">{{ now()->format('d/m/Y') }}</span>
        </div>
    </div>
</div>
