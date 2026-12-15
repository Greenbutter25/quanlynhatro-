<?php
// ============================================================
// HẰNG SỐ CẤU HÌNH HỆ THỐNG
// ============================================================

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Hệ Thống Quản Lý Nhà Trọ');
    define('APP_VERSION', '1.0.0');
    define('APP_AUTHOR', 'B23DCAT013');

    // Cấu hình Database XAMPP mặc định
    define('DB_HOST', 'localhost');
    define('DB_PORT', '3306');
    define('DB_NAME', 'quanlynhatro');
    define('DB_USER', 'root');
    define('DB_PASS', '');

    // Vai trò người dùng
    define('ROLE_ADMIN', 'admin');
    define('ROLE_TENANT', 'tenant');

    // Trạng thái phòng
    define('ROOM_AVAILABLE', 'available');
    define('ROOM_OCCUPIED', 'occupied');
    define('ROOM_MAINTENANCE', 'maintenance');

    // Trạng thái hợp đồng
    define('CONTRACT_ACTIVE', 'active');
    define('CONTRACT_EXPIRED', 'expired');
    define('CONTRACT_TERMINATED', 'terminated');

    // Trạng thái hóa đơn
    define('INVOICE_UNPAID', 'unpaid');
    define('INVOICE_PAID', 'paid');
}
