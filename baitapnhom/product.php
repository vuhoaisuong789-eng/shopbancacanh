<?php
require 'config.php';
require 'header.php';

/* ==============================
   TRƯỜNG HỢP 1: DANH SÁCH SẢN PHẨM
================================ */
if (!isset($_GET['id'])) {

    /* LẤY DANH MỤC */
    $dsLoai = $conn->query("
        SELECT * FROM loaisanpham ORDER BY TenLoai
    ")->fetchAll(PDO::FETCH_ASSOC);

    /* NHẬN THAM SỐ */
    $maLoai = isset($_GET['loai']) ? (int)$_GET['loai'] : 0;
    $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

    /* SQL SẢN PHẨM */
    $sql = "
        SELECT sp.*, lsp.TenLoai
        FROM sanpham sp
        JOIN loaisanpham lsp ON sp.MaLoai = lsp.MaLoai
        WHERE 1
    ";
    $params = [];

    if ($maLoai > 0) {
        $sql .= " AND sp.MaLoai = ?";
        $params[] = $maLoai;
    }

    if ($keyword !== '') {
        $sql .= " AND sp.TenSP LIKE ?";
        $params[] = "%$keyword%";
    }

    $sql .= " ORDER BY sp.MaSP DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $dsSP = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="container mt-4">

    <h3 class="text-info fw-bold mb-4 text-center">
        🐟 TẤT CẢ SẢN PHẨM
    </h3>

    <!-- ====== THANH LỌC + TÌM KIẾM ====== -->
    <form method="get" class="row g-2 mb-4 align-items-center">

        <div class="col-md-3">
            <select name="loai" class="form-select" onchange="this.form.submit()">
                <option value="0">📦 Tất cả danh mục</option>
                <?php foreach ($dsLoai as $l): ?>
                    <option value="<?= $l['MaLoai'] ?>"
                        <?= $maLoai == $l['MaLoai'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($l['TenLoai']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-7">
            <input type="text"
                   name="q"
                   class="form-control"
                   placeholder="🔍 Tìm sản phẩm..."
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>

        <div class="col-md-2">
            <button class="btn btn-dark w-100">Tìm</button>
        </div>

    </form>

    <!-- ====== DANH SÁCH SẢN PHẨM ====== -->
    <div class="row">

    <?php if (!$dsSP): ?>
        <p class="text-center text-muted">Không tìm thấy sản phẩm</p>
    <?php endif; ?>

    <?php foreach ($dsSP as $sp): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

        <a href="product.php?id=<?= $sp['MaSP'] ?>"
           class="text-decoration-none text-dark">

        <div class="card h-100 shadow-sm">

            <img src="images/<?= htmlspecialchars($sp['HinhAnh']) ?>"
                 class="card-img-top"
                 style="height:200px; object-fit:cover;">

            <div class="card-body text-center">
                <h6 class="fw-bold">
                    <?= htmlspecialchars($sp['TenSP']) ?>
                </h6>

                <p class="text-danger fw-bold mb-1">
                    <?= number_format($sp['GiaBan']) ?> VND
                </p>

                <small class="text-muted">
                    <?= htmlspecialchars($sp['TenLoai']) ?>
                </small>
            </div>

        </div>
        </a>

        </div>
    <?php endforeach; ?>

    </div>
    </div>

<?php
require 'footer.php';
exit;
}

/* ==============================
   TRƯỜNG HỢP 2: CHI TIẾT SẢN PHẨM
================================ */

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT sp.*, lsp.TenLoai
    FROM sanpham sp
    JOIN loaisanpham lsp ON sp.MaLoai = lsp.MaLoai
    WHERE sp.MaSP = ?
");
$stmt->execute([$id]);
$sp = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sp) {
    echo "<p class='text-center mt-5'>Sản phẩm không tồn tại</p>";
    require 'footer.php';
    exit;
}
?>

<div class="container mt-4">
<div class="row">

<div class="col-md-5">
    <img src="images/<?= htmlspecialchars($sp['HinhAnh']) ?>"
         class="img-fluid rounded shadow">
</div>

<div class="col-md-7">

    <h3 class="fw-bold"><?= htmlspecialchars($sp['TenSP']) ?></h3>

    <p class="text-muted">
        Loại: <strong><?= $sp['TenLoai'] ?></strong>
    </p>

    <h4 class="text-danger fw-bold">
        <?= number_format($sp['GiaBan']) ?> VND
    </h4>

    <p>Số lượng còn: <?= $sp['SoLuong'] ?></p>

    <hr>

    <?php if ($sp['MoTaNgan']): ?>
        <p><?= nl2br(htmlspecialchars($sp['MoTaNgan'])) ?></p>
    <?php endif; ?>

    <?php if ($sp['MoTaChiTiet']): ?>
        <h5>Mô tả chi tiết</h5>
        <p><?= nl2br(htmlspecialchars($sp['MoTaChiTiet'])) ?></p>
    <?php endif; ?>

    <div class="d-grid gap-2 mt-4">
        <a href="add_cart.php?id=<?= $sp['MaSP'] ?>" class="btn btn-success">
            🛒 Thêm vào giỏ hàng
        </a>
        <a href="product.php" class="btn btn-outline-secondary">
            ⬅ Quay lại danh sách
        </a>
    </div>

</div>
</div>
</div>

<?php require 'footer.php'; ?>
