<?php
// ============================================================
// MODEL: CONTRACT_SERVICE (ĐĂNG KÝ DỊCH VỤ CỦA KHÁCH THUÊ)
// ============================================================

require_once __DIR__ . '/../config/database.php';

class ContractService {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Lấy toàn bộ danh sách dịch vụ kèm trạng thái khách đã đăng ký hay chưa
     */
    public function getServicesWithStatus(int $contractId): array {
        $sql = "SELECT s.*,
                       CASE WHEN cs.id IS NOT NULL AND cs.status = 'active' THEN 1 ELSE 0 END AS is_subscribed,
                       cs.registered_at
                FROM services s
                LEFT JOIN contract_services cs ON cs.service_id = s.id AND cs.contract_id = :contract_id
                WHERE s.is_active = 1 AND s.is_metered = 0
                ORDER BY s.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':contract_id' => $contractId]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách dịch vụ đang kích hoạt của hợp đồng
     */
    public function getActiveServices(int $contractId): array {
        $sql = "SELECT s.*, cs.registered_at
                FROM contract_services cs
                JOIN services s ON s.id = cs.service_id
                WHERE cs.contract_id = :contract_id AND cs.status = 'active'
                ORDER BY s.service_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':contract_id' => $contractId]);
        return $stmt->fetchAll();
    }

    /**
     * Đăng ký dịch vụ cho hợp đồng
     */
    public function subscribe(int $contractId, int $serviceId): bool {
        $sql = "INSERT INTO contract_services (contract_id, service_id, status, registered_at)
                VALUES (:contract_id, :service_id, 'active', NOW())
                ON DUPLICATE KEY UPDATE status = 'active', registered_at = NOW()";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':contract_id' => $contractId,
            ':service_id'  => $serviceId
        ]);
    }

    /**
     * Hủy dịch vụ đã đăng ký
     */
    public function unsubscribe(int $contractId, int $serviceId): bool {
        $sql = "DELETE FROM contract_services WHERE contract_id = :contract_id AND service_id = :service_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':contract_id' => $contractId,
            ':service_id'  => $serviceId
        ]);
    }

    /**
     * Tính tổng tiền các dịch vụ đăng ký hàng tháng của hợp đồng
     */
    public function getMonthlyTotal(int $contractId): float {
        $sql = "SELECT COALESCE(SUM(s.unit_price), 0) AS total
                FROM contract_services cs
                JOIN services s ON s.id = cs.service_id
                WHERE cs.contract_id = :contract_id AND cs.status = 'active'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':contract_id' => $contractId]);
        return (float)$stmt->fetchColumn();
    }
}
