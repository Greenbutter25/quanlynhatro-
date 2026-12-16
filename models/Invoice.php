<?php
// ============================================================
// MODEL: INVOICE (HÓA ĐƠN TIỀN NHÀ HÀNG THÁNG)
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/ContractService.php';

class Invoice {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(array $filters = []): array {
        $sql = "SELECT i.*,
                       r.room_name,
                       r.floor,
                       t.full_name AS tenant_name,
                       t.phone AS tenant_phone
                FROM invoices i
                JOIN contracts c ON c.id = i.contract_id
                JOIN rooms r ON r.id = c.room_id
                JOIN tenants t ON t.id = c.tenant_id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['month'])) {
            $sql .= " AND i.billing_month = :month";
            $params[':month'] = $filters['month'];
        }

        if (!empty($filters['payment_status'])) {
            $sql .= " AND i.payment_status = :status";
            $params[':status'] = $filters['payment_status'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (r.room_name LIKE :room_search OR t.full_name LIKE :tenant_search)";
            $params[':room_search'] = '%' . $filters['search'] . '%';
            $params[':tenant_search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY i.billing_month DESC, r.room_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $sql = "SELECT i.*,
                       r.room_name,
                       r.floor,
                       t.full_name AS tenant_name,
                       t.phone AS tenant_phone,
                       t.email AS tenant_email
                FROM invoices i
                JOIN contracts c ON c.id = i.contract_id
                JOIN rooms r ON r.id = c.room_id
                JOIN tenants t ON t.id = c.tenant_id
                WHERE i.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getByTenantId(int $tenantId): array {
        $sql = "SELECT i.*,
                       r.room_name
                FROM invoices i
                JOIN contracts c ON c.id = i.contract_id
                JOIN rooms r ON r.id = c.room_id
                WHERE c.tenant_id = :tenant_id
                ORDER BY i.billing_month DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':tenant_id' => $tenantId]);
        return $stmt->fetchAll();
    }

    public function getLastReadings(int $contractId): array {
        $sql = "SELECT new_electric, new_water FROM invoices WHERE contract_id = :cid ORDER BY billing_month DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cid' => $contractId]);
        $last = $stmt->fetch();
        return [
            'old_electric' => $last ? (int)$last['new_electric'] : 0,
            'old_water'    => $last ? (int)$last['new_water'] : 0
        ];
    }

    /**
     * [NGHIỆP VỤ ĐẶC BIỆT - LẬP HÓA ĐƠN & CHỤP SNAPSHOT DỊCH VỤ]:
     * - Chặn lập trùng 2 hóa đơn cho cùng 1 hợp đồng trong cùng 1 tháng (contract_id + billing_month).
     * - Tự tính lại `service_total` từ CSDL ở phía Server (không tin số tiền gửi từ trình duyệt lên) và lưu
     *   bản chụp JSON `service_details` để sau này Chủ trọ có tăng giá dịch vụ thì hóa đơn tháng cũ vẫn giữ nguyên giá lúc chốt!
     * @return int|false
     */
    public function create(array $data) {
        $check = $this->db->prepare("SELECT id FROM invoices WHERE contract_id = :cid AND billing_month = :bm");
        $check->execute([':cid' => $data['contract_id'], ':bm' => $data['billing_month']]);
        if ($check->fetch()) {
            throw new Exception("Hợp đồng này đã có hóa đơn trong tháng " . $data['billing_month'] . "!");
        }

        // Chốt danh sách và đơn giá dịch vụ ngay tại thời điểm lập hóa đơn.
        $services = (new ContractService())->getActiveServices((int)$data['contract_id']);
        $serviceDetails = array_map(static fn (array $service): array => [
            'name' => $service['service_name'],
            'unit' => $service['unit'],
            'price' => (float)$service['unit_price']
        ], $services);
        $serviceTotal = array_sum(array_column($serviceDetails, 'price'));
        $serviceSnapshot = json_encode($serviceDetails, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $electricUsage = max(0, (int)$data['new_electric'] - (int)$data['old_electric']);
        $waterUsage = max(0, (int)$data['new_water'] - (int)$data['old_water']);
        $totalAmount = (float)$data['room_price']
                     + ($electricUsage * (float)$data['electric_price'])
                     + ($waterUsage * (float)$data['water_price'])
                     + $serviceTotal;

        $sql = "INSERT INTO invoices (
                    contract_id, billing_month, room_price,
                    old_electric, new_electric, electric_usage, electric_price,
                    old_water, new_water, water_usage, water_price,
                    service_total, service_details, total_amount, payment_status, note
                ) VALUES (
                    :contract_id, :billing_month, :room_price,
                    :old_electric, :new_electric, :electric_usage, :electric_price,
                    :old_water, :new_water, :water_usage, :water_price,
                    :service_total, :service_details, :total_amount, :payment_status, :note
                )";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':contract_id'    => $data['contract_id'],
            ':billing_month'  => $data['billing_month'],
            ':room_price'     => $data['room_price'],
            ':old_electric'   => $data['old_electric'],
            ':new_electric'   => $data['new_electric'],
            ':electric_usage' => $electricUsage,
            ':electric_price' => $data['electric_price'],
            ':old_water'      => $data['old_water'],
            ':new_water'      => $data['new_water'],
            ':water_usage'    => $waterUsage,
            ':water_price'    => $data['water_price'],
            ':service_total'  => $serviceTotal,
            ':service_details' => $serviceSnapshot,
            ':total_amount'   => $totalAmount,
            ':payment_status' => $data['payment_status'] ?? 'unpaid',
            ':note'           => $data['note'] ?? null
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function updatePaymentStatus(int $id, string $status): bool {
        $paymentDate = ($status === 'paid') ? date('Y-m-d') : null;
        $stmt = $this->db->prepare("UPDATE invoices SET payment_status = :status, payment_date = :pdate WHERE id = :id");
        return $stmt->execute([
            ':status' => $status,
            ':pdate'  => $paymentDate,
            ':id'     => $id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM invoices WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getFinancialSummary(?string $month = null): array {
        if (!$month) $month = date('Y-m');

        $sql = "SELECT
                    SUM(total_amount) AS total_billed,
                    SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) AS total_collected,
                    SUM(CASE WHEN payment_status = 'unpaid' THEN total_amount ELSE 0 END) AS total_pending,
                    COUNT(*) AS invoice_count
                FROM invoices
                WHERE billing_month = :month";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':month' => $month]);
        $row = $stmt->fetch();
        return [
            'month'           => $month,
            'total_billed'    => (float)($row['total_billed'] ?? 0),
            'total_collected' => (float)($row['total_collected'] ?? 0),
            'total_pending'   => (float)($row['total_pending'] ?? 0),
            'invoice_count'   => (int)($row['invoice_count'] ?? 0)
        ];
    }
}
