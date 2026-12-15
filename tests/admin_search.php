<?php
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Tenant.php';
require_once __DIR__ . '/../models/Contract.php';
require_once __DIR__ . '/../models/Invoice.php';
$cases = [
    ['Room', fn () => (new Room())->getAll(['search' => '101']), 'room_name'],
    ['Tenant', fn () => (new Tenant())->getAll('An'), 'full_name'],
    ['Contract', fn () => (new Contract())->getAll(['search' => '101']), 'room_name'],
    ['Invoice', fn () => (new Invoice())->getAll(['search' => '101']), 'room_name'],
];
$failures = [];
foreach ($cases as [$name, $query, $field]) {
    try {
        $rows = $query();
        if (!$rows || !in_array('Phòng 101', array_column($rows, 'room_name'), true) && $name !== 'Tenant') {
            $failures[] = "$name: matching sample row not found";
        }
        if ($name === 'Tenant' && !array_filter($rows, fn ($r) => str_contains($r['full_name'], 'An'))) {
            $failures[] = 'Tenant: matching sample row not found';
        }
    } catch (Throwable $e) {
        $failures[] = "$name: " . $e->getMessage();
    }
}
if ($failures) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}
echo 'All four Admin search queries returned matching rows.' . PHP_EOL;
