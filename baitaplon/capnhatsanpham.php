<?php
$id = $_GET['id'];
if (isset($_POST['sua'])) {
    $tensp = $_POST['tensp'];
    $gia = $_POST['gia'];
    $mota = $_POST['mota'];
    $sql = "UPDATE san_pham SET ten_sp = '$tensp', gia = '$gia', mo_ta = '$mota' WHERE id = $id";
    mysqli_query($conn, $sql);
    header('location: index.php?trang=sanpham');
}
$row = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $id"));
?>
<div style="width: 50%; margin: 20px auto;">
    <h2>CẬP NHẬT SẢN PHẨM</h2>
    <form method="POST">
        <p>Tên sản phẩm: <input type="text" name="tensp" value="<?php echo $row['ten_sp']; ?>" required></p>
        <p>Giá (VNĐ): <input type="number" name="gia" value="<?php echo $row['gia']; ?>" required></p>
        <p>Mô tả: <textarea name="mota"><?php echo $row['mo_ta']; ?></textarea></p>
        <p><input type="submit" name="sua" value="Cập nhật"></p>
    </form>
</div>