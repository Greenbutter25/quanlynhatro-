<?php
// Read-only regression: creating a tenant profile must never offer account creation;
// provisioning belongs after an Admin confirms an actual signed contract.
$endpoint = file_get_contents(__DIR__ . '/../ajax/tenant_handler.php');
$view = file_get_contents(__DIR__ . '/../views/admin/tenants.php');
$contract = file_get_contents(__DIR__ . '/../ajax/contract_handler.php');
$errors = [];
if (str_contains($endpoint, "\$_POST['create_account']") || str_contains($view, 'name="create_account"')) {
    $errors[] = 'Tenant creation still offers premature account creation';
}
if (!str_contains($contract, "signed_confirmed")) {
    $errors[] = 'Contract create does not require Admin confirmation of signature';
}
if ($errors) { fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL); exit(1); }
echo 'Tenant create cannot issue an account; contract requires signed confirmation.' . PHP_EOL;
