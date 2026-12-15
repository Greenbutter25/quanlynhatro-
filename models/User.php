<?php
// ============================================================
// MODEL: USER (TÀI KHOẢN NGƯỜI DÙNG)
// ============================================================

require_once __DIR__ . '/../config/database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function authenticate(string $username, string $password): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username AND is_active = 1 LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        return null;
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, username, full_name, role, email, phone, is_active, created_at FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT id, username, role FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch() ?: null;
    }

    /** @return int|false */
    public function create(string $username, string $password, string $fullName, string $role = 'tenant', ?string $email = null, ?string $phone = null) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, password, full_name, role, email, phone)
             VALUES (:username, :password, :full_name, :role, :email, :phone)"
        );
        $ok = $stmt->execute([
            ':username'  => $username,
            ':password'  => $hash,
            ':full_name' => $fullName,
            ':role'      => $role,
            ':email'     => $email,
            ':phone'     => $phone
        ]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }

    public function changePassword(int $userId, string $oldPassword, string $newPassword): bool {
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = :id");
        $stmt->execute([':id' => $userId]);
        $current = $stmt->fetch();

        if (!$current || !password_verify($oldPassword, $current['password'])) {
            return false;
        }

        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $updateStmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $updateStmt->execute([':password' => $newHash, ':id' => $userId]);
    }
}
