<?php
require 'header.php';

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
?>

<h3>🛒 Giỏ hàng</h3>

<?php if (!$cart): ?>

<div class="alert alert-warning">Giỏ hàng trống</div>

<?php else: ?>

<table class="table table-bordered">
<tr>
    <th>Sản phẩm</th>
    <th>Số lượng</th>
    <th>Giá</th>
    <th>Thành tiền</th>
    <th>Xóa</th>
</tr>

<?php foreach ($cart as $MaSP => $item):
    $tt = $item['GiaBan'] * $item['SoLuong'];
    $total += $tt;
?>
<tr>
    <td><?= htmlspecialchars($item['TenSP']) ?></td>

    <td class="text-center">
        <a href="update_cart.php?action=minus&id=<?= $MaSP ?>"
           class="btn btn-sm btn-outline-secondary">−</a>

        <span class="mx-2"><?= $item['SoLuong'] ?></span>

        <a href="update_cart.php?action=plus&id=<?= $MaSP ?>"
           class="btn btn-sm btn-outline-secondary">+</a>
    </td>

    <td><?= number_format($item['GiaBan']) ?></td>
    <td><?= number_format($tt) ?></td>

    <td class="text-center">
        <a href="update_cart.php?action=remove&id=<?= $MaSP ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Xóa sản phẩm này?')">
           ❌
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<h5>
    Tổng tiền:
    <span class="text-danger"><?= number_format($total) ?> VND</span>
</h5>

<a href="checkout.php" class="btn btn-primary">Đặt hàng</a>

<?php endif; ?>

<?php require 'footer.php'; ?>
