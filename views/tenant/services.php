<?php
// views/tenant/services.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_tenant.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Đăng Ký Dịch Vụ Theo Tháng</h4>
            <span class="text-muted small">Tùy chọn đăng ký thêm các dịch vụ tiện ích cộng thêm theo nhu cầu cá nhân</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark border p-2">
                <i class="bi bi-clock-history me-1"></i> Tính vào hóa đơn đầu tháng
            </span>
        </div>
    </div>

    <?php if (!$contract): ?>
        <div class="alert alert-warning border-0 shadow-sm p-4">
            <i class="bi bi-exclamation-triangle-fill fs-3 text-warning me-2"></i>
            <strong>Bạn chưa có hợp đồng thuê phòng đang kích hoạt.</strong> Vui lòng liên hệ chủ trọ để kích hoạt phòng trước khi đăng ký dịch vụ.
        </div>
    <?php else: ?>
        <!-- Thẻ Tổng Tiền Dịch Vụ Đang Kích Hoạt -->
        <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: #fff;">
            <div class="card-body p-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-8">
                        <span class="text-white-50 text-uppercase small fw-semibold">Tổng chi phí dịch vụ cố định hàng tháng của bạn</span>
                        <h2 class="fw-bold mt-1 mb-0" id="monthlyTotalDisplay"><?= formatVND($monthlyTotal) ?></h2>
                        <span class="text-white-50 small mt-1 d-block">
                            Áp dụng cho phòng: <strong><?= htmlspecialchars($contract['room_name']) ?></strong> &bull; Hợp đồng #HĐ-<?= str_pad($contract['id'], 3, '0', STR_PAD_LEFT) ?>
                        </span>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-white text-success px-3 py-2 fs-6 shadow-sm">
                            <i class="bi bi-shield-check me-1"></i> Tự động cộng vào hóa đơn
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Danh Sách Các Dịch Vụ Tiện Ích -->
        <h5 class="fw-bold mb-3"><i class="bi bi-grid-fill text-primary me-2"></i>Danh Sách Gói Dịch Vụ Tiện Ích</h5>

        <div class="row g-3">
            <?php foreach ($services as $srv): ?>
                <?php
                    $isSub = (bool)$srv['is_subscribed'];

                    // Gán icon phù hợp cho từng loại dịch vụ
                    $icon = 'bi-box-seam';
                    $color = 'text-primary';
                    $sName = mb_strtolower($srv['service_name']);
                    if (strpos($sName, 'wifi') !== false || strpos($sName, 'internet') !== false) {
                        $icon = 'bi-wifi';
                        $color = 'text-info';
                    } elseif (strpos($sName, 'giặt') !== false || strpos($sName, 'sấy') !== false) {
                        $icon = 'bi-water';
                        $color = 'text-primary';
                    } elseif (strpos($sName, 'xe') !== false) {
                        $icon = 'bi-bicycle';
                        $color = 'text-warning';
                    } elseif (strpos($sName, 'dọn') !== false || strpos($sName, 'vệ sinh') !== false || strpos($sName, 'rác') !== false) {
                        $icon = 'bi-trash3';
                        $color = 'text-success';
                    } elseif (strpos($sName, 'nước uống') !== false || strpos($sName, 'lavie') !== false) {
                        $icon = 'bi-cup-straw';
                        $color = 'text-primary';
                    }
                ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="service-sub-card <?= $isSub ? 'subscribed' : '' ?>" id="card-service-<?= $srv['id'] ?>">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle <?= $color ?>" style="width: 44px; height: 44px; font-size: 1.35rem;">
                                        <i class="bi <?= $icon ?>"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($srv['service_name']) ?></h6>
                                        <span class="text-muted small">Đơn vị: <?= htmlspecialchars($srv['unit']) ?></span>
                                    </div>
                                </div>
                                <span class="badge <?= $isSub ? 'bg-success' : 'bg-secondary' ?>" id="badge-service-<?= $srv['id'] ?>">
                                    <?= $isSub ? 'Đang dùng' : 'Chưa đăng ký' ?>
                                </span>
                            </div>

                            <div class="fs-4 fw-bold text-primary mb-3">
                                <?= formatVND($srv['unit_price']) ?>
                                <span class="fs-6 text-muted fw-normal">/ <?= htmlspecialchars($srv['unit']) ?></span>
                            </div>

                            <p class="text-muted small mb-3">
                                Dịch vụ bổ sung chất lượng cao phục vụ khách thuê trọ. Đăng ký hoặc hủy bất kỳ lúc nào mà không mất thêm phí duy trì.
                            </p>
                        </div>

                        <div>
                            <?php if ($isSub): ?>
                                <button class="btn btn-outline-danger w-100 py-2 btn-service-toggle"
                                        id="btn-service-<?= $srv['id'] ?>"
                                        onclick="toggleService(<?= $srv['id'] ?>, 'unsubscribe')">
                                    <i class="bi bi-x-circle me-1"></i> Hủy đăng ký dịch vụ
                                </button>
                            <?php else: ?>
                                <button class="btn btn-primary w-100 py-2 btn-service-toggle"
                                        id="btn-service-<?= $srv['id'] ?>"
                                        onclick="toggleService(<?= $srv['id'] ?>, 'subscribe')">
                                    <i class="bi bi-plus-circle me-1"></i> Đăng ký dịch vụ này
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
async function toggleService(serviceId, action) {
    const btn = document.getElementById(`btn-service-${serviceId}`);
    const card = document.getElementById(`card-service-${serviceId}`);
    const badge = document.getElementById(`badge-service-${serviceId}`);
    const totalDisplay = document.getElementById('monthlyTotalDisplay');

    btn.disabled = true;
    const oldBtnHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Đang xử lý...';

    const res = await callApi('contract_service', { action, service_id: serviceId });
    btn.disabled = false;

    if (!res.success) {
        btn.innerHTML = oldBtnHtml;
        return;
    }

    showToast(res.message, 'success');
    if (totalDisplay && res.data.total_formatted) {
        totalDisplay.textContent = res.data.total_formatted;
    }

    const isSubscribed = action === 'subscribe';
    card.classList.toggle('subscribed', isSubscribed);
    badge.className = isSubscribed ? 'badge bg-success' : 'badge bg-secondary';
    badge.textContent = isSubscribed ? 'Đang dùng' : 'Chưa đăng ký';
    btn.className = `btn ${isSubscribed ? 'btn-outline-danger' : 'btn-primary'} w-100 py-2 btn-service-toggle`;
    btn.innerHTML = isSubscribed
        ? '<i class="bi bi-x-circle me-1"></i> Hủy đăng ký dịch vụ'
        : '<i class="bi bi-plus-circle me-1"></i> Đăng ký dịch vụ này';
    btn.setAttribute('onclick', `toggleService(${serviceId}, '${isSubscribed ? 'unsubscribe' : 'subscribe'}')`);
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
