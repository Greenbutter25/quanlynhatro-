<?php
header('Content-Type: application/javascript; charset=UTF-8');
?>
/**
 * assets/js/invoices.php
 * QUẢN LÝ HÓA ĐƠN HÀNG THÁNG - TỰ ĐỘNG KÉO CHỈ SỐ CŨ & TÍNH TỔNG TIỀN THỜI GIAN THỰC
 * - Khi chọn hợp đồng (onSelectContract): gọi AJAX `get_last_readings` lấy số điện/nước mới của kỳ trước
 *   làm số cũ kỳ này, đồng thời lấy danh sách dịch vụ khách đã đăng ký.
 * - Khi gõ chỉ số mới (calculateInvoiceTotal): tự tính ngay Tổng tiền = Tiền phòng + Điện + Nước + Dịch vụ.
 * - Đổi trạng thái Thu tiền / Chưa thu (togglePaymentStatus) và Xem chi tiết snapshot dịch vụ (viewInvoiceDetail).
 */

let invoiceModalInstance = null;
let invoiceDetailModalInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('invoiceModal');
    if (modalEl) invoiceModalInstance = new bootstrap.Modal(modalEl);

    const detailModalEl = document.getElementById('invoiceDetailModal');
    if (detailModalEl) invoiceDetailModalInstance = new bootstrap.Modal(detailModalEl);

    document.getElementById('invoiceForm')?.addEventListener('submit', handleInvoiceSubmit);
});

function openCreateInvoiceModal() {
    document.getElementById('invoiceForm').reset();
    document.getElementById('invoiceServiceTotal').value = 0;
    document.getElementById('invoiceMonth').value = new Date().toISOString().slice(0, 7);
    const breakdown = document.getElementById('contractServicesBreakdown');
    if (breakdown) {
        breakdown.innerHTML = '<span class="fst-italic text-muted">Chọn phòng ở trên để tải các dịch vụ khách đã đăng ký</span>';
    }
    const badge = document.getElementById('serviceBadgeCount');
    if (badge) badge.textContent = 'Tự động tính';
    calculateInvoiceTotal();
}

async function onSelectContract(select) {
    const price = select.options[select.selectedIndex]?.getAttribute('data-price') || 0;
    document.getElementById('invoiceRoomPrice').value = price;

    const contractId = select.value;
    document.getElementById('invoiceServiceTotal').value = 0;
    const breakdownEl = document.getElementById('contractServicesBreakdown');
    const badgeEl = document.getElementById('serviceBadgeCount');

    if (!contractId) {
        if (breakdownEl) breakdownEl.innerHTML = '<span class="fst-italic text-muted">Chọn phòng ở trên để tải các dịch vụ khách đã đăng ký</span>';
        if (badgeEl) badgeEl.textContent = 'Tự động tính';
        calculateInvoiceTotal();
        return;
    }

    if (breakdownEl) {
        breakdownEl.innerHTML = '<span class="text-primary small"><span class="spinner-border spinner-border-sm me-1"></span>Đang kiểm tra dịch vụ đã đăng ký...</span>';
    }

    const res = await callApi('invoice', { action: 'get_last_readings', contract_id: contractId }, {}, { silent: true });
    if (select.value !== contractId || !res.success) {
        calculateInvoiceTotal();
        return;
    }

    document.getElementById('invoiceOldElectric').value = res.data.old_electric;
    document.getElementById('invoiceNewElectric').value = res.data.old_electric;
    document.getElementById('invoiceOldWater').value = res.data.old_water;
    document.getElementById('invoiceNewWater').value = res.data.old_water;

    const services = res.data.services || [];
    document.getElementById('invoiceServiceTotal').value = parseFloat(res.data.service_total || 0);
    if (badgeEl) badgeEl.textContent = `${services.length} dịch vụ`;

    if (breakdownEl) {
        breakdownEl.innerHTML = services.length === 0
            ? '<div class="p-2 bg-light rounded text-muted fst-italic">Khách không đăng ký dịch vụ cố định nào (0 đ)</div>'
            : `
                <div class="p-2 bg-light rounded border">
                    <div class="fw-semibold text-dark mb-1" style="font-size: 0.75rem;">
                        <i class="bi bi-check-circle-fill text-success me-1"></i>Đang dùng ${services.length} dịch vụ:
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        ${services.map(s => `
                            <span class="badge bg-white text-dark border" style="font-size: 0.72rem;">
                                ${escapeHtml(s.service_name)} (${formatVND(s.unit_price)})
                            </span>
                        `).join('')}
                    </div>
                </div>
            `;
    }
    calculateInvoiceTotal();
}

