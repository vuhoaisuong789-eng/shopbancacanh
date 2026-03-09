<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền truy cập");
}

require 'config.php';
require 'header.php';

$sql = "
SELECT dh.MaDH, nd.HoTen, dh.TongTien, dh.TrangThai, dh.NgayDat
FROM DonHang dh
JOIN NguoiDung nd ON dh.MaND = nd.MaND
ORDER BY dh.MaDH DESC
";
$stmt = $conn->query($sql);
?>

<h3>👑 Quản lý đơn hàng</h3>
<div style="margin-bottom:15px;">
    <a href="admin.php" class="btn btn-primary btn-sm">🧾 Đơn hàng</a>
    <a href="sanpham_list.php" class="btn btn-warning btn-sm">📦 Sản phẩm</a>
    <a href="logout.php" class="btn btn-danger btn-sm">🚪 Đăng xuất</a>
</div>

<table class="table table-striped">
<tr>
    <th>Mã</th>
    <th>Khách hàng</th>
    <th>Tổng tiền</th>
    <th>Trạng thái</th>
    <th>Ngày đặt</th>
    <th>In</th>
</tr>

<?php while ($row = $stmt->fetch()): ?>
    <tr>
    <td><?= $row['MaDH'] ?></td>
    <td><?= $row['HoTen'] ?></td>
    <td><?= number_format($row['TongTien']) ?></td>
    <td>
<form method="post" action="update_order_status.php">
    <input type="hidden" name="MaDH" value="<?= $row['MaDH'] ?>">
    <select name="TrangThai" onchange="this.form.submit()">
        <?php
        $tt = ['Chờ xử lý','Đã xác nhận','Đang giao','Hoàn thành','Đã hủy'];
        foreach ($tt as $s) {
            echo "<option ".($row['TrangThai']==$s?'selected':'').">$s</option>";
        }
        ?>
    </select>
</form>
</td>

    <td><?= $row['NgayDat'] ?></td>
    <td>
        <a href="invoice.php?MaDH=<?= $row['MaDH'] ?>"
           class="btn btn-sm btn-success"
           target="_blank">
           In
        </a>
    </td>
</tr>

<?php endwhile; ?>
</table>

<?php require 'footer.php'; ?>
