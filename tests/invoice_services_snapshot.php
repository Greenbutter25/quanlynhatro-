<?php
// Read-only characterization of a historical invoice. A stored service_total must not
// be represented by today's mutable subscription list unless a snapshot exists.
require_once __DIR__ . '/../models/Invoice.php';
require_once __DIR__ . '/../models/ContractService.php';
$db = Database::getInstance()->getConnection();
$invoice = $db->query('SELECT id, service_total FROM invoices ORDER BY id LIMIT 1')->fetch();
if (!$invoice) { fwrite(STDERR, "No fixture invoice found\n"); exit(1); }
$record = (new Invoice())->getById((int)$invoice['id']);
if (!array_key_exists('service_details', $record)) {
    fwrite(STDERR, "Invoice has no immutable service_details snapshot; historical list cannot be proven.\n");
    exit(1);
}
if ($record['service_details'] !== null && !is_array(json_decode($record['service_details'], true))) {
    fwrite(STDERR, "Snapshot must be valid JSON or NULL for legacy invoices.\n");
    exit(1);
}
echo "Invoice service snapshot field exists; legacy record may be unknown.\n";
