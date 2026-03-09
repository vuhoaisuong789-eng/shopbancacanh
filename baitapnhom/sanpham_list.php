<?php
session_start();
include 'config.php';
require 'header.php';

/* check admin */
if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 'admin') {
    die("Không có quyền truy cập");
}

/* Lưu ưu tiên */
if(isset($_POST['uutien'])){

    $chon = $_POST['uutien'];

    if(count($chon) > 6){
        echo "<script>alert('Bạn chỉ được chọn 6 sản phẩm ưu tiên');</script>";
    }else{

        $conn->exec("UPDATE sanpham SET UuTien=0");

        foreach($chon as $MaSP){

            $sql="UPDATE sanpham SET UuTien=1 WHERE MaSP=?";
            $stmt=$conn->prepare($sql);
            $stmt->execute([$MaSP]);
        }

        header("Location: index.php");
        exit;
    }
}


/* query */
$sql = "
SELECT sanpham.*, loaisanpham.TenLoai
FROM sanpham
JOIN loaisanpham ON sanpham.MaLoai = loaisanpham.MaLoai
ORDER BY sanpham.MaSP DESC
";

$stmt = $conn->query($sql);
?>

<h3 class="text-info fw-bold mb-3">
🛠 Quản lý sản phẩm
</h3>

<div class="mb-3">

<a href="admin.php" class="btn btn-secondary btn-sm">
⬅ Admin
</a>

<a href="sanpham_add.php" class="btn btn-warning btn-sm">
➕ Thêm sản phẩm
</a>

</div>

<form method="post">

<div class="card shadow bg-dark text-light">

<div class="card-body p-0">

<table class="table table-dark table-striped table-hover mb-0">

<thead>

<tr class="text-center">
<th>ID</th>
<th>Tên</th>
<th>Ảnh</th>
<th>Giá</th>
<th>SL</th>
<th>Loại</th>
<th>⭐ Ưu tiên</th>
<th>Hành động</th>
</tr>

</thead>

<tbody>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

<tr class="text-center align-middle">

<td><?= $row['MaSP'] ?></td>

<td class="text-start">
<?= $row['TenSP'] ?>
</td>

<td>

<?php if ($row['HinhAnh']) { ?>

<img src="images/<?= $row['HinhAnh'] ?>" width="70">

<?php } ?>

</td>

<td>
<?= number_format($row['GiaBan']) ?> đ
</td>

<td>
<?= $row['SoLuong'] ?>
</td>

<td>
<?= $row['TenLoai'] ?>
</td>

<td>

<input type="checkbox"
class="starCheck"
name="uutien[]"
value="<?= $row['MaSP'] ?>"
style="transform:scale(1.4); cursor:pointer;"
<?php if($row['UuTien']==1) echo "checked"; ?>
>

</td>

<td>

<a href="sanpham_edit.php?id=<?= $row['MaSP'] ?>"
class="btn btn-info btn-sm">
✏️
</a>

<a href="sanpham_delete.php?id=<?= $row['MaSP'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Xóa sản phẩm?')">
❌
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

<br>

<center>

<h5 id="counterText" class="mb-3">
Đã chọn 0/6 sản phẩm ưu tiên
</h5>

<button id="btnSubmit" class="btn btn-success btn-lg">
⬜ Cập nhật
</button>

</center>

</form>


<script>

function demSao(){

let total =
document.querySelectorAll(".starCheck:checked").length;

let text =
document.getElementById("counterText");

let btn =
document.getElementById("btnSubmit");

text.innerHTML=
"Đã chọn "+total+"/6 sản phẩm ưu tiên";


if(total>6){

text.style.color="red";

btn.disabled=true;

alert("Bạn chỉ được chọn 6 sản phẩm ưu tiên");

}
else{

text.style.color="lime";

btn.disabled=false;

}

}


/* chạy khi load */

demSao();


/* chạy khi tick */

document.querySelectorAll(".starCheck")
.forEach(el=>{

el.addEventListener("change",demSao);

});

</script>


<?php require 'footer.php'; ?>