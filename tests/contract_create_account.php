<?php
// Test contract + tenant account transition in a transaction and always roll back.
require_once __DIR__ . '/../models/Contract.php';
$db = Database::getInstance()->getConnection();
$db->beginTransaction();
try {
    $token = bin2hex(random_bytes(4));
    $roomStmt = $db->prepare("INSERT INTO rooms (room_name, floor, area, price, status) VALUES (:name, 1, 20, 2000000, 'available')");
    $roomStmt->execute([':name' => 'Kiểm thử hợp đồng ' . $token]);
    $roomId = (int)$db->lastInsertId();
    $tenantStmt = $db->prepare('INSERT INTO tenants (full_name, phone, cccd) VALUES (:name, :phone, :cccd)');
    $tenantStmt->execute([':name' => 'Khách kiểm thử', ':phone' => '099' . $token, ':cccd' => 'TEST' . $token]);
    $tenantId = (int)$db->lastInsertId();
    $model = new Contract();
    try {
        $model->create(['tenant_id' => $tenantId, 'room_id' => $roomId,
            'start_date' => '2026-11-16', 'rent_price' => 2000000,
            'account_username' => 'test_' . $token, 'account_password' => 'password123']);
        throw new RuntimeException('Unsigned contract was accepted');
    } catch (InvalidArgumentException $expected) {
        // The outer transaction and its fixtures remain intact.
    }
    $id = $model->create(['tenant_id' => $tenantId, 'room_id' => $roomId,
        'start_date' => '2026-11-16', 'rent_price' => 2000000,
        'signed_confirmed' => true, 'account_username' => 'test_' . $token,
        'account_password' => 'password123']);
    $stmt = $db->prepare('SELECT t.user_id, u.password, r.status FROM tenants t JOIN users u ON u.id = t.user_id JOIN contracts c ON c.tenant_id = t.id JOIN rooms r ON r.id = c.room_id WHERE c.id = :id');
    $stmt->execute([':id' => $id]);
    $state = $stmt->fetch();
    if (!$state || $state['status'] !== 'occupied' || !password_verify('password123', $state['password'])) {
        throw new RuntimeException('Signed contract did not assign room and linked account atomically');
    }
    $db->rollBack();
    echo 'Signed contract creates linked account and occupied room; test transaction rolled back.' . PHP_EOL;
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
