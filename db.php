<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'admission_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
