<?php
session_start();
require 'config.php';

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT MaSP, TenSP, GiaBan FROM SanPham WHERE MaSP=?");
$stmt->execute([$id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sp) die("Sản phẩm không tồn tại");

$_SESSION['cart'][$id]['TenSP']   = $sp['TenSP'];
$_SESSION['cart'][$id]['GiaBan'] = $sp['GiaBan'];
$_SESSION['cart'][$id]['SoLuong'] =
    ($_SESSION['cart'][$id]['SoLuong'] ?? 0) + 1;

header("Location: cart.php");
