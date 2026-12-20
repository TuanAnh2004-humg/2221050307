<?php
include "connect.php";

$id = $_GET['id'];
$sql = "DELETE FROM ung_vien WHERE id = '$id'";
mysqli_query($conn, $sql);

header("location: ungvien.php");
?>