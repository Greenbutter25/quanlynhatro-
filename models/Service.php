<?php
// ============================================================
// MODEL: SERVICE (DỊCH VỤ NHÀ TRỌ)
// ============================================================

require_once __DIR__ . '/../config/database.php';

class Service {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(bool $onlyActive = false): array {
        $sql = "SELECT * FROM services";
        if ($onlyActive) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY is_metered DESC, id ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getTariffs(): array {
        $stmt = $this->db->query("SELECT service_name, unit_price FROM services WHERE is_metered = 1 AND is_active = 1");
        $rows = $stmt->fetchAll();
        $tariffs = ['electric' => 3500, 'water' => 15000];
        foreach ($rows as $row) {
            if (stripos($row['service_name'], 'điện') !== false || stripos($row['service_name'], 'dien') !== false) {
                $tariffs['electric'] = (float)$row['unit_price'];
            } elseif (stripos($row['service_name'], 'nước') !== false || stripos($row['service_name'], 'nuoc') !== false) {
                $tariffs['water'] = (float)$row['unit_price'];
            }
        }
        return $tariffs;
    }

    public function getFixedServicesTotal(): float {
        $stmt = $this->db->query("SELECT SUM(unit_price) FROM services WHERE is_metered = 0 AND is_active = 1");
        return (float)($stmt->fetchColumn() ?: 0);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE services
                SET service_name = :service_name,
                    unit = :unit,
                    unit_price = :unit_price,
                    is_metered = :is_metered,
                    is_active = :is_active
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'           => $id,
            ':service_name' => $data['service_name'],
            ':unit'         => $data['unit'],
            ':unit_price'   => $data['unit_price'],
            ':is_metered'   => $data['is_metered'] ?? 0,
            ':is_active'    => $data['is_active'] ?? 1
        ]);
    }

    /** @return int|false */
    public function create(array $data) {
        $sql = "INSERT INTO services (service_name, unit, unit_price, is_metered, is_active)
                VALUES (:service_name, :unit, :unit_price, :is_metered, :is_active)";
        $stmt = $this->db->prepare($sql);
        $ok = $stmt->execute([
            ':service_name' => $data['service_name'],
            ':unit'         => $data['unit'],
            ':unit_price'   => $data['unit_price'],
            ':is_metered'   => $data['is_metered'] ?? 0,
            ':is_active'    => $data['is_active'] ?? 1
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM services WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
