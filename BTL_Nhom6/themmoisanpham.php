<?php
if (isset($_POST['them'])) {
    $tensp = $_POST['tensp'];
    $gia = $_POST['gia'];
    $mota = $_POST['mota'];
    $iddanhmuc = $_POST['iddanhmuc'];

    // Lấy tên file ảnh và chép vào thư mục img/
    $hinhanh = $_FILES['hinhanh']['name'];
    move_uploaded_file($_FILES['hinhanh']['tmp_name'], "img/" . $hinhanh);

    $sql = "INSERT INTO san_pham (ten_sp, gia, hinh_anh, mo_ta, id_danh_muc) 
            VALUES ('$tensp', '$gia', '$hinhanh', '$mota', '$iddanhmuc')";
    mysqli_query($conn, $sql);
    header('location: index.php?trang=sanpham');
}
?>
<div style="width: 50%; margin: 20px auto;">
    <h2>THÊM SẢN PHẨM MỚI</h2>
    <form method="POST" enctype="multipart/form-data">
        <p>Tên sản phẩm: <input type="text" name="tensp" required></p>
        <p>Giá (VNĐ): <input type="number" name="gia" required></p>
        <p>Hình ảnh: <input type="file" name="hinhanh" required></p>
        <p>Danh mục: 
            <select name="iddanhmuc">
                <?php
                $dm = mysqli_query($conn, "SELECT * FROM danh_muc");
                while ($r = mysqli_fetch_array($dm)) {
                    echo "<option value='{$r['id']}'>{$r['ten_danh_muc']}</option>";
                }
                ?>
            </select>
        </p>
        <p>Mô tả: <textarea name="mota"></textarea></p>
        <p><input type="submit" name="them" value="Thêm sản phẩm"></p>
    </form>
</div>