<?php
session_start();
include 'config.php';

/* kiểm tra quyền admin */
if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền truy cập");
}

/* kiểm tra id */
if (!isset($_GET['id'])) {
    die("Thiếu ID sản phẩm");
}

$id = (int)$_GET['id'];

/* xóa sản phẩm */
$sql = "DELETE FROM sanpham WHERE MaSP = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: sanpham_list.php");
exit;
