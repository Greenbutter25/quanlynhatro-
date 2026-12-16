<?php
// ============================================================
// KẾT NỐI DATABASE QUA PDO (SINGLETON + AUTO-SETUP ZERO-CONFIG)
// Tự động dò cổng MySQL (3306 / 3307 / 3308) và tự khởi tạo
// CSDL + dữ liệu mẫu từ database/schema.sql khi chạy lần đầu!
// ============================================================

require_once __DIR__ . '/constants.php';

class Database {
    private static ?Database $instance = null;
    private ?PDO $conn = null;

    private function __construct() {
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 2,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ];

        $ports = array_values(array_unique([DB_PORT, '3306', '3307', '3308']));
        $lastError = null;

        foreach ($ports as $port) {
            try {
                $this->conn = $this->connectOrBootstrap(DB_HOST, (string)$port, DB_NAME, DB_USER, DB_PASS, $options);
                return;
            } catch (PDOException $e) {
                $lastError = $e;
                // Nếu lỗi từ chối kết nối (sai cổng / MySQL chưa chạy trên cổng này) thì thử cổng kế tiếp
                $code = (int)$e->getCode();
                if ($code === 2002 || strpos($e->getMessage(), '2002') !== false) {
                    continue;
                }
                break;
            }
        }

        $this->renderConnectionError($lastError ? $lastError->getMessage() : 'Không thể kết nối tới MySQL.');
    }

    private function connectOrBootstrap(string $host, string $port, string $dbName, string $user, string $pass, array $options): PDO {
        $dbDsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";

        try {
            $pdo = new PDO($dbDsn, $user, $pass, $options);
            // Kiểm tra xem bảng cốt lõi đã tồn tại chưa (trường hợp ai đó tạo DB rỗng chưa import bảng)
            $hasUsers = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
            if (!$hasUsers) {
                $this->importSchema($pdo);
            }
            return $pdo;
        } catch (PDOException $e) {
            // Mã lỗi 1049: Unknown database -> Tự động tạo DB và nạp schema.sql
            $isUnknownDb = ((int)$e->getCode() === 1049) || (strpos($e->getMessage(), '1049') !== false) || (stripos($e->getMessage(), 'Unknown database') !== false);
            if (!$isUnknownDb) {
                throw $e;
            }

            $serverDsn = "mysql:host={$host};port={$port};charset=utf8mb4";
            $serverPdo = new PDO($serverDsn, $user, $pass, $options);
            $safeDb = str_replace('`', '``', $dbName);
            $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $serverPdo = null;

            $pdo = new PDO($dbDsn, $user, $pass, $options);
            $this->importSchema($pdo);
            return $pdo;
        }
    }

    private function importSchema(PDO $pdo): void {
        $schemaFile = dirname(__DIR__) . '/database/schema.sql';
        if (!is_file($schemaFile)) {
            throw new PDOException('Không tìm thấy tệp khởi tạo database/schema.sql');
        }

        $sql = (string)file_get_contents($schemaFile);
        // Loại bỏ dòng comment bắt đầu bằng --
        $lines = preg_split('/\R/', $sql) ?: [];
        $cleaned = [];
        foreach ($lines as $line) {
            $trimmed = ltrim($line);
            if ($trimmed === '' || strpos($trimmed, '--') === 0) {
                continue;
            }
            $cleaned[] = $line;
        }

        // Tách và chạy từng câu lệnh SQL an toàn với PDO (kể cả khi tắt emulate prepares)
        $statements = preg_split('/;\s*(?:\R|$)/', implode("\n", $cleaned)) ?: [];
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '' || preg_match('/^(CREATE\s+DATABASE|USE)\b/i', $stmt)) {
                continue;
            }
            $pdo->exec($stmt);
        }
    }

    private function renderConnectionError(string $errorMsg): void {
        $isJsonRequest = isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false;
        $isAjaxScript = isset($_SERVER['SCRIPT_NAME']) && strpos(str_replace('\\', '/', $_SERVER['SCRIPT_NAME']), '/ajax/') !== false;

        if ($isJsonRequest || $isAjaxScript) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi kết nối CSDL: ' . $errorMsg
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        die('<div style="font-family: system-ui, Arial, sans-serif; max-width: 640px; padding: 24px; background: #fee2e2; color: #991b1b; border-radius: 12px; margin: 40px auto; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">' .
            '<h3 style="margin-top:0;">Chưa kết nối được MySQL!</h3>' .
            '<p><code>' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') . '</code></p>' .
            '<p style="margin-bottom:0;">Bạn chỉ cần mở <strong>XAMPP Control Panel</strong> và bấm <strong>Start</strong> ở dòng <strong>MySQL</strong>, sau đó tải lại trang này — hệ thống sẽ <strong>tự động tạo CSDL và nạp dữ liệu mẫu</strong>!</p>' .
            '</div>');
    }

    /**
     * Singleton Pattern: Đảm bảo trong suốt 1 vòng đời HTTP Request chỉ mở
     * duy nhất 1 kết nối PDO tới MySQL, tiết kiệm tài nguyên máy chủ.
     */
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): ?PDO {
        return $this->conn;
    }

    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
