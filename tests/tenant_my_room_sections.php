<?php
// Render the real tenant room view with representative controller data; no DB mutation.
session_start();
$_SESSION['user_id'] = 987;
$_SESSION['role'] = 'tenant';
$_SESSION['full_name'] = 'Khách thử';
$_GET['page'] = 'my_room';
$contract = [
    'id' => 987, 'room_image' => null, 'room_name' => 'Phòng thử', 'floor' => 2,
    'area' => 22, 'rent_price' => 2500000, 'deposit' => 2500000,
    'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'room_description' => '',
    'tenant_name' => 'Khách thử', 'tenant_phone' => '0900000000',
    'tenant_cccd' => '000000000000', 'tenant_address' => 'Hà Nội', 'note' => ''
];
$invoices = [];
ob_start();
require __DIR__ . '/../views/tenant/dashboard.php';
$html = ob_get_clean();
$errors = [];
foreach (['Thông tin hợp đồng', '2026', 'changePasswordForm', 'name="old_password"', 'name="new_password"'] as $expected) {
    if (!str_contains($html, $expected)) $errors[] = "Missing tenant room section: $expected";
}
if ($errors) { fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL); exit(1); }
echo 'Tenant room page includes contract summary and password form.' . PHP_EOL;
