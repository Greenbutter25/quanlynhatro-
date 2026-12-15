<?php
// views/tenant/dashboard.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_tenant.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Cổng Thông Tin Người Thuê</h4>
            <span class="text-muted small">Xin chào, <strong><?= htmlspecialchars(currentUserName()) ?></strong>! Chúc bạn một ngày tốt lành.</span>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=tenant_services" class="btn btn-outline-success btn-sm">
                <i class="bi bi-box-seam me-1"></i> Đăng ký dịch vụ
            </a>
            <a href="index.php?page=tenant_invoices" class="btn btn-primary btn-sm">
                <i class="bi bi-receipt me-1"></i> Xem hóa đơn
            </a>
        </div>
    </div>

    <?php if (!$contract): ?>
        <div class="alert alert-info border-0 shadow-sm p-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill fs-2 me-3 text-info"></i>
                <div>
                    <h5 class="fw-bold mb-1">Hiện bạn chưa có hợp đồng thuê phòng nào đang hoạt động!</h5>
                    <p class="mb-0 text-muted">Vui lòng liên hệ với chủ trọ để được kích hoạt hợp đồng và gán phòng.</p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php
            $roomImg = !empty($contract['room_image']) ? $contract['room_image'] : 'assets/images/rooms/placeholder.jpg';
        ?>
        <!-- Thông tin phòng thuê kèm ảnh sinh động -->
        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-8">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="position-relative" style="height: 220px; overflow: hidden; background: #E2E8F0;">
                        <img src="<?= htmlspecialchars($roomImg) ?>"
                             alt="<?= htmlspecialchars($contract['room_name']) ?>"
                             class="w-100 h-100"
                             style="object-fit: cover;"
                             onerror="this.onerror=null;this.src='assets/images/rooms/placeholder.jpg'">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-success px-3 py-2 shadow-sm">
                                <i class="bi bi-check-circle-fill me-1"></i> Đang thuê
                            </span>
                        </div>
                        <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); color: #fff;">
                            <h4 class="fw-bold mb-0 text-white"><?= htmlspecialchars($contract['room_name']) ?></h4>
                            <span class="text-white-50 small">Tầng <?= $contract['floor'] ?? 1 ?> &bull; Diện tích <?= $contract['area'] ?? 20 ?> m²</span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <span class="text-muted small">Giá thuê hàng tháng:</span>
                                <div class="fw-bold text-primary fs-5"><?= formatVND($contract['rent_price']) ?> / tháng</div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted small">Tiền cọc giữ phòng:</span>
                                <div class="fw-semibold"><?= formatVND($contract['deposit']) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted small">Ngày bắt đầu thuê:</span>
                                <div><i class="bi bi-calendar-event me-1 text-muted"></i><?= formatDate($contract['start_date']) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted small">Mã số hợp đồng:</span>
                                <div><code>#HĐ-<?= str_pad($contract['id'], 3, '0', STR_PAD_LEFT) ?></code></div>
                            </div>
                        </div>

                        <?php if (!empty($contract['room_description'])): ?>
                            <div class="mt-4 p-3 bg-light rounded">
                                <div class="fw-semibold small text-muted mb-1"><i class="bi bi-stars text-warning me-1"></i>Tiện nghi bàn giao:</div>
                                <div><?= htmlspecialchars($contract['room_description']) ?></div>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Cần thêm wifi tốc độ cao, giặt là hoặc gửi thêm xe máy?</span>
                            <a href="index.php?page=tenant_services" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i> Đăng ký thêm dịch vụ
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thẻ liên hệ chủ trọ -->
            <div class="col-12 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-telephone-outbound me-2 text-primary"></i>Liên Hệ Ban Quản Lý</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center py-3">
                            <div class="avatar bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                                <i class="bi bi-person-badge fs-2"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Chủ Nhà Trọ</h6>
                            <p class="text-muted small mb-2">Hỗ trợ 24/7 khi có sự cố điện nước</p>
                            <div class="p-2 mb-3 bg-light rounded text-start small">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i><strong>Cơ sở:</strong> Số 10 Trần Phú, Mộ Lao, Hà Đông (Sát Học viện PTIT)
                            </div>
                            <a href="tel:0901234567" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                <i class="bi bi-telephone me-1"></i> Gọi Hotline: 0901 234 567
                            </a>
                            <a href="https://zalo.me" target="_blank" class="btn btn-outline-success btn-sm w-100 mb-2">
                                <i class="bi bi-chat-dots me-1"></i> Nhắn tin Zalo
                            </a>
                            <a href="https://maps.google.com/?q=H%E1%BB%8Dc+vi%E1%BB%87n+C%C3%B4ng+ngh%E1%BB%87+B%C6%B0u+ch%C3%ADnh+Vi%E1%BB%85n+th%C3%B4ng,+S%E1%BB%91+10+Tr%E1%BA%A7n+Ph%C3%BA,+M%E1%BB%99+Lao,+H%C3%A0+%C4%90%C3%B4ng,+H%C3%A0+N%E1%BB%99i" target="_blank" class="btn btn-sm btn-link text-decoration-none text-muted w-100">
                                <i class="bi bi-map me-1"></i> Chỉ đường Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="card border-0 shadow-sm mb-4" id="myContract">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Thông tin hợp đồng</h5>
                <div class="row g-3 small">
                    <div class="col-sm-6"><span class="text-muted">Phòng / mã hợp đồng:</span><br><strong><?= htmlspecialchars($contract['room_name'], ENT_QUOTES, 'UTF-8') ?> / #HĐ-<?= (int)$contract['id'] ?></strong></div>
                    <div class="col-sm-6"><span class="text-muted">Thời gian:</span><br><?= formatDate($contract['start_date']) ?> đến <?= !empty($contract['end_date']) ? formatDate($contract['end_date']) : 'Theo thỏa thuận' ?></div>
                    <div class="col-sm-6"><span class="text-muted">Giá thuê:</span><br><?= formatVND($contract['rent_price']) ?> / tháng</div>
                    <div class="col-sm-6"><span class="text-muted">Tiền cọc:</span><br><?= formatVND($contract['deposit']) ?></div>
                    <?php if (!empty($contract['note'])): ?><div class="col-12"><span class="text-muted">Ghi chú:</span> <?= htmlspecialchars($contract['note'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                </div>
                <a class="btn btn-outline-secondary btn-sm mt-3" href="index.php?page=tenant_contract">Xem và in toàn văn hợp đồng</a>
            </div>
        </section>

        <!-- Hóa đơn gần đây -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Hóa Đơn Tháng Gần Nhất</h6>
                <a href="index.php?page=tenant_invoices" class="btn btn-sm btn-link text-decoration-none">Xem toàn bộ</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tháng</th>
                            <th>Tiền phòng</th>
                            <th>Tiền điện</th>
                            <th>Tiền nước</th>
                            <th>Dịch vụ</th>
                            <th>Tổng cộng</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($invoices)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Chưa có hóa đơn nào</td></tr>
                        <?php else: ?>
                            <?php foreach (array_slice($invoices, 0, 3) as $inv): ?>
                                <?php $ibadge = getInvoiceBadge($inv['payment_status']); ?>
                                <tr>
                                    <td><strong>Tháng <?= $inv['billing_month'] ?></strong></td>
                                    <td><?= formatVND($inv['room_price']) ?></td>
                                    <td><?= formatVND($inv['electric_usage'] * $inv['electric_price']) ?></td>
                                    <td><?= formatVND($inv['water_usage'] * $inv['water_price']) ?></td>
                                    <td><?= formatVND($inv['service_total']) ?></td>
                                    <td class="fw-bold text-primary"><?= formatVND($inv['total_amount']) ?></td>
                                    <td><span class="badge <?= $ibadge['class'] ?>"><?= $ibadge['text'] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <section class="card border-0 shadow-sm mt-4" id="accountSecurity">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Đổi mật khẩu</h5>
            <form id="changePasswordForm" class="row g-3">
                <div class="col-md-4"><label class="form-label" for="oldPassword">Mật khẩu hiện tại</label><input class="form-control" type="password" id="oldPassword" name="old_password" required autocomplete="current-password"></div>
                <div class="col-md-4"><label class="form-label" for="newPassword">Mật khẩu mới</label><input class="form-control" type="password" id="newPassword" name="new_password" minlength="6" required autocomplete="new-password"></div>
                <div class="col-md-4"><label class="form-label" for="confirmPassword">Nhập lại mật khẩu</label><input class="form-control" type="password" id="confirmPassword" name="confirm_password" minlength="6" required autocomplete="new-password"></div>
                <div class="col-12"><button class="btn btn-primary" type="submit">Cập nhật mật khẩu</button></div>
            </form>
        </div>
    </section>
</main>

<?php $extraJs = ['assets/js/auth.php']; require_once __DIR__ . '/../../includes/footer.php'; ?>
