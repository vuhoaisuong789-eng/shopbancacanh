<?php
$host = "localhost";
$db   = "quanlybancacanh"; // ✅ đúng tên DB của bạn
$user = "root";
$pass = "";

$conn = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8mb4",
    $user,
    $pass
);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
