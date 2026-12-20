<?php
$id = (int)$_GET['id'];
$row = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $id"));

if (isset($_POST['sua'])) {
    $tensp = $_POST['tensp'];
    $gia = (int)$_POST['gia'];
    $mota = $_POST['mota'];
    $iddanhmuc = (int)$_POST['iddanhmuc'];

    $hinhanh = $row['hinh_anh'];
    if (!empty($_FILES['hinhanh']['name'])) {
        $hinhanh = $_FILES['hinhanh']['name'];
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], "img/" . $hinhanh);
    }

    $sql = "UPDATE san_pham 
            SET ten_sp = '$tensp', gia = '$gia', hinh_anh = '$hinhanh', mo_ta = '$mota', id_danh_muc = '$iddanhmuc' 
            WHERE id = $id";
    mysqli_query($conn, $sql);
    header('location: index.php?trang=sanpham');
    exit;
}
?>
<div style="width: 50%; margin: 20px auto;">
    <h2>CẬP NHẬT SẢN PHẨM</h2>
    <form method="POST" enctype="multipart/form-data">
        <p>Tên sản phẩm: <input type="text" name="tensp" value="<?php echo $row['ten_sp']; ?>" required></p>
        <p>Giá (VNĐ): <input type="number" name="gia" value="<?php echo $row['gia']; ?>" required></p>
        <p>Danh mục: 
            <select name="iddanhmuc">
                <?php
                $dm = mysqli_query($conn, "SELECT * FROM danh_muc");
                while ($r = mysqli_fetch_array($dm)) {
                    $selected = ($r['id'] == $row['id_danh_muc']) ? "selected" : "";
                    echo "<option value='{$r['id']}' $selected>{$r['ten_danh_muc']}</option>";
                }
                ?>
            </select>
        </p>
        <?php if (!empty($row['hinh_anh'])) { ?>
            <p>Ảnh hiện tại:<br><img src="img/<?php echo $row['hinh_anh']; ?>" width="100" style="border-radius: 6px;"></p>
        <?php } ?>
        <p>Đổi ảnh mới (bỏ trống nếu giữ ảnh cũ): <input type="file" name="hinhanh"></p>
        <p>Mô tả: <textarea name="mota"><?php echo $row['mo_ta']; ?></textarea></p>
        <p>
            <input type="submit" name="sua" value="Cập nhật">
            <a href="index.php?trang=sanpham" style="margin-left: 10px;">Quay lại</a>
        </p>
    </form>
</div>