<?php
// views/admin/rooms.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar_admin.php';
?>

<main class="main-content flex-grow-1">
    <div class="top-navbar">
        <div>
            <h4 class="fw-bold mb-1">Quản Lý Phòng Trọ</h4>
            <span class="text-muted small">Danh sách, hình ảnh và tình trạng phòng trọ hiện tại</span>
        </div>
        <button class="btn btn-primary" onclick="openCreateRoomModal()" data-bs-toggle="modal" data-bs-target="#roomModal">
            <i class="bi bi-plus-lg me-1"></i> Thêm phòng mới
        </button>
    </div>

    <!-- Bộ lọc & Tìm kiếm -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchRoom" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Tìm tên phòng (vd: 101, 1001)...">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select id="filterStatus" class="form-select">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="available">Phòng trống</option>
                        <option value="occupied">Đang cho thuê</option>
                        <option value="maintenance">Đang bảo trì</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <select id="filterFloor" class="form-select">
                        <option value="">-- Tất cả các tầng (1-10) --</option>
                        <?php for ($fl = 1; $fl <= 10; $fl++): ?>
                            <option value="<?= $fl ?>">Tầng <?= $fl ?> (4 phòng)</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-12 col-md-2 text-md-end text-muted small">
                    <span class="badge bg-primary-subtle text-primary">40 phòng / 10 tầng</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng danh sách phòng kèm ảnh sinh động -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">Ảnh phòng</th>
                        <th>Tên phòng</th>
                        <th>Tầng</th>
                        <th>Diện tích</th>
                        <th>Giá thuê / tháng</th>
                        <th>Khách đang ở</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody id="roomTableBody">
                    <tr><td colspan="8" class="text-center text-muted py-4">Đang tải danh sách phòng...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Thêm / Chỉnh sửa phòng -->
<div class="modal fade" id="roomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="roomModalTitle">Thêm phòng mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="roomForm">
                <input type="hidden" id="roomId" name="id" value="">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="roomName" class="form-label small fw-semibold">Tên phòng <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="roomName" name="room_name" placeholder="Vd: Phòng 101" required>
                        </div>
                        <div class="col-md-5">
                            <label for="roomFloor" class="form-label small fw-semibold">Tầng</label>
                            <input type="number" class="form-control" id="roomFloor" name="floor" value="1" min="1">
                        </div>
                        <div class="col-md-6">
                            <label for="roomArea" class="form-label small fw-semibold">Diện tích (m²)</label>
                            <input type="number" step="0.1" class="form-control" id="roomArea" name="area" value="20" required>
                        </div>
                        <div class="col-md-6">
                            <label for="roomMaxTenants" class="form-label small fw-semibold">Số người tối đa</label>
                            <input type="number" class="form-control" id="roomMaxTenants" name="max_tenants" value="2" min="1">
                        </div>
                        <div class="col-md-6">
                            <label for="roomPrice" class="form-label small fw-semibold">Giá thuê (VNĐ/tháng) <span class="text-danger">*</span></label>
                            <input type="number" step="10000" class="form-control" id="roomPrice" name="price" placeholder="Vd: 3000000" required>
                        </div>
                        <div class="col-md-6">
                            <label for="roomStatus" class="form-label small fw-semibold">Trạng thái</label>
                            <select class="form-select" id="roomStatus" name="status">
                                <option value="available">Trống</option>
                                <option value="occupied">Đang thuê</option>
                                <option value="maintenance">Bảo trì</option>
                            </select>
                        </div>

                        <!-- Cấu hình ảnh phòng kèm xem trước trực quan -->
                        <div class="col-12">
                            <label for="roomImage" class="form-label small fw-semibold">Đường dẫn hình ảnh phòng (URL)</label>
                            <input type="text" class="form-control" id="roomImage" name="image" placeholder="assets/images/rooms/placeholder.jpg hoặc URL ảnh của bạn" oninput="updateRoomImgPreview(this.value)">
                            <div class="d-flex flex-wrap gap-2 mt-2 align-items-center">
                                <span class="text-muted small">Mẫu ảnh nhanh:</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0" onclick="setPresetImg('assets/images/rooms/placeholder.jpg')">Ảnh Studio</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0" onclick="setPresetImg('assets/images/rooms/photo-1560448204-e02f11c3d0e2.jpg')">Ảnh Gác Lửng</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0" onclick="setPresetImg('assets/images/rooms/photo-1502672260266-1c1ef2d93688.jpg')">Ảnh Ban Công</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0" onclick="setPresetImg('assets/images/rooms/photo-1505691938895-1758d7feb511.jpg')">Ảnh Tối Giản</button>
                            </div>
                            <!-- Khung xem trước ảnh tức thì -->
                            <div class="mt-2 p-2 bg-light rounded border text-center">
                                <img id="roomImagePreview"
                                     src="assets/images/rooms/placeholder.jpg"
                                     alt="Xem trước ảnh"
                                     class="rounded shadow-sm"
                                     style="width: 100%; max-height: 180px; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='assets/images/rooms/placeholder.jpg'">
                                <div class="text-muted small mt-1"><i class="bi bi-image me-1"></i>Hình ảnh thực tế sẽ hiển thị trên Landing Page và ứng dụng</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="roomDescription" class="form-label small fw-semibold">Mô tả / Tiện nghi bàn giao</label>
                            <textarea class="form-control" id="roomDescription" name="description" rows="2" placeholder="Gác lửng, điều hòa, tủ lạnh, ban công..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary">Lưu thông tin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setPresetImg(url) {
    document.getElementById('roomImage').value = url;
    updateRoomImgPreview(url);
}

function updateRoomImgPreview(url) {
    const preview = document.getElementById('roomImagePreview');
    if (preview) {
        preview.src = url || 'assets/images/rooms/placeholder.jpg';
    }
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
