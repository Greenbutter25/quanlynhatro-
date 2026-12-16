<?php
header('Content-Type: application/javascript; charset=UTF-8');
?>
/**
 * assets/js/tenants.php
 * QUẢN LÝ KHÁCH THUÊ - ÁP DỤNG CÙNG KHUÔN MẪU 4 FLOW (SỬA, XÓA, THÊM, TÌM KIẾM)
 * - Thêm mới chỉ tạo hồ sơ cá nhân (CCCD, SĐT, quê quán); tài khoản đăng nhập chỉ cấp khi ký Hợp đồng.
 * - Tìm kiếm tức thì theo Họ tên, SĐT hoặc số CCCD qua debounce(350ms).
 */

let tenantModalInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('tenantModal');
    if (modalEl) tenantModalInstance = new bootstrap.Modal(modalEl);

    document.getElementById('tenantForm')?.addEventListener('submit', handleTenantSubmit);
    document.getElementById('searchTenant')?.addEventListener('input', debounce(loadTenants, 350));

    loadTenants();
});

function openCreateTenantModal() {
    document.getElementById('tenantModalTitle').textContent = 'Thêm khách thuê mới';
    document.getElementById('tenantId').value = '';
    document.getElementById('tenantForm').reset();
}

async function openEditTenantModal(id) {
    const res = await callApi('tenant', { action: 'get', id });
    if (!res.success) return;

    const t = res.data;
    document.getElementById('tenantModalTitle').textContent = 'Chỉnh sửa khách thuê';
    document.getElementById('tenantId').value = t.id;
    document.getElementById('tenantFullName').value = t.full_name;
    document.getElementById('tenantPhone').value = t.phone;
    document.getElementById('tenantCccd').value = t.cccd;
    document.getElementById('tenantEmail').value = t.email || '';
    document.getElementById('tenantGender').value = t.gender || 'male';
    document.getElementById('tenantDob').value = t.date_of_birth || '';
    document.getElementById('tenantAddress').value = t.address || '';
    tenantModalInstance.show();
}

async function handleTenantSubmit(e) {
    e.preventDefault();
    const id = document.getElementById('tenantId').value;
    const res = await callApi('tenant', e.target, { action: id ? 'update' : 'create' });
    if (res.success) {
        showToast(res.message, 'success');
        tenantModalInstance.hide();
        loadTenants();
    }
}

async function deleteTenant(id, name) {
    if (!confirm(`Bạn có chắc chắn muốn xóa thông tin khách thuê "${name}" không?`)) return;
    const res = await callApi('tenant', { action: 'delete', id });
    if (res.success) {
        showToast(res.message, 'success');
        loadTenants();
    }
}

async function loadTenants() {
    const search = document.getElementById('searchTenant')?.value || '';
    const res = await callApi('tenant', { action: 'list', search });
    if (res.success) renderTenantTable(res.data);
}

function renderTenantTable(tenants) {
    const tbody = document.getElementById('tenantTableBody');
    if (!tbody) return;

    if (tenants.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Không tìm thấy khách thuê nào</td></tr>';
        return;
    }

    tbody.innerHTML = tenants.map(t => {
        const safeName = escapeHtml(t.full_name);
        const roomBadge = t.room_name
            ? `<span class="badge bg-primary">${escapeHtml(t.room_name)}</span>`
            : '<span class="badge bg-secondary">Chưa thuê phòng</span>';

        const userBadge = t.username
            ? `<span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>${escapeHtml(t.username)}</span>`
            : '<span class="text-muted small">Chưa có</span>';

        return `
            <tr>
                <td>
                    <div class="fw-semibold text-dark">${safeName}</div>
                    <div class="text-muted small">${escapeHtml(t.email || '')}</div>
                </td>
                <td><i class="bi bi-telephone text-muted me-1"></i>${escapeHtml(t.phone)}</td>
                <td><code>${escapeHtml(t.cccd)}</code></td>
                <td>${roomBadge}</td>
                <td>${userBadge}</td>
                <td>${escapeHtml(t.address || '-')}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="openEditTenantModal(${Number(t.id)})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" data-name="${safeName}" onclick="deleteTenant(${Number(t.id)}, this.dataset.name)">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}
