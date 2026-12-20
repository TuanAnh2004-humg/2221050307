<?php
$id = $_GET['id'];
$sql = "DELETE FROM danh_muc WHERE id = $id";
mysqli_query($conn, $sql);
header('location: index.php?trang=danhmuc');
?>