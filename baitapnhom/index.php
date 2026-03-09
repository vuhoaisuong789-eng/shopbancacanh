<?php
session_start();
require 'config.php';

/* ====== SẢN PHẨM NỔI BẬT (ƯU TIÊN) ====== */
$spNoiBat = $conn->query("
    SELECT * FROM sanpham
    WHERE UuTien = 1
    ORDER BY MaSP DESC
    LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

require 'header.php';
?>

<style>
.home-box{
    background:rgba(15,15,15,.95);
    border-radius:20px;
    padding:25px;
    box-shadow:0 0 20px rgba(0,255,255,.25);
    border:1px solid rgba(0,255,255,.35);
    color:#e0ffff;
}
.home-title{
    color:#00ffff;
    font-weight:700;
    font-size:24px;
    margin-bottom:15px;
    text-shadow:0 0 8px #00ffff;
}
.card{
    border-radius:18px;
    transition:.3s;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 30px rgba(0,0,0,.3);
}
</style>

<div class="container-fluid mt-4 px-4">

<div class="row mb-5">

    <!-- GIỚI THIỆU -->
    <div class="col-lg-6 mb-4">
        <div class="home-box h-100">
            <div class="home-title">🐟 Shop Lóc Cảnh</div>
            <p>
                Shop Lóc Cảnh chuyên cung cấp các dòng cá lóc cảnh khỏe mạnh,
                màu sắc đẹp, chuẩn giống cùng phụ kiện – thức ăn chất lượng cao.
            </p>
            <p>
                Cam kết uy tín – tư vấn tận tâm – đồng hành lâu dài cùng người chơi cá.
            </p>
            <a href="about.php" class="btn btn-outline-info">
                Xem giới thiệu →
            </a>
        </div>
    </div>

    <!-- ƯU ĐÃI -->
    <div class="col-lg-6 mb-4">
        <div class="home-box h-100 text-center">
            <div class="home-title">🔥 ƯU ĐÃI HÔM NAY</div>
            <h2 class="text-info fw-bold">GIẢM ĐẾN 20%</h2>
            <p class="mt-3">
                Áp dụng cho cá lóc cảnh và phụ kiện được chọn lọc.
            </p>
            <a href="product.php" class="btn btn-info fw-bold">
                Xem sản phẩm
            </a>
        </div>
    </div>

</div>

<!-- ====== SẢN PHẨM NỔI BẬT ====== -->
<h3 class="text-center text-info fw-bold mb-4">
    ⭐ SẢN PHẨM NỔI BẬT
</h3>

<div class="row justify-content-center">

<?php foreach ($spNoiBat as $sp): ?>
<div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4">

<a href="product.php?id=<?= $sp['MaSP'] ?>" class="text-decoration-none">

<div class="card h-100 text-center">

    <img src="images/<?= htmlspecialchars($sp['HinhAnh']) ?>"
         class="card-img-top"
         style="height:180px; object-fit:cover;">

    <div class="card-body">
        <h6 class="fw-bold text-dark text-truncate">
            <?= htmlspecialchars($sp['TenSP']) ?>
        </h6>
        <p class="text-danger fw-bold mb-0">
            <?= number_format($sp['GiaBan']) ?> VND
        </p>
    </div>

</div>
</a>

</div>
<?php endforeach; ?>

</div>

<!-- ===== NÚT DƯỚI CÙNG ===== -->
<div class="text-center mt-4">

    <a href="product.php" class="btn btn-outline-info btn-lg me-2">
        Xem tất cả sản phẩm →
    </a>

    <?php if (!empty($_SESSION['user']['VaiTro']) 
        && trim(strtolower($_SESSION['user']['VaiTro'])) == 'admin'): ?>

        <a href="sanpham_list.php" class="btn btn-warning btn-lg">
            ⭐ Chọn sản phẩm ưu tiên
        </a>

    <?php endif; ?>

</div>

</div>

<?php require 'footer.php'; ?>