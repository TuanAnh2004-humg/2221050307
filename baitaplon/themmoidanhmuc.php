<?php
if (isset($_POST['them'])) {
    $tendanhmuc = $_POST['tendanhmuc'];
    $sql = "INSERT INTO danh_muc (ten_danh_muc) VALUES ('$tendanhmuc')";
    mysqli_query($conn, $sql);
    header('location: index.php?trang=danhmuc');
}
?>
<div style="width: 50%; margin: 20px auto;">
    <h2>THÊM DANH MỤC MỚI</h2>
    <form method="POST">
        <p>Tên danh mục: <input type="text" name="tendanhmuc" required></p>
        <p><input type="submit" name="them" value="Thêm mới"></p>
    </form>
</div>