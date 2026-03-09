<?php
session_start();
require 'config.php';
require 'header.php';

/* chỉ admin */
if ($_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền");
}

/* lấy user + tổng đơn + tổng tiền */
$sql = "
SELECT 
NguoiDung.*,

COUNT(donhang.MaDH) AS TongDon,

IFNULL(SUM(donhang.TongTien),0) AS TongTien

FROM NguoiDung

LEFT JOIN donhang 
ON NguoiDung.MaND = donhang.MaND

GROUP BY NguoiDung.MaND
";

$stmt = $conn->query($sql);
?>

<h3 class="text-info fw-bold mb-3">
👥 Quản lý tài khoản đã đăng ký
</h3>

<a href="admin.php" class="btn btn-secondary mb-3">
⬅ Quay lại Admin
</a>

<div class="card shadow bg-dark text-light">
<div class="card-body p-0">

<table class="table table-dark table-striped text-center mb-0">

<tr>
<th>ID</th>
<th>Email</th>
<th>Mật khẩu</th>
<th>Vai trò</th>
<th>Tổng đơn</th>
<th>Tổng tiền mua</th>
</tr>

<?php while($row=$stmt->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

<td>
<?= $row['MaND'] ?>
</td>

<td>
<?= htmlspecialchars($row['Email']) ?>
</td>

<td>
<?= htmlspecialchars($row['MatKhau']) ?>
</td>

<td>

<?php if($row['VaiTro']=="admin"): ?>

<span class="badge bg-danger">Admin</span>

<?php else: ?>

<span class="badge bg-success">User</span>

<?php endif; ?>

</td>

<td>
<?= $row['TongDon'] ?>
</td>

<td class="text-warning fw-bold">
<?= number_format($row['TongTien']) ?> đ
</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>

<?php require 'footer.php'; ?>