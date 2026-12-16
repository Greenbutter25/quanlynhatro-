<?php
header('Content-Type: application/javascript; charset=UTF-8');
?>
/**
 * assets/js/main.php
 * BỘ HÀM DÙNG CHUNG CHO TOÀN HỆ THỐNG (Toast, Format, XSS Escape, Debounce & Trạm AJAX callApi)
 * -----------------------------------------------------------------------------------------------
 * [ĐIỂM NHẤN THUYẾT TRÌNH]:
 * Thay vì lặp lại fetch() + FormData + try/catch ở hàng chục chỗ, toàn bộ 5 phân hệ quản trị
 * (Phòng, Khách thuê, Hợp đồng, Hóa đơn, Dịch vụ) đều đi qua hàm callApi() duy nhất bên dưới.
 */

function showToast(message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(container);
    }

    const toastId = 'toast_' + Date.now();
    const bgClass = type === 'success' ? 'bg-success text-white' : (type === 'danger' ? 'bg-danger text-white' : 'bg-primary text-white');
    const icon = type === 'success' ? 'bi-check-circle-fill' : (type === 'danger' ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill');

    container.insertAdjacentHTML('beforeend', `
        <div id="${toastId}" class="toast align-items-center ${bgClass} border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi ${icon}"></i>
                    <span>${escapeHtml(message)}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `);

    const toastEl = document.getElementById(toastId);
    new bootstrap.Toast(toastEl, { delay: 3500 }).show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// Mã hóa ký tự đặc biệt HTML (& < > " ') trước khi gắn vào innerHTML -> Chống tấn công XSS
function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[ch]);
}

function formatVND(amount) {
    return Number(amount || 0).toLocaleString('vi-VN') + ' ₫';
}

// Kỹ thuật Debounce cho Flow Tìm kiếm: Đợi người dùng ngừng gõ phím đủ `wait` ms (350ms)
// mới thực sự gọi AJAX lên server, giúp giảm tải truy vấn MySQL khi gõ chuỗi dài.
function debounce(func, wait = 300) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

/**
 * Gửi yêu cầu POST tới ajax/<handler>_handler.php theo khuôn mẫu thống nhất.
 * - payload có thể là HTMLFormElement, FormData hoặc Object { action: '...', id: 1 }
 * - Tự động bắt lỗi kết nối và hiện Toast báo lỗi (trừ khi truyền { silent: true })
 */
async function callApi(handler, payload = {}, extraFields = {}, options = {}) {
    let formData;
    if (payload instanceof HTMLFormElement) {
        formData = new FormData(payload);
    } else if (payload instanceof FormData) {
        formData = payload;
    } else {
        formData = new FormData();
        Object.entries(payload).forEach(([k, v]) => formData.append(k, v ?? ''));
    }

    Object.entries(extraFields).forEach(([k, v]) => formData.append(k, v ?? ''));

    try {
        const res = await fetch(`ajax/${handler}_handler.php`, {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (!data.success && !options.silent) {
            showToast(data.message || 'Thao tác không thành công!', 'danger');
        }
        return data;
    } catch (err) {
        const fallback = { success: false, message: 'Lỗi kết nối máy chủ!' };
        if (!options.silent) {
            showToast(fallback.message, 'danger');
        }
        return fallback;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => sidebar.classList.toggle('show'));
    }
});
