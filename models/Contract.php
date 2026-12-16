<?php
// ============================================================
// MODEL: CONTRACT (HỢP ĐỒNG THUÊ PHÒNG)
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Room.php';
require_once __DIR__ . '/User.php';

class Contract {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(array $filters = []): array {
        $sql = "SELECT c.*,
                       t.full_name AS tenant_name,
                       t.phone AS tenant_phone,
                       t.cccd AS tenant_cccd,
                       r.room_name,
                       r.floor,
                       r.image AS room_image
                FROM contracts c
                JOIN tenants t ON t.id = c.tenant_id
                JOIN rooms r ON r.id = c.room_id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND c.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (t.full_name LIKE :tenant_search OR r.room_name LIKE :room_search)";
            $params[':tenant_search'] = '%' . $filters['search'] . '%';
            $params[':room_search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getActiveContracts(): array {
        $sql = "SELECT c.id, c.room_id, c.rent_price, r.room_name, t.full_name AS tenant_name
                FROM contracts c
                JOIN rooms r ON r.id = c.room_id
                JOIN tenants t ON t.id = c.tenant_id
                WHERE c.status = 'active'
                ORDER BY r.room_name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $sql = "SELECT c.*,
                       t.full_name AS tenant_name,
                       t.phone AS tenant_phone,
                       t.email AS tenant_email,
                       t.cccd AS tenant_cccd,
                       t.address AS tenant_address,
                       r.room_name,
                       r.floor,
                       r.area,
                       r.image AS room_image
                FROM contracts c
                JOIN tenants t ON t.id = c.tenant_id
                JOIN rooms r ON r.id = c.room_id
                WHERE c.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getActiveByTenantId(int $tenantId): ?array {
        $sql = "SELECT c.*,
                       r.room_name,
                       r.floor,
                       r.area,
                       r.image AS room_image,
                       r.description AS room_description
                FROM contracts c
                JOIN rooms r ON r.id = c.room_id
                WHERE c.tenant_id = :tenant_id AND c.status = 'active'
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':tenant_id' => $tenantId]);
        return $stmt->fetch() ?: null;
    }

    /**
     * [NGHIỆP VỤ ĐẶC BIỆT - KÝ HỢP ĐỒNG TRONG TRANSACTION]:
     * Gom 3 thao tác vào chung 1 giao dịch nguyên tử (ACID Transaction / Savepoint):
     *   1. Khóa dòng (SELECT ... FOR UPDATE) kiểm tra phòng đang trống & khách chưa có hợp đồng active.
     *   2. Tạo bản ghi hợp đồng mới trong bảng `contracts`.
     *   3. Tự động chuyển trạng thái phòng sang 'occupied' (Đang thuê) + Tùy chọn tạo & liên kết tài khoản đăng nhập cho khách.
     * -> Nếu bất kỳ bước nào lỗi, toàn bộ giao dịch tự động ROLLBACK để không bao giờ bị lệch dữ liệu!
     * @return int|false
     */
    public function create(array $data) {
        if (empty($data['signed_confirmed'])) {
            throw new InvalidArgumentException('Chỉ lập hợp đồng sau khi đã xác nhận ký.');
        }
        $nested = $this->db->inTransaction();
        if ($nested) {
            $this->db->exec('SAVEPOINT create_contract');
        } else {
            $this->db->beginTransaction();
        }
        try {
            $tenant = $this->db->prepare("SELECT id, full_name, email, phone, user_id FROM tenants WHERE id = :id FOR UPDATE");
            $tenant->execute([':id' => $data['tenant_id']]);
            $tenantRow = $tenant->fetch();
            $room = $this->db->prepare("SELECT status FROM rooms WHERE id = :id FOR UPDATE");
            $room->execute([':id' => $data['room_id']]);
            $roomRow = $room->fetch();
            if (!$tenantRow || !$roomRow || $roomRow['status'] !== 'available') {
                throw new RuntimeException('Khách hoặc phòng không hợp lệ, hoặc phòng không còn trống.');
            }
            $activeTenant = $this->db->prepare("SELECT COUNT(*) FROM contracts WHERE tenant_id = :tenant_id AND status = 'active'");
            $activeTenant->execute([':tenant_id' => $data['tenant_id']]);
            if ($activeTenant->fetchColumn()) {
                throw new RuntimeException('Khách đã có hợp đồng đang hoạt động.');
            }
            $activeRoom = $this->db->prepare("SELECT COUNT(*) FROM contracts WHERE room_id = :room_id AND status = 'active'");
            $activeRoom->execute([':room_id' => $data['room_id']]);
            if ($activeRoom->fetchColumn()) {
                throw new RuntimeException('Phòng đã có hợp đồng đang hoạt động.');
            }
            $username = trim((string)($data['account_username'] ?? ''));
            $password = (string)($data['account_password'] ?? '');
            if (($username === '') !== ($password === '') || ($username !== '' && strlen($password) < 6)) {
                throw new InvalidArgumentException('Thông tin tài khoản không hợp lệ.');
            }
            if ($username !== '' && $tenantRow['user_id'] !== null) {
                throw new RuntimeException('Khách đã có tài khoản đăng nhập.');
            }
            if ($username !== '' && (new User())->getByUsername($username)) {
                throw new RuntimeException('Tên đăng nhập đã tồn tại.');
            }
            $sql = "INSERT INTO contracts (tenant_id, room_id, start_date, end_date, deposit, rent_price, status, note)
                    VALUES (:tenant_id, :room_id, :start_date, :end_date, :deposit, :rent_price, 'active', :note)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':tenant_id'  => $data['tenant_id'],
                ':room_id'    => $data['room_id'],
                ':start_date' => $data['start_date'],
                ':end_date'   => !empty($data['end_date']) ? $data['end_date'] : null,
                ':deposit'    => $data['deposit'] ?? 0,
                ':rent_price' => $data['rent_price'],
                ':note'       => $data['note'] ?? null
            ]);
            $contractId = (int)$this->db->lastInsertId();

            $roomModel = new Room();
            $roomModel->updateStatus($data['room_id'], 'occupied');

            if ($username !== '') {
                $userId = (new User())->create($username, $password, $tenantRow['full_name'], 'tenant', $tenantRow['email'], $tenantRow['phone']);
                $link = $this->db->prepare('UPDATE tenants SET user_id = :user_id WHERE id = :tenant_id AND user_id IS NULL');
                $link->execute([':user_id' => $userId, ':tenant_id' => $data['tenant_id']]);
                if ($link->rowCount() !== 1) {
                    throw new RuntimeException('Không thể liên kết tài khoản cho khách thuê.');
                }
            }

            if ($nested) {
                $this->db->exec('RELEASE SAVEPOINT create_contract');
            } else {
                $this->db->commit();
            }
            return $contractId;
        } catch (Throwable $e) {
            if ($nested) {
                $this->db->exec('ROLLBACK TO SAVEPOINT create_contract');
            } else {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * [NGHIỆP VỤ TRẢ PHÒNG / THANH LÝ HỢP ĐỒNG]:
     * Dùng Transaction đồng bộ 2 việc cùng lúc: Đổi hợp đồng sang 'terminated' và trả phòng về 'available' (Trống).
     */
    public function terminate(int $id): bool {
        $contract = $this->getById($id);
        if (!$contract) {
            throw new Exception("Hợp đồng không tồn tại");
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE contracts SET status = 'terminated' WHERE id = :id");
            $stmt->execute([':id' => $id]);

            $roomModel = new Room();
            $roomModel->updateStatus($contract['room_id'], 'available');

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function countActive(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM contracts WHERE status = 'active'")->fetchColumn();
    }
}