function calculateInvoiceTotal() {
    const roomPrice = parseFloat(document.getElementById('invoiceRoomPrice')?.value || 0);
    const serviceTotal = parseFloat(document.getElementById('invoiceServiceTotal')?.value || 0);
    const elecUsage = Math.max(0, parseInt(document.getElementById('invoiceNewElectric')?.value || 0) - parseInt(document.getElementById('invoiceOldElectric')?.value || 0));
    const waterUsage = Math.max(0, parseInt(document.getElementById('invoiceNewWater')?.value || 0) - parseInt(document.getElementById('invoiceOldWater')?.value || 0));
    const elecPrice = parseFloat(document.getElementById('invoiceElectricPrice')?.value || 0);
    const waterPrice = parseFloat(document.getElementById('invoiceWaterPrice')?.value || 0);

    const total = roomPrice + serviceTotal + (elecUsage * elecPrice) + (waterUsage * waterPrice);
    const displayEl = document.getElementById('displayTotalAmount');
    if (displayEl) displayEl.textContent = formatVND(total);
}

async function handleInvoiceSubmit(e) {
    e.preventDefault();
    const res = await callApi('invoice', e.target, { action: 'create' });
    if (res.success) {
        showToast(res.message, 'success');
        invoiceModalInstance.hide();
        setTimeout(() => window.location.reload(), 450);
    }
}

async function togglePaymentStatus(id, currentStatus) {
    const newStatus = currentStatus === 'paid' ? 'unpaid' : 'paid';
    const confirmMsg = newStatus === 'paid'
        ? 'Xác nhận khách đã thanh toán hóa đơn này?'
        : 'Chuyển hóa đơn này về Chưa thanh toán?';

    if (!confirm(confirmMsg)) return;
    const res = await callApi('invoice', { action: 'update_status', id, status: newStatus });
    if (res.success) {
        showToast(res.message, 'success');
        setTimeout(() => window.location.reload(), 450);
    }
}

async function viewInvoiceDetail(id) {
    const res = await callApi('invoice', { action: 'get', id });
    if (!res.success) return;

    const inv = res.data;
    const statusBadge = inv.payment_status === 'paid'
        ? '<span class="badge bg-success">Đã thanh toán</span>'
        : '<span class="badge bg-danger">Chưa thanh toán</span>';

    let servicesHtml = inv.services === null
        ? '<div class="small text-muted">Hóa đơn cũ chưa lưu chi tiết dịch vụ tại thời điểm lập; chỉ có tổng tiền.</div>'
        : '';
    if (Array.isArray(inv.services) && inv.services.length > 0) {
        servicesHtml = `
            <div class="mt-1 pt-1 border-top border-dashed ps-2" style="font-size: 0.8rem;">
                <div class="text-muted mb-1 fst-italic">Bao gồm ${inv.services.length} dịch vụ tại lúc lập hóa đơn:</div>
                ${inv.services.map(s => `
                    <div class="d-flex justify-content-between text-muted py-0">
                        <span>&bull; ${escapeHtml(s.name)} (${escapeHtml(s.unit)}):</span>
                        <span>${formatVND(s.price)}</span>
                    </div>
                `).join('')}
            </div>
        `;
    }

    document.getElementById('detailTitle').textContent = `Chi Tiết Hóa Đơn - ${inv.room_name} (Tháng ${inv.billing_month})`;
    document.getElementById('detailBody').innerHTML = `
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
                <strong>Khách thuê:</strong> ${escapeHtml(inv.tenant_name)}<br>
                <span class="text-muted small">SĐT: ${escapeHtml(inv.tenant_phone)}</span>
            </div>
            <div>${statusBadge}</div>
        </div>
        <ul class="list-group list-group-flush small">
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Tiền phòng:</span>
                <span class="fw-semibold">${formatVND(inv.room_price)}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Tiền điện (${inv.electric_usage} kWh x ${formatVND(inv.electric_price)}):</span>
                <span class="fw-semibold">${formatVND(inv.electric_usage * inv.electric_price)}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>Tiền nước (${inv.water_usage} m³ x ${formatVND(inv.water_price)}):</span>
                <span class="fw-semibold">${formatVND(inv.water_usage * inv.water_price)}</span>
            </li>
            <li class="list-group-item px-0">
                <div class="d-flex justify-content-between">
                    <span>Dịch vụ khách đăng ký:</span>
                    <span class="fw-semibold text-primary">${formatVND(inv.service_total)}</span>
                </div>
                ${servicesHtml}
            </li>
            <li class="list-group-item d-flex justify-content-between px-0 pt-3 border-top border-2">
                <span class="fw-bold fs-6">TỔNG CỘNG:</span>
                <span class="fw-bold fs-6 text-primary">${formatVND(inv.total_amount)}</span>
            </li>
        </ul>
        ${inv.note ? `<div class="mt-3 p-2 bg-light rounded small"><strong>Ghi chú:</strong> ${escapeHtml(inv.note)}</div>` : ''}
    `;
    invoiceDetailModalInstance.show();
}

async function deleteInvoice(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa hóa đơn này không?')) return;
    const res = await callApi('invoice', { action: 'delete', id });
    if (res.success) {
        showToast(res.message, 'success');
        setTimeout(() => window.location.reload(), 450);
    }
}
