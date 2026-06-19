<?php
$host = getenv('CAPTUREISM_DB_HOST') ?: 'localhost';
$dbname = getenv('CAPTUREISM_DB_NAME') ?: 'captureism_db';
$username = getenv('CAPTUREISM_DB_USER') ?: 'root';
$password = getenv('CAPTUREISM_DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed.');
}
?>
