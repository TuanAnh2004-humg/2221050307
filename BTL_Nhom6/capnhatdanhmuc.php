<?php
$id = $_GET['id'];
if (isset($_POST['sua'])) {
    $tendanhmuc = $_POST['tendanhmuc'];
    $sql = "UPDATE danh_muc SET ten_danh_muc = '$tendanhmuc' WHERE id = $id";
    mysqli_query($conn, $sql);
    header('location: index.php?trang=danhmuc');
}
$sql_cu = "SELECT * FROM danh_muc WHERE id = $id";
$row = mysqli_fetch_array(mysqli_query($conn, $sql_cu));
?>
<div style="width: 50%; margin: 20px auto;">
    <h2>CẬP NHẬT DANH MỤC</h2>
    <form method="POST">
        <p>Tên danh mục: <input type="text" name="tendanhmuc" value="<?php echo $row['ten_danh_muc']; ?>" required></p>
        <p><input type="submit" name="sua" value="Cập nhật"></p>
    </form>
</div>