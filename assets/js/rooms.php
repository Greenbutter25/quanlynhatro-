<?php
header('Content-Type: application/javascript; charset=UTF-8');
?>
/**
 * assets/js/rooms.php
 * Quản lý phòng trọ: Tìm kiếm, lọc và Thêm/Sửa/Xóa bất đồng bộ qua callApi()
 */

let roomModalInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('roomModal');
    if (modalEl) roomModalInstance = new bootstrap.Modal(modalEl);

    // Gắn sự kiện submit cho Modal dùng chung của cả Thêm mới và Chỉnh sửa
    document.getElementById('roomForm')?.addEventListener('submit', handleRoomFormSubmit);

    // Tìm kiếm theo từ khóa (debounce 350ms) và lọc tức thì theo trạng thái, tầng
    document.getElementById('searchRoom')?.addEventListener('input', debounce(loadRooms, 350));
    document.getElementById('filterStatus')?.addEventListener('change', loadRooms);
    document.getElementById('filterFloor')?.addEventListener('change', loadRooms);

    // Tải danh sách phòng ngay khi mở trang
    loadRooms();
});

// Mở Modal thêm phòng mới: reset trắng form và đặt roomId rỗng để phân biệt với chỉnh sửa
function openCreateRoomModal() {
    document.getElementById('roomModalTitle').textContent = 'Thêm phòng mới';
    document.getElementById('roomId').value = '';
    document.getElementById('roomForm').reset();
    document.getElementById('roomStatus').value = 'available';
    const defaultImg = 'assets/images/rooms/placeholder.jpg';
    document.getElementById('roomImage').value = defaultImg;
    const preview = document.getElementById('roomImagePreview');
    if (preview) preview.src = defaultImg;
}

// Mở Modal chỉnh sửa: gọi action='get' lấy thông tin phòng theo ID đổ lên form và gán roomId
async function openEditRoomModal(id) {
    const res = await callApi('room', { action: 'get', id });
    if (!res.success) return;

    const r = res.data;
    const imgUrl = r.image || 'assets/images/rooms/placeholder.jpg';
    document.getElementById('roomModalTitle').textContent = 'Chỉnh sửa ' + r.room_name;
    document.getElementById('roomId').value = r.id;
    document.getElementById('roomName').value = r.room_name;
    document.getElementById('roomFloor').value = r.floor;
    document.getElementById('roomArea').value = r.area;
    document.getElementById('roomPrice').value = r.price;
    document.getElementById('roomStatus').value = r.status;
    document.getElementById('roomMaxTenants').value = r.max_tenants;
    document.getElementById('roomImage').value = r.image || '';
    document.getElementById('roomDescription').value = r.description || '';
    const preview = document.getElementById('roomImagePreview');
    if (preview) preview.src = imgUrl;
    roomModalInstance.show();
}

// Lưu thông tin từ Modal: nếu roomId có giá trị thì gửi 'update', ngược lại gửi 'create'
async function handleRoomFormSubmit(e) {
    e.preventDefault();
    const id = document.getElementById('roomId').value;
    const res = await callApi('room', e.target, { action: id ? 'update' : 'create' });
    if (res.success) {
        showToast(res.message, 'success');
        roomModalInstance.hide();
        loadRooms();
    }
}

// Xác nhận và gửi yêu cầu xóa phòng theo ID (server sẽ chặn nếu phòng đã có hợp đồng)
async function deleteRoom(id, name) {
    if (!confirm(`Bạn có chắc chắn muốn xóa "${name}" không?`)) return;
    const res = await callApi('room', { action: 'delete', id });
    if (res.success) {
        showToast(res.message, 'success');
        loadRooms();
    }
}

// Tải danh sách phòng theo điều kiện tìm kiếm/lọc hiện tại và render lại bảng
async function loadRooms() {
    const res = await callApi('room', {
        action: 'list',
        search: document.getElementById('searchRoom')?.value || '',
        status: document.getElementById('filterStatus')?.value || '',
        floor: document.getElementById('filterFloor')?.value || ''
    });
    if (res.success) renderRoomTable(res.data);
}

function renderRoomTable(rooms) {
    const tbody = document.getElementById('roomTableBody');
    if (!tbody) return;

    if (rooms.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Không tìm thấy phòng nào phù hợp</td></tr>';
        return;
    }

    const statusMap = {
        available:   { cls: 'bg-success', text: 'Trống' },
        occupied:    { cls: 'bg-danger', text: 'Đang thuê' },
        maintenance: { cls: 'bg-warning text-dark', text: 'Bảo trì' }
    };

    tbody.innerHTML = rooms.map(r => {
        const badge = statusMap[r.status] || { cls: 'bg-secondary', text: 'Không rõ' };
        const tenantInfo = r.tenant_name
            ? `<i class="bi bi-person me-1 text-primary"></i><strong>${escapeHtml(r.tenant_name)}</strong><div class="text-muted small">${escapeHtml(r.tenant_phone || '')}</div>`
            : '<span class="text-muted">-</span>';
        const imgUrl = escapeHtml(r.image || 'assets/images/rooms/placeholder.jpg');
        const safeName = escapeHtml(r.room_name);

        return `
            <tr id="room-row-${Number(r.id)}">
                <td>
                    <img src="${imgUrl}" alt="${safeName}" class="rounded" style="width: 60px; height: 44px; object-fit: cover;" onerror="this.onerror=null;this.src='assets/images/rooms/placeholder.jpg'">
                </td>
                <td>
                    <div class="fw-bold text-dark">${safeName}</div>
                    <div class="text-muted small" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        ${escapeHtml(r.description || 'Tiện nghi khép kín')}
                    </div>
                </td>
                <td>Tầng ${Number(r.floor)}</td>
                <td>${escapeHtml(r.area)} m²</td>
                <td class="fw-semibold text-primary">${formatVND(r.price)}</td>
                <td>${tenantInfo}</td>
                <td><span class="badge ${badge.cls}">${badge.text}</span></td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="openEditRoomModal(${Number(r.id)})" title="Chỉnh sửa">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" data-name="${safeName}" onclick="deleteRoom(${Number(r.id)}, this.dataset.name)" title="Xóa">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}
