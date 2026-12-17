<?php
$id = $_GET['id'];
if (isset($_POST['sua'])) {
    $matkhau = $_POST['matkhau'];
    $hoten = $_POST['hoten'];
    $vaitro = $_POST['vaitro'];

    $sql = "UPDATE nguoi_dung SET mat_khau = '$matkhau', ho_ten = '$hoten', vai_tro = '$vaitro' WHERE id = $id";
    mysqli_query($conn, $sql);
    header('location: index.php?trang=taikhoan');
}
$row = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM nguoi_dung WHERE id = $id"));
?>
<div style="width: 50%; margin: 20px auto;">
    <h2>CẬP NHẬT TÀI KHOẢN</h2>
    <form method="POST">
        <p>Tên đăng nhập: <b><?php echo $row['ten_dang_nhap']; ?></b></p>
        <p>Mật khẩu: <input type="text" name="matkhau" value="<?php echo $row['mat_khau']; ?>" required></p>
        <p>Họ tên: <input type="text" name="hoten" value="<?php echo $row['ho_ten']; ?>" required></p>
        <p>Vai trò: 
            <select name="vaitro">
                <option value="0" <?php if ($row['vai_tro'] == 0) echo "selected"; ?>>Khách hàng</option>
                <option value="1" <?php if ($row['vai_tro'] == 1) echo "selected"; ?>>Admin</option>
            </select>
        </p>
        <p><input type="submit" name="sua" value="Cập nhật"></p>
    </form>
</div>