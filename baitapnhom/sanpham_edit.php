<?php
session_start();
include 'config.php';
require 'header.php';

/* check admin */
if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền truy cập");
}

$id = (int)$_GET['id'];

/* lấy sản phẩm */
$stmtSP = $conn->prepare("SELECT * FROM sanpham WHERE MaSP = :id");
$stmtSP->execute([':id' => $id]);
$sp = $stmtSP->fetch(PDO::FETCH_ASSOC);

if (!$sp) die("Không tìm thấy sản phẩm");

/* lấy loại */
$stmtLoai = $conn->query("SELECT * FROM loaisanpham");

/* xử lý cập nhật */
if (isset($_POST['submit'])) {
    $TenSP = $_POST['TenSP'];
    $GiaBan = $_POST['GiaBan'];
    $SoLuong = $_POST['SoLuong'];
    $MoTaNgan = $_POST['MoTaNgan'];
    $MoTaChiTiet = $_POST['MoTaChiTiet'];
    $MaLoai = $_POST['MaLoai'];
    $UuTien = isset($_POST['UuTien']) ? 1 : 0;

    $HinhAnh = $sp['HinhAnh'];
    if (!empty($_FILES['HinhAnh']['name'])) {
        $HinhAnh = $_FILES['HinhAnh']['name'];
        move_uploaded_file($_FILES['HinhAnh']['tmp_name'], "images/$HinhAnh");
    }

    $sql = "UPDATE sanpham SET
    TenSP = :TenSP,
    GiaBan = :GiaBan,
    SoLuong = :SoLuong,
    MoTaNgan = :MoTaNgan,
    MoTaChiTiet = :MoTaChiTiet,
    MaLoai = :MaLoai,
    UuTien = :UuTien
    $img_sql
    WHERE MaSP = :id";

    $stmt = $conn->prepare($sql);

    $stmt = $conn->prepare($sql);
$stmt->execute([
    ':TenSP' => $TenSP,
    ':GiaBan' => $GiaBan,
    ':SoLuong' => $SoLuong,
    ':MoTaNgan' => $MoTaNgan,
    ':MoTaChiTiet' => $MoTaChiTiet,
    ':MaLoai' => $MaLoai,
    ':UuTien' => $UuTien,
    ':id' => $id
]);
    

    header("Location: sanpham_list.php");
    exit;
}
?>

<h3 class="text-info fw-bold mb-3">✏️ Sửa sản phẩm</h3>

<div class="card shadow bg-dark text-light">
<div class="card-body">

<form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" name="TenSP" class="form-control"
               value="<?= htmlspecialchars($sp['TenSP']) ?>" required>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán</label>
            <input type="number" name="GiaBan" class="form-control"
                   value="<?= $sp['GiaBan'] ?>" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" name="SoLuong" class="form-control"
                   value="<?= $sp['SoLuong'] ?>" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Loại</label>
            <select name="MaLoai" class="form-select">
                <?php while ($l = $stmtLoai->fetch(PDO::FETCH_ASSOC)) { ?>
                    <option value="<?= $l['MaLoai'] ?>"
                        <?= $l['MaLoai']==$sp['MaLoai']?'selected':'' ?>>
                        <?= $l['TenLoai'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Ảnh hiện tại</label><br>
        <?php if ($sp['HinhAnh']) { ?>
            <img src="images/<?= $sp['HinhAnh'] ?>" width="100" class="mb-2 rounded">
        <?php } ?>
        <input type="file" name="HinhAnh" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả ngắn</label>
        <textarea name="MoTaNgan" class="form-control"><?= htmlspecialchars($sp['MoTaNgan']) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả chi tiết</label>
        <textarea name="MoTaChiTiet" class="form-control"><?= htmlspecialchars($sp['MoTaChiTiet']) ?></textarea>
    </div>

    <div class="text-end">
        <a href="sanpham_list.php" class="btn btn-secondary">⬅ Quay lại</a>
        <button type="submit" name="submit" class="btn btn-warning">💾 Cập nhật</button>
    </div>

</form>
</div>
</div>

<?php require 'footer.php'; ?>
