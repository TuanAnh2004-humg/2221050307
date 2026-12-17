<?php
if (isset($_POST['them'])) {
    $tendangnhap = $_POST['tendangnhap'];
    $matkhau = $_POST['matkhau'];
    $hoten = $_POST['hoten'];
    $vaitro = $_POST['vaitro'];

    $sql = "INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten, vai_tro) 
            VALUES ('$tendangnhap', '$matkhau', '$hoten', '$vaitro')";
    mysqli_query($conn, $sql);
    header('location: index.php?trang=taikhoan');
}
?>
<div style="width: 50%; margin: 20px auto;">
    <h2>THÊM TÀI KHOẢN MỚI</h2>
    <form method="POST">
        <p>Tên đăng nhập: <input type="text" name="tendangnhap" required></p>
        <p>Mật khẩu: <input type="text" name="matkhau" required></p>
        <p>Họ tên: <input type="text" name="hoten" required></p>
        <p>Vai trò: 
            <select name="vaitro">
                <option value="0">Khách hàng</option>
                <option value="1">Admin</option>
            </select>
        </p>
        <p><input type="submit" name="them" value="Thêm mới"></p>
    </form>
</div>