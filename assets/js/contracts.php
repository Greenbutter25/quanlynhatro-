<?php
header('Content-Type: application/javascript; charset=UTF-8');
?>
/**
 * assets/js/contracts.php
 * QUẢN LÝ HỢP ĐỒNG THUÊ & TRẢ PHÒNG
 * - Khi chọn phòng trống: tự động điền giá thuê và tiền đặt cọc tương ứng (onSelectRoom).
 * - Lập hợp đồng mới (action='create'): tự động đổi trạng thái phòng sang 'occupied' + tùy chọn cấp tài khoản khách thuê.
 * - Kết thúc hợp đồng / Trả phòng (action='terminate'): tự động giải phóng phòng về 'available'.
 * - Xem dịch vụ đăng ký (viewContractServices): mở Modal đối soát các gói tiện ích khách đang dùng.
 */

let contractModalInstance = null;
let contractServicesModalInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('contractModal');
    if (modalEl) contractModalInstance = new bootstrap.Modal(modalEl);

    const servicesModalEl = document.getElementById('contractServicesModal');
    if (servicesModalEl) contractServicesModalInstance = new bootstrap.Modal(servicesModalEl);

    document.getElementById('contractForm')?.addEventListener('submit', handleContractSubmit);
});

function openCreateContractModal() {
    document.getElementById('contractForm').reset();
    document.getElementById('contractStartDate').value = new Date().toISOString().split('T')[0];
    reloadContractOptions();
}

function onSelectRoom(select) {
    const price = select.options[select.selectedIndex]?.getAttribute('data-price');
    if (price) {
        document.getElementById('contractRentPrice').value = price;
        document.getElementById('contractDeposit').value = price;
    }
}

async function handleContractSubmit(e) {
    e.preventDefault();
    const res = await callApi('contract', e.target, { action: 'create' });
    if (res.success) {
        showToast(res.message, 'success');
        contractModalInstance.hide();
        setTimeout(() => window.location.reload(), 450);
    }
}

async function terminateContract(id, tenantName, roomName) {
    if (!confirm(`Bạn có chắc chắn muốn kết thúc hợp đồng của "${tenantName}" tại "${roomName}" không?\nPhòng sẽ được tự động chuyển về trạng thái Trống.`)) {
        return;
    }
    const res = await callApi('contract', { action: 'terminate', id });
    if (res.success) {
        showToast(res.message, 'success');
        setTimeout(() => window.location.reload(), 450);
    }
}

async function reloadContractOptions() {
    const res = await callApi('contract', { action: 'get_options' }, {}, { silent: true });
    if (!res.success) return;

    document.getElementById('contractTenantId').innerHTML =
        '<option value="">-- Chọn khách thuê chưa có phòng --</option>' +
        res.data.tenants.map(t => `<option value="${Number(t.id)}">${escapeHtml(t.full_name)} (SĐT: ${escapeHtml(t.phone)})</option>`).join('');

    document.getElementById('contractRoomId').innerHTML =
        '<option value="">-- Chọn phòng đang trống --</option>' +
        res.data.rooms.map(r => `<option value="${Number(r.id)}" data-price="${Number(r.price)}">${escapeHtml(r.room_name)} - ${formatVND(r.price)}</option>`).join('');
}

async function viewContractServices(contractId, tenantName, roomName) {
    document.getElementById('contractServicesTitle').textContent = `Dịch Vụ: ${tenantName} - ${roomName}`;
    document.getElementById('contractServicesSubtitle').textContent = `Mã Hợp Đồng: #HĐ-${String(contractId).padStart(3, '0')}`;
    const bodyEl = document.getElementById('contractServicesBody');
    bodyEl.innerHTML = `
        <div class="text-center py-4 text-muted">
            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
            <div class="mt-2 small">Đang tải danh sách dịch vụ của khách...</div>
        </div>
    `;
    document.getElementById('contractServicesFooterTotal').textContent = 'Tổng tiền dịch vụ / tháng: 0 đ';
    contractServicesModalInstance.show();

    const res = await callApi('contract_service', { action: 'get_services', contract_id: contractId }, {}, { silent: true });
    if (!res.success) {
        bodyEl.innerHTML = `<div class="alert alert-danger mb-0">${escapeHtml(res.message)}</div>`;
        return;
    }

    const subscribed = (res.data.services || []).filter(s => Number(s.is_subscribed) === 1);
    document.getElementById('contractServicesFooterTotal').textContent =
        `Tổng tiền dịch vụ / tháng: ${res.data.total_formatted || '0 đ'}`;

    if (subscribed.length === 0) {
        bodyEl.innerHTML = `
            <div class="alert alert-info border-0 mb-0 text-center py-4">
                <i class="bi bi-info-circle fs-3 text-info d-block mb-2"></i>
                <h6 class="fw-bold mb-1">Khách thuê chưa đăng ký dịch vụ gia tăng nào!</h6>
                <p class="small text-muted mb-0">Khách chỉ đóng tiền phòng và tiền điện nước theo chỉ số công tơ thực tế.</p>
            </div>
        `;
        return;
    }

    bodyEl.innerHTML = `
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <span class="badge bg-success-subtle text-success px-3 py-2 fw-semibold">
                <i class="bi bi-check2-circle me-1"></i> Đang sử dụng ${subscribed.length} dịch vụ
            </span>
            <span class="text-muted small">Cộng vào hóa đơn thu hàng tháng</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tên dịch vụ</th>
                        <th>Đơn vị</th>
                        <th>Đơn giá / tháng</th>
                        <th>Ngày đăng ký</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    ${subscribed.map(s => {
                        const nameLower = s.service_name.toLowerCase();
                        let icon = 'bi-box-seam';
                        if (nameLower.includes('wifi') || nameLower.includes('internet')) icon = 'bi-wifi';
                        else if (nameLower.includes('xe')) icon = 'bi-bicycle';
                        else if (nameLower.includes('rác') || nameLower.includes('vệ sinh')) icon = 'bi-trash3';
                        else if (nameLower.includes('giặt')) icon = 'bi-droplet-half';
                        else if (nameLower.includes('dọn')) icon = 'bi-stars';
                        else if (nameLower.includes('nước') || nameLower.includes('lavie')) icon = 'bi-cup-straw';

                        const regDate = s.registered_at ? s.registered_at.split(' ')[0] : 'Khi lập HĐ';
                        return `
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle" style="width: 32px; height: 32px;">
                                            <i class="bi ${icon}"></i>
                                        </div>
                                        <span class="fw-semibold text-dark">${escapeHtml(s.service_name)}</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border">${escapeHtml(s.unit)}</span></td>
                                <td class="fw-bold text-primary">${formatVND(s.unit_price)}</td>
                                <td><span class="text-muted small">${escapeHtml(regDate)}</span></td>
                                <td><span class="badge bg-success">Đang dùng</span></td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>
        </div>
    `;
}
