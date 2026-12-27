<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // XAMPP 默认密码为空
$dbname = 'cnbs_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>