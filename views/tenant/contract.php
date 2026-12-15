<?php
// views/tenant/contract.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_tenant.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Hợp Đồng Thuê Nhà</h4>
            <span class="text-muted small">Chi tiết các điều khoản và thông tin hợp đồng đang áp dụng</span>
        </div>
        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> In hợp đồng
        </button>
    </div>

    <?php if (!$contract): ?>
        <div class="alert alert-info border-0 shadow-sm p-4">
            <i class="bi bi-info-circle me-2"></i> Bạn hiện chưa có hợp đồng thuê nhà nào.
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center pb-4 mb-4 border-bottom">
                    <h4 class="fw-bold text-uppercase mb-1">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</h4>
                    <p class="text-muted small fw-semibold">Độc lập - Tự do - Hạnh phúc</p>
                    <h5 class="fw-bold text-primary mt-4">HỢP ĐỒNG THUÊ PHÒNG TRỌ</h5>
                    <span class="badge bg-light text-dark border">Số: HĐ-<?= str_pad($contract['id'], 3, '0', STR_PAD_LEFT) ?>/QLLT</span>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-primary"><i class="bi bi-building me-2"></i>BÊN A: BÊN CHO THUÊ PHÒNG</h6>
                    <div class="row g-2 ps-3">
                        <div class="col-md-6"><strong>Đại diện:</strong> Ban Quản Lý Khu Trọ PTIT</div>
                        <div class="col-md-6"><strong>Hotline / Zalo:</strong> 0901 234 567</div>
                        <div class="col-12"><strong>Địa chỉ cơ sở:</strong> Số 10 Trần Phú, Phường Mộ Lao, Quận Hà Đông, TP. Hà Nội (Sát Học viện Công nghệ Bưu chính Viễn thông)</div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-primary"><i class="bi bi-person-badge me-2"></i>BÊN B: BÊN THUÊ PHÒNG</h6>
                    <div class="row g-2 ps-3">
                        <div class="col-md-6"><strong>Họ và tên:</strong> <?= htmlspecialchars($contract['tenant_name']) ?></div>
                        <div class="col-md-6"><strong>Số điện thoại:</strong> <?= htmlspecialchars($contract['tenant_phone']) ?></div>
                        <div class="col-md-6"><strong>Số CCCD:</strong> <?= htmlspecialchars($contract['tenant_cccd']) ?></div>
                        <div class="col-md-6"><strong>Thường trú:</strong> <?= htmlspecialchars($contract['tenant_address'] ?? 'Chưa cập nhật') ?></div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-primary"><i class="bi bi-door-closed me-2"></i>THÔNG TIN PHÒNG THUÊ & GIÁ THUÊ</h6>
                    <div class="row g-2 ps-3">
                        <div class="col-md-6"><strong>Phòng số:</strong> <?= htmlspecialchars($contract['room_name']) ?></div>
                        <div class="col-md-6"><strong>Tầng:</strong> <?= $contract['floor'] ?? 1 ?></div>
                        <div class="col-md-6"><strong>Giá thuê hàng tháng:</strong> <span class="fw-bold text-primary"><?= formatVND($contract['rent_price']) ?> / tháng</span></div>
                        <div class="col-md-6"><strong>Tiền đặt cọc:</strong> <?= formatVND($contract['deposit']) ?></div>
                        <div class="col-md-6"><strong>Ngày bắt đầu có hiệu lực:</strong> <?= formatDate($contract['start_date']) ?></div>
                        <div class="col-md-6"><strong>Thời hạn:</strong> <?= $contract['end_date'] ? formatDate($contract['end_date']) : 'Theo thỏa thuận hai bên' ?></div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-primary"><i class="bi bi-shield-check me-2"></i>ĐIỀU KHOẢN VÀ QUY ĐỊNH NHÀ TRỌ</h6>
                    <ul class="text-muted small ps-3">
                        <li class="mb-1">Bên thuê có trách nhiệm thanh toán tiền phòng và các chi phí dịch vụ (điện, nước, rác, internet) từ ngày 01 đến ngày 05 hàng tháng.</li>
                        <li class="mb-1">Bên thuê giữ gìn vệ sinh chung, không làm ồn sau 23h đêm gây ảnh hưởng tới các phòng xung quanh.</li>
                        <li class="mb-1">Tuyệt đối chấp hành các quy định về an toàn phòng cháy chữa cháy, không tàng trữ chất cấm, chất cháy nổ.</li>
                        <li class="mb-1">Khi muốn chấm dứt hợp đồng, Bên thuê phải báo trước cho Bên cho thuê tối thiểu 30 ngày.</li>
                    </ul>
                </div>

                <?php if (!empty($contract['note'])): ?>
                    <div class="p-3 bg-light rounded small">
                        <strong>Ghi chú bổ sung:</strong> <?= htmlspecialchars($contract['note']) ?>
                    </div>
                <?php endif; ?>

                <div class="row text-center mt-5 pt-4 border-top">
                    <div class="col-6">
                        <strong>ĐẠI DIỆN BÊN CHO THUÊ</strong><br>
                        <span class="text-muted small">(Ký, ghi rõ họ tên)</span>
                        <div style="height: 60px;"></div>
                        <div class="fw-semibold">Ban Quản Lý Nhà Trọ</div>
                    </div>
                    <div class="col-6">
                        <strong>ĐẠI DIỆN BÊN THUÊ</strong><br>
                        <span class="text-muted small">(Ký, ghi rõ họ tên)</span>
                        <div style="height: 60px;"></div>
                        <div class="fw-semibold"><?= htmlspecialchars($contract['tenant_name']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
