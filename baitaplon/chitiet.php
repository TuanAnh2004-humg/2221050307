<?php
$id = $_GET['id'];
$sql = "SELECT * FROM san_pham WHERE id = $id";
$row = mysqli_fetch_array(mysqli_query($conn, $sql));

// Xử lý khi khách bấm nút Đặt hàng
if (isset($_POST['dathang'])) {
    $tenkhach = $_POST['tenkhach'];
    $sdt = $_POST['sdt'];
    $diachi = $_POST['diachi'];
    $tensp = $row['ten_sp'];
    $soluong = $_POST['soluong'];
    $tongtien = $row['gia'] * $soluong;

    $sql_dat = "INSERT INTO don_hang (ten_khach, sdt, dia_chi, ten_sp, so_luong, tong_tien) 
                VALUES ('$tenkhach', '$sdt', '$diachi', '$tensp', '$soluong', '$tongtien')";
    mysqli_query($conn, $sql_dat);
    echo "<script>alert('Đặt hàng thành công!'); window.location='index.php';</script>";
}
?>

<div style="width: 80%; margin: 20px auto; display: flex; gap: 30px; background: white; padding: 20px; border-radius: 10px;">
    <!-- Bên trái: Thông tin sản phẩm -->
    <div style="width: 45%;">
        <img src="img/<?php echo $row['hinh_anh']; ?>" width="100%" style="border-radius: 10px;">
        <h2><?php echo $row['ten_sp']; ?></h2>
        <p style="color: red; font-size: 20px; font-weight: bold;">Giá: <?php echo $row['gia']; ?> VNĐ</p>
        <p><?php echo $row['mo_ta']; ?></p>
    </div>

    <!-- Bên phải: Form đặt hàng -->
    <div style="width: 55%;">
        <h3>THÔNG TIN ĐẶT HÀNG</h3>
        <form method="POST">
            <p>Họ tên người nhận:<br><input type="text" name="tenkhach" required style="width: 90%; padding: 8px;"></p>
            <p>Số điện thoại:<br><input type="text" name="sdt" required style="width: 90%; padding: 8px;"></p>
            <p>Địa chỉ giao hàng:<br><input type="text" name="diachi" required style="width: 90%; padding: 8px;"></p>
            <p>Số lượng:<br><input type="number" id="soluong" name="soluong" value="1" min="1" onchange="tinhTien()" style="width: 90%; padding: 8px;"></p>
            <p style="font-weight: bold;">Tổng tiền tạm tính: <span id="tongtien" style="color: red;"><?php echo $row['gia']; ?></span> VNĐ</p>
            <p><input type="submit" name="dathang" value="XÁC NHẬN ĐẶT HÀNG" style="padding: 10px 20px; background: #e67e22; color: white; border: none; cursor: pointer;"></p>
        </form>
    </div>
</div>

<!-- JavaScript cơ bản tự nhân số lượng ra tổng tiền -->
<script>
function tinhTien() {
    var gia = <?php echo $row['gia']; ?>;
    var sl = document.getElementById("soluong").value;
    document.getElementById("tongtien").innerText = gia * sl;
}
</script>