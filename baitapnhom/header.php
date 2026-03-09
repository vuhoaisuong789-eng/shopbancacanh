<?php 
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Shop Lóc Cảnh</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.logo-img{
    height: 70px;
}

/* HIỆU ỨNG CHỮ SHOP */
.wave-container {
    position: relative;
    display: inline-block;
}

.wave-text {
    font-weight: bold;
    color: #00ffff;
    letter-spacing: 3px;
    animation: wave 2s infinite ease-in-out;
    text-shadow: 0 0 8px #00ffff, 0 0 15px #00e5ff;
    font-size: 1.3rem;
}

@keyframes wave {
    0% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
    100% { transform: translateY(0); }
}

/* Bong bóng */
.bubble {
    position: absolute;
    bottom: 0;
    width: 6px;
    height: 6px;
    background: rgba(0,255,255,0.8);
    border-radius: 50%;
    animation: bubbleUp 3s infinite ease-in;
}

.bubble:nth-child(2){ left:15%; }
.bubble:nth-child(3){ left:45%; animation-delay:1s }
.bubble:nth-child(4){ left:75%; animation-delay:2s }

@keyframes bubbleUp {
    from { transform: translateY(0); opacity:1; }
    to   { transform: translateY(-35px); opacity:0; }
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">

<!-- LOGO -->
<a class="navbar-brand d-flex align-items-center" href="index.php">
    <img src="images/logo.png" class="logo-img me-2">
    <span class="wave-container">
        <span class="wave-text">SHOP LÓC CẢNH</span>
        <span class="bubble"></span>
        <span class="bubble"></span>
        <span class="bubble"></span>
    </span>
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
    <span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto align-items-center">

<!-- GIỚI THIỆU -->
<li class="nav-item">
    <a class="nav-link" href="about.php">ℹ Giới thiệu</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="product.php">🐟 Sản phẩm</a>
</li>

<!-- GIỎ HÀNG -->
<li class="nav-item">
    <a class="nav-link" href="cart.php">🛒 Giỏ hàng</a>
</li>

<?php if (isset($_SESSION['user'])): ?>

    <!-- TÊN USER -->
    <li class="nav-item">
        <span class="nav-link text-warning fw-bold">
            <?= htmlspecialchars($_SESSION['user']['HoTen']) ?>
        </span>
    </li>

    <!-- ADMIN -->
    <?php if ($_SESSION['user']['VaiTro'] == 'admin'): ?>

    <!-- CÔNG CỤ -->
    <li class="nav-item ms-2">
        <a class="btn btn-warning btn-sm fw-bold" href="admin.php">
            🛠 Công cụ
        </a>
    </li>

    <!-- QUẢN LÝ TÀI KHOẢN -->
    <li class="nav-item ms-2">
        <a class="btn btn-outline-warning btn-sm fw-bold" href="users.php">
            👥 Quản lý tài khoản đã đăng ký
        </a>
    </li>

    <?php endif; ?>

    <!-- ĐĂNG XUẤT -->
    <li class="nav-item ms-2">
        <a class="nav-link" href="logout.php">Đăng xuất</a>
    </li>

<?php else: ?>

    <li class="nav-item">
        <a class="nav-link" href="login.php">Đăng nhập</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="register.php">Đăng ký</a>
    </li>

<?php endif; ?>

</ul>
</div>
</div>
</nav>

<div class="container mt-4">