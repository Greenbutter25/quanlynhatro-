<?php
// views/admin/dashboard.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_admin.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Bảng Điều Khiển Tổng Quan</h4>
            <span class="text-muted small">Tháng <?= date('m/Y') ?> &bull; Hệ thống quản lý nhà trọ thông minh</span>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=rooms" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-door-open me-1"></i> Quản lý phòng
            </a>
            <a href="index.php?page=invoices" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Lập hóa đơn
            </a>
        </div>
    </div>

    <!-- 4 Thẻ KPI thống kê phòng -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Tổng số phòng</div>
                        <div class="stat-value text-primary"><?= $roomCounts['total'] ?></div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-houses"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Đang cho thuê</div>
                        <div class="stat-value text-danger"><?= $roomCounts['occupied'] ?></div>
                    </div>
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-person-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Phòng còn trống</div>
                        <div class="stat-value text-success"><?= $roomCounts['available'] ?></div>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Tổng khách thuê</div>
                        <div class="stat-value text-info"><?= $totalTenants ?></div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thẻ tài chính doanh thu tháng -->
    <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #fff;">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-md-4 border-end border-white border-opacity-25">
                    <span class="text-white-50 text-uppercase small fw-semibold">Tổng tiền hóa đơn tháng <?= date('m/Y') ?></span>
                    <h3 class="fw-bold mt-1 mb-0"><?= formatVND($finance['total_billed']) ?></h3>
                </div>
                <div class="col-md-4 border-end border-white border-opacity-25">
                    <span class="text-white-50 text-uppercase small fw-semibold">Đã thu về</span>
                    <h3 class="fw-bold text-light mt-1 mb-0"><i class="bi bi-check2-circle me-1"></i><?= formatVND($finance['total_collected']) ?></h3>
                </div>
                <div class="col-md-4">
                    <span class="text-white-50 text-uppercase small fw-semibold">Còn nợ / Chưa thanh toán</span>
                    <h3 class="fw-bold text-warning mt-1 mb-0"><i class="bi bi-clock-history me-1"></i><?= formatVND($finance['total_pending']) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- 2 Bảng xem nhanh -->
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-door-open me-2 text-primary"></i>Tình trạng phòng</h6>
                    <a href="index.php?page=rooms" class="btn btn-sm btn-link text-decoration-none">Xem tất cả</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Phòng</th>
                                <th>Giá thuê</th>
                                <th>Người đang ở</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentRooms)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Chưa có phòng nào</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentRooms as $r): ?>
                                    <?php $badge = getRoomBadge($r['status']); ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($r['room_name']) ?></strong></td>
                                        <td><?= formatVND($r['price']) ?></td>
                                        <td><?= !empty($r['tenant_name']) ? htmlspecialchars($r['tenant_name']) : '<span class="text-muted">-</span>' ?></td>
                                        <td><span class="badge <?= $badge['class'] ?>"><?= $badge['text'] ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Hóa đơn tháng <?= date('m/Y') ?></h6>
                    <a href="index.php?page=invoices" class="btn btn-sm btn-link text-decoration-none">Xem tất cả</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Phòng</th>
                                <th>Khách thuê</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentInvoices)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Chưa có hóa đơn nào tháng này</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentInvoices as $inv): ?>
                                    <?php $ibadge = getInvoiceBadge($inv['payment_status']); ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($inv['room_name']) ?></strong></td>
                                        <td><?= htmlspecialchars($inv['tenant_name']) ?></td>
                                        <td class="fw-semibold text-primary"><?= formatVND($inv['total_amount']) ?></td>
                                        <td><span class="badge <?= $ibadge['class'] ?>"><?= $ibadge['text'] ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
