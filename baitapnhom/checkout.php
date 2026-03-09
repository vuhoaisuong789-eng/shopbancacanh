<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) die("Giỏ hàng trống");

$total = 0;
foreach ($cart as $item) {
    $total += $item['GiaBan'] * $item['SoLuong'];
}

/* Tạo đơn hàng */
$stmt = $conn->prepare("
INSERT INTO DonHang (MaND, TongTien, TrangThai)
VALUES (?, ?, 'Chờ xử lý')
");
$stmt->execute([$_SESSION['user']['MaND'], $total]);
$MaDH = $conn->lastInsertId();

/* Chi tiết đơn */
$stmtCT = $conn->prepare("
INSERT INTO ChiTietDonHang (MaDH, MaSP, SoLuong, DonGia)
VALUES (?, ?, ?, ?)
");

foreach ($cart as $MaSP => $item) {
    $stmtCT->execute([
        $MaDH,
        $MaSP,
        $item['SoLuong'],
        $item['GiaBan']
    ]);
}

unset($_SESSION['cart']);
require 'header.php';
?>

<div class="row justify-content-center mt-5">
<div class="col-md-6">

<div class="card shadow text-center">
<div class="card-body">

<div class="mb-3">
    <span class="text-success" style="font-size:60px;">✔</span>
</div>

<h3 class="text-success">Đặt hàng thành công!</h3>

<p class="mt-3">
Cảm ơn bạn đã mua hàng tại <strong>Shop Lóc Cảnh</strong>
</p>

<p>
Mã đơn hàng của bạn là:
<br>
<span class="badge bg-dark fs-5">#<?= $MaDH ?></span>
</p>

<div class="d-grid gap-2 mt-4">
    <a href="invoice.php?MaDH=<?= $MaDH ?>" 
       target="_blank"
       class="btn btn-success">
       🧾 Xem / In hóa đơn
    </a>

    <a href="index.php" class="btn btn-outline-secondary">
       ⬅ Tiếp tục mua sắm
    </a>
</div>

</div>
</div>

</div>
</div>

<?php
require 'footer.php';

