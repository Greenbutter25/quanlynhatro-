<?php
/**
 * config/launcher_helper.php
 * Trợ lý cho CHAY_HE_THONG.bat:
 *   - mode = apache_info : Đọc chính xác cổng Listen & thư mục DocumentRoot thật từ httpd.conf
 *   - mode = check_db    : Khởi tạo CSDL tự động & in ra số lượng phòng
 *   - mode = check_http  : Gọi thử URL Apache xem có thực sự trả về HTTP 200 của dự án không
 */

$mode = $argv[1] ?? '';

if ($mode === 'apache_info') {
    $confFile = $argv[2] ?? '';
    $port = '80';
    $docRoot = '';
    if ($confFile !== '' && is_file($confFile)) {
        $content = (string)file_get_contents($confFile);
        if (preg_match('/^\s*DocumentRoot\s+"?([^"#\r\n]+)"?/mi', $content, $m)) {
            $candidate = str_replace('/', DIRECTORY_SEPARATOR, trim($m[1]));
            if (is_dir($candidate)) {
                $docRoot = $candidate;
            }
        }
        if (preg_match('/^\s*Listen\s+(?:[0-9.]+:)?([0-9]+)/mi', $content, $m2)) {
            $port = $m2[1];
        }
    }
    echo $port . '|' . $docRoot;
    exit(0);
}

if ($mode === 'check_db') {
    require_once __DIR__ . '/database.php';
    $pdo = Database::getInstance()->getConnection();
    $count = (int)$pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
    echo "      - CSDL san sang ({$count} phong tro)." . PHP_EOL;
    exit(0);
}

if ($mode === 'check_http') {
    $url = ($argv[2] ?? '') . 'index.php?page=home';
    $ctx = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout'       => 3
        ]
    ]);
    $body = @file_get_contents($url, false, $ctx);
    $statusLine = $http_response_header[0] ?? '';
    $isOk = ($body !== false)
         && (strpos($statusLine, ' 200 ') !== false)
         && (strpos($body, 'landing-hero') !== false);
    exit($isOk ? 0 : 1);
}
