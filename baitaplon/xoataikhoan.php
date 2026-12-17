<?php
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM nguoi_dung WHERE id = $id");
header('location: index.php?trang=taikhoan');
?>