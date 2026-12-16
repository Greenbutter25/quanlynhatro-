<?php
// ============================================================
// CÁC HÀM TIỆN ÍCH DÙNG CHUNG (Tương thích cả PHP 7.4 & PHP 8+)
// - jsonResponse(): Chuẩn hóa mọi phản hồi AJAX về cùng 1 cấu trúc JSON { success, message, data }
// - sanitize() / htmlspecialchars(): Lọc đầu ra chống tấn công XSS
// - formatVND(), formatDate(), get*Badge(): Định dạng tiền tệ, ngày tháng & nhãn trạng thái
// ============================================================

function jsonResponse(bool $success, string $message, $data = null): void {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data'    => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

function formatVND($amount): string {
    $num = (float)($amount ?? 0);
    return number_format($num, 0, ',', '.') . ' ₫';
}

function formatDate(?string $date): string {
    if (!$date) return '-';
    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y', $timestamp) : '-';
}

function getRoomBadge(string $status): array {
    switch ($status) {
        case 'available':
            return ['class' => 'bg-success', 'text' => 'Trống'];
        case 'occupied':
            return ['class' => 'bg-danger', 'text' => 'Đang thuê'];
        case 'maintenance':
            return ['class' => 'bg-warning text-dark', 'text' => 'Bảo trì'];
        default:
            return ['class' => 'bg-secondary', 'text' => 'Không rõ'];
    }
}

function getContractBadge(string $status): array {
    switch ($status) {
        case 'active':
            return ['class' => 'bg-success', 'text' => 'Đang hiệu lực'];
        case 'expired':
            return ['class' => 'bg-warning text-dark', 'text' => 'Hết hạn'];
        case 'terminated':
            return ['class' => 'bg-secondary', 'text' => 'Đã kết thúc'];
        default:
            return ['class' => 'bg-secondary', 'text' => 'Không rõ'];
    }
}

function getInvoiceBadge(string $status): array {
    switch ($status) {
        case 'paid':
            return ['class' => 'bg-success', 'text' => 'Đã thanh toán'];
        case 'unpaid':
            return ['class' => 'bg-danger', 'text' => 'Chưa thanh toán'];
        default:
            return ['class' => 'bg-secondary', 'text' => 'Không rõ'];
    }
}
