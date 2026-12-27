<?php
// Database settings
$host = "localhost";
$user = "root";
$pass = ""; // XAMPP 默认密码为空
$dbname = "cnbs_db";
$charset = "utf8mb4";

// Database connection
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Database connection failed: " .$e->getMessage());
}
