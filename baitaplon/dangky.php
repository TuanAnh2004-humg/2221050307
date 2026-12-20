<?php
session_start();
include "connect.php";

if (isset($_POST['dangky'])) {
    $tendangnhap = mysqli_real_escape_string($conn, trim($_POST['tendangnhap']));
    $matkhau = mysqli_real_escape_string($conn, $_POST['matkhau']);
    $nhaplai = $_POST['nhaplai'];
    $hoten = mysqli_real_escape_string($conn, trim($_POST['hoten']));

    if ($_POST['matkhau'] !== $nhaplai) {
        $thongbao = "Mật khẩu nhập lại không khớp!";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM nguoi_dung WHERE ten_dang_nhap = '$tendangnhap'");
        if (mysqli_num_rows($check) > 0) {
            $thongbao = "Tên đăng nhập đã tồn tại, vui lòng chọn tên khác!";
        } else {
            $sql = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, vai_tro)
                    VALUES ('$tendangnhap', '$matkhau', '$hoten', 0)";
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Đăng ký thành công! Vui lòng đăng nhập.'); window.location='dangnhap.php';</script>";
                exit;
            } else {
                $thongbao = "Đăng ký thất bại: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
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
        <h2>ĐĂNG KÝ TÀI KHOẢN</h2>
    <form method="POST" action="dangky.php">
        <p>Họ tên: <input type="text" name="hoten" required></p>
        <p>Tên đăng nhập: <input type="text" name="tendangnhap" required></p>
        <p>Mật khẩu: <input type="password" name="matkhau" required></p>
        <p>Nhập lại mật khẩu: <input type="password" name="nhaplai" required></p>
        <p><input type="submit" name="dangky" value="Đăng ký"></p>
    </form>
    <?php if (isset($thongbao)) echo "<p style='color:red;'>$thongbao</p>"; ?>
    <p>Đã có tài khoản? <a href="dangnhap.php">Đăng nhập</a></p>
    <a href="index.php">Quay lại trang chủ</a>
    </div>
</body>
</html>