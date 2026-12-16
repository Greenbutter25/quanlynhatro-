<?php
header('Content-Type: application/javascript; charset=UTF-8');
?>
/**
 * assets/js/services.php
 * QUẢN LÝ ĐƠN GIÁ DỊCH VỤ - THÊM / SỬA / XÓA DẠNG THẺ (CARD) KHÔNG TẢI LẠI TRANG
 * - Phân biệt 2 loại dịch vụ: Tính theo chỉ số đồng hồ (Điện, Nước) và Khoán cố định tháng (Wifi, Giặt sấy, Xe...).
 */

let serviceModalInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('serviceModal');
    if (modalEl) serviceModalInstance = new bootstrap.Modal(modalEl);

    document.getElementById('serviceForm')?.addEventListener('submit', handleServiceSubmit);
    loadServices();
});

function openCreateServiceModal() {
    document.getElementById('serviceModalTitle').textContent = 'Thêm dịch vụ mới';
    document.getElementById('serviceId').value = '';
    document.getElementById('serviceForm').reset();
    document.getElementById('serviceActive').value = '1';
}

async function openEditServiceModal(id) {
    const res = await callApi('service', { action: 'get', id });
    if (!res.success) return;

    const s = res.data;
    document.getElementById('serviceModalTitle').textContent = 'Chỉnh sửa dịch vụ';
    document.getElementById('serviceId').value = s.id;
    document.getElementById('serviceName').value = s.service_name;
    document.getElementById('serviceUnit').value = s.unit;
    document.getElementById('servicePrice').value = s.unit_price;
    document.getElementById('serviceMetered').value = s.is_metered;
    document.getElementById('serviceActive').value = s.is_active;
    serviceModalInstance.show();
}

async function handleServiceSubmit(e) {
    e.preventDefault();
    const id = document.getElementById('serviceId').value;
    const res = await callApi('service', e.target, { action: id ? 'update' : 'create' });
    if (res.success) {
        showToast(res.message, 'success');
        serviceModalInstance.hide();
        loadServices();
    }
}

async function deleteService(id, name) {
    if (!confirm(`Bạn có chắc muốn xóa dịch vụ "${name}" không?`)) return;
    const res = await callApi('service', { action: 'delete', id });
    if (res.success) {
        showToast(res.message, 'success');
        loadServices();
    }
}

async function loadServices() {
    const res = await callApi('service', { action: 'list' });
    if (res.success) renderServiceCards(res.data);
}

function renderServiceCards(services) {
    const container = document.getElementById('serviceCardList');
    if (!container) return;

    if (services.length === 0) {
        container.innerHTML = '<div class="col-12 text-center text-muted py-4">Chưa có dịch vụ nào được cấu hình</div>';
        return;
    }

    container.innerHTML = services.map(s => {
        const isActive = Number(s.is_active) === 1;
        const isMetered = Number(s.is_metered) === 1;
        const safeName = escapeHtml(s.service_name);

        return `
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold text-dark mb-0">${safeName}</h5>
                            <span class="badge ${isActive ? 'bg-success' : 'bg-secondary'}">
                                ${isActive ? 'Đang áp dụng' : 'Tạm ngưng'}
                            </span>
                        </div>
                        <div class="display-6 fw-bold text-primary my-2">
                            ${formatVND(s.unit_price)}
                            <span class="fs-6 text-muted fw-normal">/ ${escapeHtml(s.unit)}</span>
                        </div>
                        <p class="text-muted small mb-3">
                            <i class="bi ${isMetered ? 'bi-speedometer2 text-warning' : 'bi-calendar-check text-info'} me-1"></i>
                            ${isMetered ? 'Tính theo chỉ số đồng hồ (số mới - số cũ)' : 'Khoán cố định theo tháng'}
                        </p>
                        <div class="d-flex justify-content-end gap-2 border-top pt-2">
                            <button class="btn btn-sm btn-outline-primary" onclick="openEditServiceModal(${Number(s.id)})">
                                <i class="bi bi-pencil me-1"></i> Sửa giá
                            </button>
                            <button class="btn btn-sm btn-outline-danger" data-name="${safeName}" onclick="deleteService(${Number(s.id)}, this.dataset.name)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}
