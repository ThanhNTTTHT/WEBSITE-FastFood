<?php
// Khởi tạo CSRF token nếu chưa tồn tại
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$config = [
    'dbhost' => 'localhost',
    'dbname' => 'burgerttt',
    'dbuser' => 'root',
    'dbpass' => ''
];

// Tạo kết nối PDO
try {
    $dsn = "mysql:host={$config['dbhost']};dbname={$config['dbname']};charset=utf8mb4";
    $PDO = new PDO($dsn, $config['dbuser'], $config['dbpass']);
    $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}


