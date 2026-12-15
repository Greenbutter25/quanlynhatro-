<?php
// includes/sidebar_admin.php
$currentPage = $_GET['page'] ?? 'rooms';
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-houses-fill text-primary fs-4"></i>
        <span>NHÀ TRỌ 4.0</span>
    </div>

    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="index.php?page=rooms" class="sidebar-link <?= $currentPage === 'rooms' ? 'active' : '' ?>">
                <i class="bi bi-door-open"></i>
                <span>Quản lý phòng</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="index.php?page=tenants" class="sidebar-link <?= $currentPage === 'tenants' ? 'active' : '' ?>">
                <i class="bi bi-people"></i>
                <span>Khách thuê</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="index.php?page=contracts" class="sidebar-link <?= $currentPage === 'contracts' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-text"></i>
                <span>Hợp đồng</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="index.php?page=invoices" class="sidebar-link <?= $currentPage === 'invoices' ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i>
                <span>Hóa đơn tháng</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="index.php?page=services" class="sidebar-link <?= $currentPage === 'services' ? 'active' : '' ?>">
                <i class="bi bi-gear"></i>
                <span>Bảng giá dịch vụ</span>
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
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="fw-semibold text-white small"><?= htmlspecialchars(currentUserName()) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;">Chủ trọ (Admin)</div>
                </div>
            </div>
            <a href="index.php?page=logout" class="text-danger p-2" title="Đăng xuất">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </a>
        </div>
    </div>
</aside>
