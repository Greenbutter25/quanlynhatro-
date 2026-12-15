<?php
// Read-only checks for simplified primary navigation; legacy deep links may remain.
$admin = file_get_contents(__DIR__ . '/../includes/sidebar_admin.php');
$tenant = file_get_contents(__DIR__ . '/../includes/sidebar_tenant.php');
$root = file_get_contents(__DIR__ . '/../index.php');
$errors = [];
if (str_contains($admin, 'href="index.php?page=dashboard"')) $errors[] = 'Admin menu still shows dashboard';
if (str_contains($tenant, 'href="index.php?page=tenant_contract"')) $errors[] = 'Tenant menu still shows extra contract screen';
if (str_contains($tenant, 'href="index.php?page=change_password"')) $errors[] = 'Tenant menu still shows extra password screen';
if (!str_contains($root, "? 'rooms' : 'my_room'")) $errors[] = 'Default admin page is not Rooms';
if ($errors) { fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL); exit(1); }
echo 'Primary navigation reduced to core pages.' . PHP_EOL;
