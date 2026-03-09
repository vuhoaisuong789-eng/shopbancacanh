<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("
        SELECT * FROM NguoiDung
        WHERE Email=? AND MatKhau=?
    ");
    $stmt->execute([$_POST['email'], $_POST['password']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    }
    $err = "Sai tài khoản hoặc mật khẩu";
}
require 'header.php';
?>
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card shadow">
<div class="card-body">
<h4 class="text-center">Đăng nhập</h4>
<form method="post">
<input class="form-control mb-3" name="email" placeholder="Email">
<input type="password" class="form-control mb-3" name="password" placeholder="Mật khẩu">
<button class="btn btn-dark w-100">Đăng nhập</button>
<p class="text-danger mt-2"><?= $err ?? '' ?></p>
</form>
<div class="text-center mt-3">
    <a href="register.php">Chưa có tài khoản? Đăng ký</a>
</div>
</div>
</div>
</div>
</div>

<?php require 'footer.php'; ?>
