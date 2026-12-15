<?php
// views/admin/contracts.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_admin.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Quản Lý Hợp Đồng Thuê</h4>
            <span class="text-muted small">Tạo mới hợp đồng, quản lý tiền cọc và thủ tục trả phòng</span>
        </div>
        <button class="btn btn-primary" onclick="openCreateContractModal()" data-bs-toggle="modal" data-bs-target="#contractModal">
            <i class="bi bi-file-earmark-plus me-1"></i> Tạo hợp đồng mới
        </button>
    </div>

    <!-- Bộ lọc & Tìm kiếm hợp đồng (Form GET thuần PHP đơn giản) -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-3">
            <form method="GET" action="index.php" class="row g-2 align-items-center">
                <input type="hidden" name="page" value="contracts">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Tìm theo tên phòng, tên khách hoặc SĐT...">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Đang hiệu lực</option>
                        <option value="terminated" <?= ($status ?? '') === 'terminated' ? 'selected' : '' ?>>Đã thanh lý</option>
                        <option value="expired" <?= ($status ?? '') === 'expired' ? 'selected' : '' ?>>Hết hạn</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1"><i class="bi bi-funnel me-1"></i> Lọc</button>
                    <?php if (!empty($search) || !empty($status)): ?>
                        <a href="index.php?page=contracts" class="btn btn-outline-secondary" title="Xóa bộ lọc"><i class="bi bi-arrow-counterclockwise"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách hợp đồng -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã HĐ</th>
                        <th>Phòng</th>
                        <th>Khách thuê</th>
                        <th>Thời hạn</th>
                        <th>Tiền thuê / tháng</th>
                        <th>Tiền cọc</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($contracts)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Chưa có hợp đồng nào</td></tr>
                    <?php else: ?>
                        <?php foreach ($contracts as $c): ?>
                            <?php $badge = getContractBadge($c['status']); ?>
                            <tr>
                                <td><code>#HĐ-<?= str_pad($c['id'], 3, '0', STR_PAD_LEFT) ?></code></td>
                                <td><strong><?= htmlspecialchars($c['room_name']) ?></strong></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($c['tenant_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($c['tenant_phone']) ?></div>
                                </td>
                                <td>
                                    <div><i class="bi bi-calendar2-check text-muted me-1"></i><?= formatDate($c['start_date']) ?></div>
                                    <div class="text-muted small">đến <?= $c['end_date'] ? formatDate($c['end_date']) : 'Vô thời hạn' ?></div>
                                </td>
                                <td class="fw-semibold text-primary"><?= formatVND($c['rent_price']) ?></td>
                                <td><?= formatVND($c['deposit']) ?></td>
                                <td><span class="badge <?= $badge['class'] ?>"><?= $badge['text'] ?></span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-info me-1"
                                            onclick="viewContractServices(<?= $c['id'] ?>, '<?= htmlspecialchars($c['tenant_name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($c['room_name'], ENT_QUOTES) ?>')"
                                            title="Xem danh sách dịch vụ khách đã đăng ký">
                                        <i class="bi bi-box-seam me-1"></i> Dịch vụ
                                    </button>
                                    <?php if ($c['status'] === 'active'): ?>
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="terminateContract(<?= $c['id'] ?>, '<?= htmlspecialchars($c['tenant_name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($c['room_name'], ENT_QUOTES) ?>')"
                                                title="Trả phòng & Kết thúc hợp đồng">
                                            <i class="bi bi-box-arrow-right me-1"></i> Trả phòng
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted small">Đã thanh lý</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Tạo hợp đồng -->
<div class="modal fade" id="contractModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Lập hợp đồng thuê phòng mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="contractForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="contractTenantId" class="form-label small fw-semibold">Khách thuê <span class="text-danger">*</span></label>
                            <select class="form-select" id="contractTenantId" name="tenant_id" required>
                                <option value="">-- Chọn khách thuê --</option>
                                <?php foreach ($availableTenants as $t): ?>
                                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['full_name']) ?> (<?= $t['phone'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="contractRoomId" class="form-label small fw-semibold">Phòng đang trống <span class="text-danger">*</span></label>
                            <select class="form-select" id="contractRoomId" name="room_id" onchange="onSelectRoom(this)" required>
                                <option value="">-- Chọn phòng trống --</option>
                                <?php foreach ($availableRooms as $r): ?>
                                    <option value="<?= $r['id'] ?>" data-price="<?= $r['price'] ?>">
                                        <?= htmlspecialchars($r['room_name']) ?> (Tầng <?= $r['floor'] ?>) - <?= formatVND($r['price']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="contractStartDate" class="form-label small fw-semibold">Ngày bắt đầu thuê <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="contractStartDate" name="start_date" required>
                        </div>

                        <div class="col-md-6">
                            <label for="contractEndDate" class="form-label small fw-semibold">Ngày kết thúc dự kiến</label>
                            <input type="date" class="form-control" id="contractEndDate" name="end_date">
                        </div>

                        <div class="col-md-6">
                            <label for="contractRentPrice" class="form-label small fw-semibold">Giá thuê thỏa thuận (VNĐ/tháng) <span class="text-danger">*</span></label>
                            <input type="number" step="10000" class="form-control" id="contractRentPrice" name="rent_price" required>
                        </div>

                        <div class="col-md-6">
                            <label for="contractDeposit" class="form-label small fw-semibold">Tiền đặt cọc (VNĐ)</label>
                            <input type="number" step="10000" class="form-control" id="contractDeposit" name="deposit" value="0">
                        </div>

                        <div class="col-12">
                            <label for="contractNote" class="form-label small fw-semibold">Ghi chú điều khoản hợp đồng</label>
                            <textarea class="form-control" id="contractNote" name="note" rows="2" placeholder="Thời hạn đóng tiền hàng tháng từ ngày 1-5, điều kiện trả phòng..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Cấp tài khoản sau khi ký (không bắt buộc nếu khách đã có tài khoản)</label>
                            <div class="row g-2">
                                <div class="col-md-6"><input class="form-control" name="account_username" autocomplete="off" placeholder="Tên đăng nhập mới"></div>
                                <div class="col-md-6"><input class="form-control" name="account_password" type="password" autocomplete="new-password" minlength="6" placeholder="Mật khẩu mới (tối thiểu 6 ký tự)"></div>
                            </div>
                        </div>
                        <div class="col-12 form-check ms-2">
                            <input class="form-check-input" type="checkbox" name="signed_confirmed" id="signedConfirmed" value="1" required>
                            <label class="form-check-label fw-semibold" for="signedConfirmed">Tôi xác nhận hai bên đã đồng ý và ký hợp đồng</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary">Xác nhận tạo hợp đồng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Xem Dịch Vụ Khách Đăng Ký (Admin) -->
<div class="modal fade" id="contractServicesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="contractServicesTitle">Dịch Vụ Khách Thuê Đã Đăng Ký</h5>
                    <span class="text-muted small" id="contractServicesSubtitle">Chi tiết các dịch vụ sử dụng hàng tháng</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="contractServicesBody">
                <div class="text-center py-4 text-muted">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 small">Đang tải danh sách dịch vụ...</div>
                </div>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between align-items-center">
                <div class="fw-bold fs-6 text-primary" id="contractServicesFooterTotal">
                    Tổng tiền dịch vụ / tháng: 0 đ
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
