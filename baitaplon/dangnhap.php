<?php
session_start();
include "connect.php";

if (isset($_POST['dangnhap'])) {
    $tendangnhap = $_POST['tendangnhap'];
    $matkhau = $_POST['matkhau'];

    $sql = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$tendangnhap' AND mat_khau = '$matkhau'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $_SESSION['ten_dang_nhap'] = $row['ten_dang_nhap'];
        $_SESSION['ho_ten'] = $row['ho_ten'];
        $_SESSION['vai_tro'] = $row['vai_tro'];
        header('location: index.php');
    } else {
        $thongbao = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body style="font-family: Arial; padding: 30px;">
    <h2>ĐĂNG NHẬP HỆ THỐNG</h2>
    <form method="POST" action="dangnhap.php">
        <p>Tên đăng nhập: <input type="text" name="tendangnhap" required></p>
        <p>Mật khẩu: <input type="password" name="matkhau" required></p>
        <p><input type="submit" name="dangnhap" value="Đăng nhập"></p>
    </form>
    <?php if (isset($thongbao)) echo "<p style='color:red;'>$thongbao</p>"; ?>
    <a href="index.php">Quay lại trang chủ</a>
</body>
</html>