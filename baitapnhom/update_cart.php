<?php
session_start();

if (!isset($_GET['action'], $_GET['id'])) {
    header("Location: cart.php");
    exit;
}

$id = (int)$_GET['id'];
$action = $_GET['action'];

if (!isset($_SESSION['cart'][$id])) {
    header("Location: cart.php");
    exit;
}

switch ($action) {
    case 'plus':
        $_SESSION['cart'][$id]['SoLuong']++;
        break;

    case 'minus':
        $_SESSION['cart'][$id]['SoLuong']--;
        if ($_SESSION['cart'][$id]['SoLuong'] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
        break;

    case 'remove':
        unset($_SESSION['cart'][$id]);
        break;
}

header("Location: cart.php");
exit;
