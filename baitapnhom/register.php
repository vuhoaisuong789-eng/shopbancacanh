<?php
session_start();
require 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hoten     = trim($_POST['hoten']);
    $email     = trim($_POST['email']);
    $password  = trim($_POST['password']);
    $dienthoai = trim($_POST['dienthoai']);
    $diachi    = trim($_POST['diachi']);

    if ($hoten == '' || $email == '' || $password == '') {
        $error = "Vui lòng nhập đầy đủ thông tin bắt buộc";
    } else {
        // kiểm tra email tồn tại
        $stmt = $conn->prepare("SELECT MaND FROM NguoiDung WHERE Email=?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Email đã tồn tại";
        } else {
            // thêm người dùng mới
            $stmt = $conn->prepare("
                INSERT INTO NguoiDung
                (HoTen, Email, MatKhau, DienThoai, DiaChi, VaiTro)
                VALUES (?, ?, ?, ?, ?, 'user')
            ");
            $stmt->execute([
                $hoten,
                $email,
                $password,   // giữ đúng theo yêu cầu SQL của bạn
                $dienthoai,
                $diachi
            ]);

            $success = "Đăng ký thành công! Bạn có thể đăng nhập.";
        }
    }
}

require 'header.php';
?>

<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow">
<div class="card-body">
<h4 class="text-center mb-3">📝 Đăng ký tài khoản</h4>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="post">
    <input class="form-control mb-2" name="hoten" placeholder="Họ tên" required>
    <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
    <input class="form-control mb-2" name="password" type="password" placeholder="Mật khẩu" required>
    <input class="form-control mb-2" name="dienthoai" placeholder="Điện thoại">
    <input class="form-control mb-3" name="diachi" placeholder="Địa chỉ">

    <button class="btn btn-dark w-100">Đăng ký</button>
</form>

<div class="text-center mt-3">
    <a href="login.php">Đã có tài khoản? Đăng nhập</a>
</div>

</div>
</div>

</div>
</div>

<?php require 'footer.php'; ?>
