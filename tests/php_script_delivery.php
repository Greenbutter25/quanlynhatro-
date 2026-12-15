<?php
// Integration check: PHP script URLs must serve executable JavaScript and page tags must request PHP files.
$base = 'http://localhost/quanlynhatro/';
$expected = [
    'main' => 'function showToast(',
    'auth' => "formData.append('action', 'login')",
    'rooms' => 'function loadRooms()',
    'tenants' => 'function loadTenants()',
    'contracts' => 'function handleContractSubmit(e)',
    'invoices' => 'function calculateInvoiceTotal()',
    'services' => 'function handleServiceSubmit(e)',
];
$failures = [];
foreach ($expected as $name => $signature) {
    $context = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 5]]);
    $body = @file_get_contents($base . 'assets/js/' . $name . '.php', false, $context);
    $headers = $http_response_header ?? [];
    if ($body === false || !preg_match('~^HTTP/\S+ 200\b~', $headers[0] ?? '')) {
        $failures[] = "$name: PHP script endpoint did not return HTTP 200";
        continue;
    }
    $type = null;
    foreach ($headers as $header) {
        if (stripos($header, 'Content-Type:') === 0) $type = trim(substr($header, strlen('Content-Type:')));
    }
    if (!preg_match('~^(application|text)/javascript(?:\s*;|$)~i', $type ?? '')) {
        $failures[] = "$name: expected JavaScript Content-Type, got " . ($type ?? '(none)');
    }
    if (!str_contains($body, $signature) || str_contains($body, '<?php')) {
        $failures[] = "$name: response body is not the expected JavaScript";
    }
}
foreach (['index.php?page=login', 'index.php?page=home'] as $route) {
    $html = @file_get_contents($base . $route);
    if ($html === false || preg_match('~<script\b[^>]*\bsrc=["\'][^"\']*assets/js/[^"\']+\.js["\']~i', $html)) {
        $failures[] = "$route: inaccessible or still loads an old .js asset";
    }
}
if ($failures) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}
echo 'All 7 PHP script endpoints serve JavaScript; public and login pages load no .js assets.' . PHP_EOL;
