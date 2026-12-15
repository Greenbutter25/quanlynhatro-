<?php
// Bài kiểm thử giả lập máy trường mới tinh (chưa từng tạo CSDL):
// Đặt DB_NAME sang tên tạm 'quanlynhatro_zero_config_test', gọi Database::getInstance()
// để xác minh hệ thống tự CREATE DATABASE + nạp toàn bộ schema.sql rồi dọn sạch DB tạm.

define('APP_NAME', 'Test Zero Config');
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'quanlynhatro_zero_config_test');
define('DB_USER', 'root');
define('DB_PASS', '');

require_once __DIR__ . '/../config/database.php';

$serverPdo = new PDO('mysql:host=localhost;port=3306;charset=utf8mb4', 'root', '');
$serverPdo->exec('DROP DATABASE IF EXISTS `quanlynhatro_zero_config_test`');

try {
    $pdo = Database::getInstance()->getConnection();
    $roomCount = (int)$pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
    $userCount = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $tenantCount = (int)$pdo->query('SELECT COUNT(*) FROM tenants')->fetchColumn();
    $contractCount = (int)$pdo->query('SELECT COUNT(*) FROM contracts')->fetchColumn();
    $invoiceCount = (int)$pdo->query('SELECT COUNT(*) FROM invoices')->fetchColumn();

    if ($roomCount !== 40 || $userCount < 6 || $tenantCount !== 16 || $contractCount !== 14 || $invoiceCount !== 14) {
        throw new RuntimeException("Unexpected seed counts: rooms=$roomCount, users=$userCount, tenants=$tenantCount, contracts=$contractCount, invoices=$invoiceCount");
    }

    // Kiểm tra tiếng Việt UTF-8 không lỗi font
    $sampleRoom = (string)$pdo->query('SELECT room_name FROM rooms WHERE id = 1')->fetchColumn();
    if ($sampleRoom !== 'Phòng 101') {
        throw new RuntimeException("UTF-8 mismatch: got '$sampleRoom'");
    }

    echo "Zero-config DB auto-bootstrap succeeded (40 rooms, 16 tenants, 14 contracts, 14 invoices, UTF-8 intact)." . PHP_EOL;
} finally {
    $pdo = null;
    $serverPdo->exec('DROP DATABASE IF EXISTS `quanlynhatro_zero_config_test`');
}
