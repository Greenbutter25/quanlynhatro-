<?php
// Transactional integration test: create a future invoice, verify its snapshot,
// and roll it back. This test must not persist any invoice.
require_once __DIR__ . '/../models/Invoice.php';
require_once __DIR__ . '/../models/ContractService.php';
$db = Database::getInstance()->getConnection();
$month = '2099-01';
$contractId = (int)$db->query("SELECT id FROM contracts WHERE status = 'active' ORDER BY id LIMIT 1")->fetchColumn();
if ($contractId <= 0) { fwrite(STDERR, "No active contract available\n"); exit(1); }
$exists = $db->prepare('SELECT COUNT(*) FROM invoices WHERE contract_id = :cid AND billing_month = :month');
$exists->execute([':cid' => $contractId, ':month' => $month]);
if ((int)$exists->fetchColumn() !== 0) { fwrite(STDERR, "Test month already has an invoice; stop without changes\n"); exit(1); }
$expected = (new ContractService())->getActiveServices($contractId);
$expectedTotal = array_sum(array_map(static fn($s) => (float)$s['unit_price'], $expected));
$db->beginTransaction();
try {
    $id = (new Invoice())->create([
        'contract_id' => $contractId, 'billing_month' => $month,
        'room_price' => 2500000, 'old_electric' => 10, 'new_electric' => 20,
        'electric_price' => 3500, 'old_water' => 1, 'new_water' => 2,
        'water_price' => 15000, 'service_total' => 1, 'payment_status' => 'unpaid'
    ]);
    $invoice = (new Invoice())->getById($id);
    $items = json_decode((string)$invoice['service_details'], true, 512, JSON_THROW_ON_ERROR);
    if (count($items) !== count($expected) || (float)$invoice['service_total'] !== $expectedTotal
        || (float)$invoice['total_amount'] !== 2500000 + 35000 + 15000 + $expectedTotal) {
        throw new RuntimeException('Invoice did not save actual service details and trusted total');
    }
    $db->rollBack();
    echo 'New invoice snapshots current services and ignores client service_total; transaction rolled back.' . PHP_EOL;
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
