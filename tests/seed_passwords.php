<?php
// Test documented demo passwords against hashes shipped in a fresh database import.
$sql = file_get_contents(__DIR__ . '/../database/schema.sql');
$accounts = ['admin' => 'admin123', 'tenant1' => '123456', 'tenant2' => '123456', 'tenant3' => '123456', 'tenant4' => '123456', 'tenant5' => '123456'];
$errors = [];
foreach ($accounts as $username => $password) {
    $pattern = '~\(\d+,\s*\x27' . preg_quote($username, '~') . '\x27,\s*\x27([^\x27]+)\x27~';
    if (!preg_match($pattern, $sql, $match) || !password_verify($password, $match[1])) {
        $errors[] = "SQL seed login does not match documented password: $username";
    }
}
if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}
echo 'All six SQL seed accounts verify against documented passwords.' . PHP_EOL;
