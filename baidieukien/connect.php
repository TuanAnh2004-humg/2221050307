<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_ung_vien";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
  die("Kết nối thất bại: " . mysqli_connect_error());
}
?>