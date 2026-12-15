<?php
// views/tenant/invoices.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_tenant.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Lịch Sử Hóa Đơn Hàng Tháng</h4>
            <span class="text-muted small">Chi tiết các khoản tiền phòng, điện nước và tình trạng thanh toán</span>
        </div>
        <div>
            <span class="badge bg-primary-subtle text-primary p-2">
                <i class="bi bi-clock me-1"></i> Chu kỳ thanh toán: Ngày 01 - 05 hàng tháng
            </span>
        </div>
    </div>

    <!-- Danh sách hóa đơn -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã số</th>
                        <th>Kỳ hóa đơn</th>
                        <th>Tiền phòng</th>
                        <th>Tiền điện</th>
                        <th>Tiền nước</th>
                        <th>Dịch vụ khác</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($invoices)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Chưa có hóa đơn nào</td></tr>
                    <?php else: ?>
                        <?php foreach ($invoices as $inv): ?>
                            <?php $badge = getInvoiceBadge($inv['payment_status']); ?>
                            <tr>
                                <td><code>#HD-<?= str_pad($inv['id'], 3, '0', STR_PAD_LEFT) ?></code></td>
                                <td><strong>Tháng <?= $inv['billing_month'] ?></strong></td>
                                <td><?= formatVND($inv['room_price']) ?></td>
                                <td>
                                    <div><?= formatVND($inv['electric_usage'] * $inv['electric_price']) ?></div>
                                    <div class="text-muted small"><?= $inv['electric_usage'] ?> kWh (<?= $inv['old_electric'] ?> &rarr; <?= $inv['new_electric'] ?>)</div>
                                </td>
                                <td>
                                    <div><?= formatVND($inv['water_usage'] * $inv['water_price']) ?></div>
                                    <div class="text-muted small"><?= $inv['water_usage'] ?> m³ (<?= $inv['old_water'] ?> &rarr; <?= $inv['new_water'] ?>)</div>
                                </td>
                                <td><?= formatVND($inv['service_total']) ?></td>
                                <td class="fw-bold text-primary fs-6"><?= formatVND($inv['total_amount']) ?></td>
                                <td>
                                    <span class="badge <?= $badge['class'] ?>"><?= $badge['text'] ?></span>
                                    <?php if ($inv['payment_status'] === 'paid' && !empty($inv['payment_date'])): ?>
                                        <div class="text-muted small"><?= formatDate($inv['payment_date']) ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Hướng dẫn chuyển khoản thanh toán -->
    <div class="card border-0 shadow-sm mt-4 bg-light">
        <div class="card-body p-4">
            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-qr-code-scan me-2"></i>Hướng dẫn thanh toán chuyển khoản</h6>
            <p class="text-muted small mb-3">Quý khách có thể chuyển khoản trực tiếp vào tài khoản ngân hàng của Ban quản lý với cú pháp:</p>
            <div class="p-3 bg-white rounded border">
                <div><strong>Ngân hàng:</strong> MBBank (Ngân hàng Quân Đội)</div>
                <div><strong>Số tài khoản:</strong> <code>090123456789</code></div>
                <div><strong>Chủ tài khoản:</strong> NGUYEN VAN A (Chủ trọ)</div>
                <div><strong>Nội dung CK:</strong> <code>[TenPhong] [Thang]</code> (Ví dụ: <code>P101 T11</code>)</div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
