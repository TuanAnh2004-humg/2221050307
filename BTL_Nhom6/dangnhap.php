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
        exit;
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
    <style>
body {
    background: #fff7ed;
    font-family: Arial;
}

.login-box {
    width: 350px;
    padding: 35px;
    margin: 100px auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px #e5d5c3;
    text-align: center;
}

    </style>
</head>
<body>
    <div class="login-box">
        <h2>ĐĂNG NHẬP</h2>
    <form method="POST" action="dangnhap.php">
        <p>Tên đăng nhập: <input type="text" name="tendangnhap" required></p>
        <p>Mật khẩu: <input type="password" name="matkhau" required></p>
        <p><input type="submit" name="dangnhap" value="Đăng nhập"></p>
    </form>
    <?php if (isset($thongbao)) echo "<p style='color:red;'>$thongbao</p>"; ?>
    <p>Chưa có tài khoản? <a href="dangky.php">Đăng ký ngay</a></p>
    <a href="index.php">Quay lại trang chủ</a>
    </div>
    
</body>
</html>