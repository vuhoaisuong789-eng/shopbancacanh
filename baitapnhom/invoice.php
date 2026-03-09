<?php
session_start();
require 'config.php';

/* ====== KIỂM TRA ĐĂNG NHẬP ====== */
if (!isset($_SESSION['user'])) {
    die("Chưa đăng nhập");
}

/* ====== KIỂM TRA MÃ ĐƠN ====== */
if (!isset($_GET['MaDH'])) {
    die("Thiếu mã đơn hàng");
}

$MaDH = (int)$_GET['MaDH'];

/* ====== LẤY THÔNG TIN ĐƠN HÀNG ====== */
$sqlDH = "
SELECT dh.*, nd.HoTen, nd.Email, nd.DienThoai, nd.DiaChi
FROM DonHang dh
JOIN NguoiDung nd ON dh.MaND = nd.MaND
WHERE dh.MaDH = ?
";
$stmt = $conn->prepare($sqlDH);
$stmt->execute([$MaDH]);
$donhang = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$donhang) {
    die("Đơn hàng không tồn tại");
}

/* ====== PHÂN QUYỀN ======
- Admin: xem tất cả
- User: chỉ xem đơn của chính mình
*/
if ($_SESSION['user']['VaiTro'] != 'admin') {
    if ($donhang['MaND'] != $_SESSION['user']['MaND']) {
        die("Không có quyền truy cập");
    }
}

/* ====== CHI TIẾT ĐƠN ====== */
$sqlCT = "
SELECT sp.TenSP, ctdh.SoLuong, ctdh.DonGia
FROM ChiTietDonHang ctdh
JOIN SanPham sp ON ctdh.MaSP = sp.MaSP
WHERE ctdh.MaDH = ?
";
$stmtCT = $conn->prepare($sqlCT);
$stmtCT->execute([$MaDH]);
$chitiet = $stmtCT->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Hóa đơn #<?= $MaDH ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
@media print {
    .no-print { display: none; }
}
</style>
</head>

<body class="bg-light">

<div class="container mt-4">
<div class="card shadow">
<div class="card-body">

<h3 class="text-center mb-4">🧾 HÓA ĐƠN BÁN CÁ CẢNH</h3>

<div class="row mb-3">
    <div class="col-md-6">
        <strong>Khách hàng:</strong> <?= $donhang['HoTen'] ?><br>
        <strong>Email:</strong> <?= $donhang['Email'] ?><br>
        <strong>Điện thoại:</strong> <?= $donhang['DienThoai'] ?><br>
        <strong>Địa chỉ:</strong> <?= $donhang['DiaChi'] ?>
    </div>

    <div class="col-md-6 text-end">
        <strong>Mã hóa đơn:</strong> #<?= $donhang['MaDH'] ?><br>
        <strong>Ngày đặt:</strong> <?= $donhang['NgayDat'] ?><br>
        <strong>Trạng thái:</strong> <?= $donhang['TrangThai'] ?>
    </div>
</div>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Sản phẩm</th>
    <th>Số lượng</th>
    <th>Đơn giá</th>
    <th>Thành tiền</th>
</tr>
</thead>
<tbody>

<?php
$i = 1;
foreach ($chitiet as $ct):
    $tt = $ct['SoLuong'] * $ct['DonGia'];
?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= $ct['TenSP'] ?></td>
    <td><?= $ct['SoLuong'] ?></td>
    <td><?= number_format($ct['DonGia']) ?> VND</td>
    <td><?= number_format($tt) ?> VND</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

<h5 class="text-end">
Tổng tiền:
<span class="text-danger fw-bold">
<?= number_format($donhang['TongTien']) ?> VND
</span>
</h5>

<div class="text-center mt-4 no-print">
    <button onclick="window.print()" class="btn btn-primary">
        🖨 In hóa đơn
    </button>

    <?php if ($_SESSION['user']['VaiTro'] == 'admin'): ?>
        <a href="admin.php" class="btn btn-secondary">
            ⬅ Quay lại quản lý
        </a>
    <?php else: ?>
        <a href="index.php" class="btn btn-secondary">
            ⬅ Quay lại trang chủ
        </a>
    <?php endif; ?>
</div>

</div>
</div>
</div>

</body>
</html>
