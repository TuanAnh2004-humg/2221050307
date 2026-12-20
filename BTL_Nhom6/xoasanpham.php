<?php
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM san_pham WHERE id = $id");
header('location: index.php?trang=sanpham');
?>