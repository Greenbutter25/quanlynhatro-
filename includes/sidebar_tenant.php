<?php
// includes/sidebar_tenant.php
$currentPage = $_GET['page'] ?? 'my_room';
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-houses-fill text-primary fs-4"></i>
        <span>CỔNG KHÁCH THUÊ</span>
    </div>

    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="index.php?page=my_room" class="sidebar-link <?= $currentPage === 'my_room' ? 'active' : '' ?>">
                <i class="bi bi-door-open"></i>
                <span>Phòng của tôi</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="index.php?page=tenant_services" class="sidebar-link <?= $currentPage === 'tenant_services' ? 'active' : '' ?>">
                <i class="bi bi-box-seam"></i>
                <span>Đăng ký dịch vụ</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="index.php?page=tenant_invoices" class="sidebar-link <?= $currentPage === 'tenant_invoices' ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i>
                <span>Hóa đơn tháng</span>
            </a>
        </li>
        <li class="sidebar-item mt-3 pt-3 border-top border-secondary border-opacity-25">
            <a href="index.php?page=home" target="_blank" class="sidebar-link text-muted">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Xem Trang Chủ Web</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-user">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="fw-semibold text-white small"><?= htmlspecialchars(currentUserName()) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;">Khách thuê</div>
                </div>
            </div>
            <a href="index.php?page=logout" class="text-danger p-2" title="Đăng xuất">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </a>
        </div>
    </div>
</aside>
