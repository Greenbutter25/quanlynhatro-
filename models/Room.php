<?php
// ============================================================
// MODEL: ROOM (PHÒNG TRỌ)
// Truy vấn dữ liệu bảng rooms bằng PDO Prepared Statements
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Room {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Lấy danh sách phòng kết hợp thông tin khách đang thuê, hỗ trợ lọc động theo trạng thái, tầng và từ khóa.
     */
    public function getAll(array $filters = []): array {
        $sql = "SELECT r.*,
                       c.id AS active_contract_id,
                       t.full_name AS tenant_name,
                       t.phone AS tenant_phone
                FROM rooms r
                LEFT JOIN contracts c ON c.room_id = r.id AND c.status = 'active'
                LEFT JOIN tenants t ON t.id = c.tenant_id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND r.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['floor'])) {
            $sql .= " AND r.floor = :floor";
            $params[':floor'] = (int)$filters['floor'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (r.room_name LIKE :room_search OR r.description LIKE :description_search)";
            $params[':room_search'] = '%' . $filters['search'] . '%';
            $params[':description_search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY r.floor ASC, r.room_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy thông tin chi tiết 1 phòng theo ID.
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM rooms WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getAvailableRooms(): array {
        $stmt = $this->db->prepare("SELECT id, room_name, price, floor, area, image, description, max_tenants
                                    FROM rooms
                                    WHERE status = 'available'
                                    ORDER BY floor ASC, room_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Thêm phòng mới vào CSDL (gán ảnh mặc định nếu chưa nhập đường dẫn ảnh).
     * @return int|false
     */
    public function create(array $data) {
        $defaultImg = 'assets/images/rooms/placeholder.jpg';
        $sql = "INSERT INTO rooms (room_name, floor, area, price, status, description, image, max_tenants)
                VALUES (:room_name, :floor, :area, :price, :status, :description, :image, :max_tenants)";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':room_name'   => $data['room_name'],
            ':floor'       => $data['floor'] ?? 1,
            ':area'        => $data['area'] ?? 20,
            ':price'       => $data['price'],
            ':status'      => $data['status'] ?? 'available',
            ':description' => $data['description'] ?? null,
            ':image'       => !empty($data['image']) ? $data['image'] : $defaultImg,
            ':max_tenants' => $data['max_tenants'] ?? 2
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    /**
     * Cập nhật thông tin phòng theo ID.
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE rooms
                SET room_name = :room_name,
                    floor = :floor,
                    area = :area,
                    price = :price,
                    status = :status,
                    description = :description,
                    image = :image,
                    max_tenants = :max_tenants
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'          => $id,
            ':room_name'   => $data['room_name'],
            ':floor'       => $data['floor'],
            ':area'        => $data['area'],
            ':price'       => $data['price'],
            ':status'      => $data['status'],
            ':description' => $data['description'] ?? null,
            ':image'       => $data['image'] ?? null,
            ':max_tenants' => $data['max_tenants'] ?? 2
        ]);
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE rooms SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    /**
     * Xóa phòng theo ID; từ chối xóa nếu phòng đã có lịch sử hợp đồng để bảo toàn dữ liệu.
     */
    public function delete(int $id): bool {
        $checkStmt = $this->db->prepare("SELECT COUNT(*) FROM contracts WHERE room_id = :id");
        $checkStmt->execute([':id' => $id]);
        if ($checkStmt->fetchColumn() > 0) {
            throw new Exception("Không thể xóa phòng đã có lịch sử hợp đồng!");
        }

        $stmt = $this->db->prepare("DELETE FROM rooms WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getCountsByStatus(): array {
        $stmt = $this->db->query("SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) AS available,
            SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) AS occupied,
            SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END) AS maintenance
            FROM rooms");
        return $stmt->fetch() ?: ['total' => 0, 'available' => 0, 'occupied' => 0, 'maintenance' => 0];
    }
}
