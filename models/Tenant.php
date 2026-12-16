<?php
// ============================================================
// MODEL: TENANT (KHÁCH THUÊ PHÒNG)
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Tenant {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * [FLOW 4 - TÌM KIẾM KHÁCH THUÊ]:
     * Tìm đồng thời trên 3 trường (Họ tên, Số điện thoại, Số CCCD) bằng toán tử LIKE và PDO Prepared Statement.
     */
    public function getAll(string $search = ''): array {
        $sql = "SELECT t.*,
                       u.username,
                       c.id AS active_contract_id,
                       c.room_id,
                       r.room_name
                FROM tenants t
                LEFT JOIN users u ON u.id = t.user_id
                LEFT JOIN contracts c ON c.tenant_id = t.id AND c.status = 'active'
                LEFT JOIN rooms r ON r.id = c.room_id
                WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (t.full_name LIKE :name_search OR t.phone LIKE :phone_search OR t.cccd LIKE :cccd_search)";
            $params[':name_search'] = '%' . $search . '%';
            $params[':phone_search'] = '%' . $search . '%';
            $params[':cccd_search'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAvailableTenants(): array {
        $sql = "SELECT t.id, t.full_name, t.phone, t.cccd
                FROM tenants t
                WHERE t.id NOT IN (
                    SELECT tenant_id FROM contracts WHERE status = 'active'
                )
                ORDER BY t.full_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT t.*, u.username FROM tenants t LEFT JOIN users u ON u.id = t.user_id WHERE t.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getByUserId(int $userId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM tenants WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    /** @return int|false */
    public function create(array $data) {
        $sql = "INSERT INTO tenants (user_id, full_name, phone, email, cccd, gender, date_of_birth, address)
                VALUES (:user_id, :full_name, :phone, :email, :cccd, :gender, :date_of_birth, :address)";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':user_id'       => $data['user_id'] ?? null,
            ':full_name'     => $data['full_name'],
            ':phone'         => $data['phone'],
            ':email'         => $data['email'] ?? null,
            ':cccd'          => $data['cccd'],
            ':gender'        => $data['gender'] ?? 'male',
            ':date_of_birth' => !empty($data['date_of_birth']) ? $data['date_of_birth'] : null,
            ':address'       => $data['address'] ?? null
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE tenants
                SET full_name = :full_name,
                    phone = :phone,
                    email = :email,
                    cccd = :cccd,
                    gender = :gender,
                    date_of_birth = :date_of_birth,
                    address = :address
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'            => $id,
            ':full_name'     => $data['full_name'],
            ':phone'         => $data['phone'],
            ':email'         => $data['email'] ?? null,
            ':cccd'          => $data['cccd'],
            ':gender'        => $data['gender'] ?? 'male',
            ':date_of_birth' => !empty($data['date_of_birth']) ? $data['date_of_birth'] : null,
            ':address'       => $data['address'] ?? null
        ]);
    }

    /**
     * [FLOW 2 - XÓA KHÁCH THUÊ AN TOÀN]: Chặn xóa nếu khách thuê đã có lịch sử ký hợp đồng.
     */
    public function delete(int $id): bool {
        $checkStmt = $this->db->prepare("SELECT COUNT(*) FROM contracts WHERE tenant_id = :id");
        $checkStmt->execute([':id' => $id]);
        if ($checkStmt->fetchColumn() > 0) {
            throw new Exception("Không thể xóa khách thuê đã có hợp đồng liên kết!");
        }

        $stmt = $this->db->prepare("DELETE FROM tenants WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countTotal(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM tenants")->fetchColumn();
    }
}
