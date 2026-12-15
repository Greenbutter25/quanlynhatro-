<?php
// views/admin/invoices.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_admin.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Quản Lý Hóa Đơn Hàng Tháng</h4>
            <span class="text-muted small">Lập hóa đơn tiền phòng, tiền điện nước dịch vụ và theo dõi thanh toán</span>
        </div>
        <button class="btn btn-primary" onclick="openCreateInvoiceModal()" data-bs-toggle="modal" data-bs-target="#invoiceModal">
            <i class="bi bi-receipt me-1"></i> Lập hóa đơn mới
        </button>
    </div>

    <!-- Bộ lọc & Tìm kiếm hóa đơn (Form GET thuần PHP đơn giản) -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-3">
            <form method="GET" action="index.php" class="row g-2 align-items-center">
                <input type="hidden" name="page" value="invoices">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Tìm phòng hoặc tên khách thuê...">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <input type="month" name="month" class="form-control" value="<?= htmlspecialchars($month ?? '') ?>" onchange="this.form.submit()">
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Mọi trạng thái --</option>
                        <option value="unpaid" <?= ($paymentStatus ?? '') === 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
                        <option value="paid" <?= ($paymentStatus ?? '') === 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1"><i class="bi bi-funnel me-1"></i> Lọc</button>
                    <?php if (!empty($search) || !empty($month) || !empty($paymentStatus)): ?>
                        <a href="index.php?page=invoices" class="btn btn-outline-secondary" title="Xóa bộ lọc"><i class="bi bi-arrow-counterclockwise"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách hóa đơn -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã HĐ</th>
                        <th>Phòng</th>
                        <th>Khách thuê</th>
                        <th>Tháng</th>
                        <th>Điện (kWh)</th>
                        <th>Nước (m³)</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($invoices)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Chưa có hóa đơn nào</td></tr>
                    <?php else: ?>
                        <?php foreach ($invoices as $inv): ?>
                            <?php $badge = getInvoiceBadge($inv['payment_status']); ?>
                            <tr>
                                <td><code>#HD-<?= str_pad($inv['id'], 3, '0', STR_PAD_LEFT) ?></code></td>
                                <td><strong><?= htmlspecialchars($inv['room_name']) ?></strong></td>
                                <td><?= htmlspecialchars($inv['tenant_name']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $inv['billing_month'] ?></span></td>
                                <td><?= $inv['electric_usage'] ?> <span class="text-muted small">(<?= $inv['old_electric'] ?> &rarr; <?= $inv['new_electric'] ?>)</span></td>
                                <td><?= $inv['water_usage'] ?> <span class="text-muted small">(<?= $inv['old_water'] ?> &rarr; <?= $inv['new_water'] ?>)</span></td>
                                <td class="fw-bold text-primary"><?= formatVND($inv['total_amount']) ?></td>
                                <td>
                                    <button class="btn btn-sm badge <?= $badge['class'] ?> border-0"
                                            onclick="togglePaymentStatus(<?= $inv['id'] ?>, '<?= $inv['payment_status'] ?>')"
                                            title="Bấm để đổi trạng thái">
                                        <?= $badge['text'] ?>
                                    </button>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-info me-1" onclick="viewInvoiceDetail(<?= $inv['id'] ?>)" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteInvoice(<?= $inv['id'] ?>)" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Lập Hóa Đơn -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Lập hóa đơn thu tiền tháng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="invoiceForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="contractSelect" class="form-label small fw-semibold">Phòng & Khách thuê <span class="text-danger">*</span></label>
                            <select class="form-select" id="contractSelect" name="contract_id" onchange="onSelectContract(this)" required>
                                <option value="">-- Chọn phòng đang thuê --</option>
                                <?php foreach ($activeContracts as $ac): ?>
                                    <option value="<?= $ac['id'] ?>" data-price="<?= $ac['rent_price'] ?>">
                                        <?= htmlspecialchars($ac['room_name']) ?> - <?= htmlspecialchars($ac['tenant_name']) ?> (<?= formatVND($ac['rent_price']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label for="invoiceMonth" class="form-label small fw-semibold">Tháng tính tiền <span class="text-danger">*</span></label>
                            <input type="month" class="form-control" id="invoiceMonth" name="billing_month" value="<?= date('Y-m') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="invoiceRoomPrice" class="form-label small fw-semibold">Tiền phòng (VNĐ)</label>
                            <input type="number" class="form-control" id="invoiceRoomPrice" name="room_price" oninput="calculateInvoiceTotal()" value="0" required>
                        </div>

                        <div class="col-md-6">
                            <label for="invoiceServiceTotal" class="form-label small fw-semibold">
                                Dịch vụ khách đăng ký (VNĐ)
                                <span class="badge bg-primary-subtle text-primary ms-1" id="serviceBadgeCount">Tự động tính</span>
                            </label>
                            <input type="number" class="form-control" id="invoiceServiceTotal" name="service_total" value="0" readonly>
                            <div class="form-text">Tiền dịch vụ được chốt theo đăng ký khi lập hóa đơn; không chỉnh thủ công.</div>
                            <div id="contractServicesBreakdown" class="mt-2 small text-muted">
                                <span class="fst-italic">Chọn phòng ở trên để tải các dịch vụ khách đã đăng ký</span>
                            </div>
                        </div>

                        <!-- Khối Chỉ số Điện -->
                        <div class="col-12">
                            <div class="p-3 bg-light rounded">
                                <div class="fw-semibold small text-primary mb-2"><i class="bi bi-lightning-charge me-1"></i>Chỉ số điện (Đơn giá: <?= formatVND($tariffs['electric']) ?> / kWh)</div>
                                <input type="hidden" id="invoiceElectricPrice" name="electric_price" value="<?= $tariffs['electric'] ?>">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label for="invoiceOldElectric" class="form-label small">Số điện cũ</label>
                                        <input type="number" class="form-control" id="invoiceOldElectric" name="old_electric" oninput="calculateInvoiceTotal()" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label for="invoiceNewElectric" class="form-label small">Số điện mới</label>
                                        <input type="number" class="form-control" id="invoiceNewElectric" name="new_electric" oninput="calculateInvoiceTotal()" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Khối Chỉ số Nước -->
                        <div class="col-12">
                            <div class="p-3 bg-light rounded">
                                <div class="fw-semibold small text-info mb-2"><i class="bi bi-droplet me-1"></i>Chỉ số nước (Đơn giá: <?= formatVND($tariffs['water']) ?> / m³)</div>
                                <input type="hidden" id="invoiceWaterPrice" name="water_price" value="<?= $tariffs['water'] ?>">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label for="invoiceOldWater" class="form-label small">Số nước cũ</label>
                                        <input type="number" class="form-control" id="invoiceOldWater" name="old_water" oninput="calculateInvoiceTotal()" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label for="invoiceNewWater" class="form-label small">Số nước mới</label>
                                        <input type="number" class="form-control" id="invoiceNewWater" name="new_water" oninput="calculateInvoiceTotal()" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="invoiceNote" class="form-label small fw-semibold">Ghi chú</label>
                            <input type="text" class="form-control" id="invoiceNote" name="note" placeholder="Vd: Thu thêm tiền gửi xe tháng trước...">
                        </div>

                        <!-- Tổng cộng tiền dự kiến -->
                        <div class="col-12">
                            <div class="card bg-primary-subtle border-0">
                                <div class="card-body d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-semibold text-primary">TỔNG TIỀN HÓA ĐƠN:</span>
                                    <span class="fs-4 fw-bold text-primary" id="displayTotalAmount">0 đ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary">Xác nhận lập hóa đơn</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Chi Tiết Hóa Đơn -->
<div class="modal fade" id="invoiceDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="detailTitle">Chi Tiết Hóa Đơn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailBody">
                <!-- Nội dung render qua JS viewInvoiceDetail() -->
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
