<?php
// views/admin/services.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_admin.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Cài Đặt Đơn Giá Dịch Vụ</h4>
            <span class="text-muted small">Cấu hình đơn giá điện, nước, internet, rác và gửi xe áp dụng cho toàn bộ nhà trọ</span>
        </div>
        <button class="btn btn-primary" onclick="openCreateServiceModal()" data-bs-toggle="modal" data-bs-target="#serviceModal">
            <i class="bi bi-plus-lg me-1"></i> Thêm dịch vụ mới
        </button>
    </div>

    <!-- Danh sách dịch vụ dạng thẻ (render tại 1 nơi duy nhất qua loadServices) -->
    <div class="row g-3" id="serviceCardList">
        <div class="col-12 text-center text-muted py-4">Đang tải danh sách dịch vụ...</div>
    </div>
</main>

<!-- Modal Thêm / Chỉnh sửa dịch vụ -->
<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="serviceModalTitle">Thêm dịch vụ mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="serviceForm">
                <input type="hidden" id="serviceId" name="id" value="">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="serviceName" class="form-label small fw-semibold">Tên dịch vụ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="serviceName" name="service_name" placeholder="Vd: Điện, Nước, Wifi..." required>
                        </div>
                        <div class="col-md-6">
                            <label for="serviceUnit" class="form-label small fw-semibold">Đơn vị tính <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="serviceUnit" name="unit" placeholder="kWh, m³, tháng, người..." required>
                        </div>
                        <div class="col-md-6">
                            <label for="servicePrice" class="form-label small fw-semibold">Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" step="500" class="form-control" id="servicePrice" name="unit_price" placeholder="Vd: 3500" required>
                        </div>
                        <div class="col-md-6">
                            <label for="serviceMetered" class="form-label small fw-semibold">Cách tính</label>
                            <select class="form-select" id="serviceMetered" name="is_metered">
                                <option value="0">Cố định hàng tháng</option>
                                <option value="1">Theo đồng hồ (công tơ)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="serviceActive" class="form-label small fw-semibold">Trạng thái</label>
                            <select class="form-select" id="serviceActive" name="is_active">
                                <option value="1">Đang áp dụng</option>
                                <option value="0">Tạm ngưng</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary">Lưu dịch vụ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
