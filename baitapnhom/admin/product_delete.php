<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền");
}

$MaSP = (int)$_GET['MaSP'];

$stmt = $conn->prepare("DELETE FROM sanpham WHERE MaSP=?");
$stmt->execute([$MaSP]);

header("Location: index.php");
