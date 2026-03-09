<?php
session_start();
include 'config.php';
require 'header.php';

/* check admin */
if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền truy cập");
}

/* lấy loại */
$stmtLoai = $conn->query("SELECT * FROM loaisanpham");

/* xử lý thêm */
if (isset($_POST['submit'])) {
    $TenSP = $_POST['TenSP'];
    $GiaBan = $_POST['GiaBan'];
    $SoLuong = $_POST['SoLuong'];
    $MoTaNgan = $_POST['MoTaNgan'];
    $MoTaChiTiet = $_POST['MoTaChiTiet'];
    $MaLoai = $_POST['MaLoai'];

    // ⭐ ƯU TIÊN
    $UuTien = isset($_POST['UuTien']) ? 1 : 0;

    $HinhAnh = '';
    if (!empty($_FILES['HinhAnh']['name'])) {
        $HinhAnh = $_FILES['HinhAnh']['name'];
        move_uploaded_file($_FILES['HinhAnh']['tmp_name'], "images/$HinhAnh");
    }

    $sql = "INSERT INTO sanpham
        (TenSP, HinhAnh, GiaBan, SoLuong, MoTaNgan, MoTaChiTiet, MaLoai, UuTien)
        VALUES
        (:TenSP, :HinhAnh, :GiaBan, :SoLuong, :MoTaNgan, :MoTaChiTiet, :MaLoai, :UuTien)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':TenSP' => $TenSP,
        ':HinhAnh' => $HinhAnh,
        ':GiaBan' => $GiaBan,
        ':SoLuong' => $SoLuong,
        ':MoTaNgan' => $MoTaNgan,
        ':MoTaChiTiet' => $MoTaChiTiet,
        ':MaLoai' => $MaLoai,
        ':UuTien' => $UuTien
    ]);

    header("Location: sanpham_list.php");
    exit;
}
?>

<h3 class="text-info fw-bold mb-3">➕ Thêm sản phẩm</h3>

<div class="card shadow bg-dark text-light">
<div class="card-body">

<form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" name="TenSP" class="form-control" required>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán</label>
            <input type="number" name="GiaBan" class="form-control" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" name="SoLuong" class="form-control" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Loại</label>
            <select name="MaLoai" class="form-select" required>
                <?php while ($l = $stmtLoai->fetch(PDO::FETCH_ASSOC)) { ?>
                    <option value="<?= $l['MaLoai'] ?>">
                        <?= $l['TenLoai'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <!-- ⭐ ƯU TIÊN -->
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="UuTien" id="uutien" value="1">
        <label class="form-check-label text-warning fw-bold" for="uutien">
            ⭐ Sản phẩm ưu tiên (hiển thị trang chủ)
        </label>
    </div>

    <div class="mb-3">
        <label class="form-label">Ảnh sản phẩm</label>
        <input type="file" name="HinhAnh" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả ngắn</label>
        <textarea name="MoTaNgan" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả chi tiết</label>
        <textarea name="MoTaChiTiet" class="form-control"></textarea>
    </div>

    <div class="text-end">
        <a href="sanpham_list.php" class="btn btn-secondary">⬅ Quay lại</a>
        <button type="submit" name="submit" class="btn btn-warning">💾 Lưu</button>
    </div>

</form>
</div>
</div>

<?php require 'footer.php'; ?>
