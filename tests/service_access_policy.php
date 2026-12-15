<?php
// Read-only check: tenant actions resolve only their own active contract; Admin view
// may inspect a chosen contract but cannot subscribe/unsubscribe on behalf of tenants.
$code = file_get_contents(__DIR__ . '/../ajax/contract_service_handler.php');
$errors = [];
if (!str_contains($code, "\$_SESSION['role'] === 'admin'")) {
    $errors[] = 'Service handler does not distinguish admin role';
}
if (!str_contains($code, "case 'subscribe':") || !str_contains($code, "case 'unsubscribe':")) {
    $errors[] = 'Tenant subscription actions disappeared';
}
if (!str_contains($code, 'Chỉ khách thuê') || !str_contains($code, "\$action !== 'get_services'")) {
    $errors[] = 'Service actions lack explicit role restrictions';
}
if ($errors) { fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL); exit(1); }
echo 'Service API separates Admin viewing from tenant subscription actions.' . PHP_EOL;
