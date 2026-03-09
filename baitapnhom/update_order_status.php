<?php
session_start();
require 'config.php';

if ($_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền");
}

$MaDH = $_POST['MaDH'];
$TrangThai = $_POST['TrangThai'];

$conn->prepare(
    "UPDATE donhang SET TrangThai=? WHERE MaDH=?"
)->execute([$TrangThai, $MaDH]);

header("Location: admin.php");
