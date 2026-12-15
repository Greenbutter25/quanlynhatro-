<?php
// views/admin/tenants.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_admin.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Quản Lý Khách Thuê</h4>
            <span class="text-muted small">Hồ sơ khách thuê và tài khoản truy cập hệ thống</span>
        </div>
        <button class="btn btn-primary" onclick="openCreateTenantModal()" data-bs-toggle="modal" data-bs-target="#tenantModal">
            <i class="bi bi-person-plus me-1"></i> Thêm khách thuê
        </button>
    </div>

    <!-- Thanh tìm kiếm -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchTenant" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Tìm theo tên, SĐT hoặc số CCCD...">
                    </div>
                </div>
                <div class="col-12 col-md-6 text-md-end text-muted small">
                    Tìm kiếm tức thì bằng AJAX không cần tải lại trang
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng danh sách khách thuê -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Họ và tên</th>
                        <th>Điện thoại</th>
                        <th>CCCD/CMND</th>
                        <th>Phòng đang thuê</th>
                        <th>Tài khoản</th>
                        <th>Quê quán</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody id="tenantTableBody">
                    <tr><td colspan="7" class="text-center text-muted py-4">Đang tải danh sách khách thuê...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Thêm / Chỉnh sửa khách thuê -->
<div class="modal fade" id="tenantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tenantModalTitle">Thêm khách thuê mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tenantForm">
                <input type="hidden" id="tenantId" name="id" value="">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="tenantFullName" class="form-label small fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tenantFullName" name="full_name" required>
                        </div>
                        <div class="col-md-5">
                            <label for="tenantPhone" class="form-label small fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tenantPhone" name="phone" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tenantCccd" class="form-label small fw-semibold">Số CCCD / CMND <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tenantCccd" name="cccd" required>
                        </div>
                        <div class="col-md-6">
                            <label for="tenantEmail" class="form-label small fw-semibold">Email</label>
                            <input type="email" class="form-control" id="tenantEmail" name="email">
                        </div>
                        <div class="col-md-6">
                            <label for="tenantGender" class="form-label small fw-semibold">Giới tính</label>
                            <select class="form-select" id="tenantGender" name="gender">
                                <option value="male">Nam</option>
                                <option value="female">Nữ</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="tenantDob" class="form-label small fw-semibold">Ngày sinh</label>
                            <input type="date" class="form-control" id="tenantDob" name="date_of_birth">
                        </div>
                        <div class="col-12">
                            <label for="tenantAddress" class="form-label small fw-semibold">Quê quán / Thường trú</label>
                            <input type="text" class="form-control" id="tenantAddress" name="address" placeholder="Tỉnh / Thành phố">
                        </div>

                        <div class="col-12 small text-muted">Tài khoản chỉ được cấp sau khi chủ trọ xác nhận đã ký hợp đồng thuê phòng.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary">Lưu khách thuê</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
