<?php
include "connect.php";

if (isset($_POST['ma'])) {
  $ma = $_POST['ma'];
  $ten = $_POST['ten'];
  $tieuDe = $_POST['tieu_de'];
  $viTri = $_POST['vi_tri'];
  $quyTrinh = $_POST['quy_trinh'];
  $thoiGian = $_POST['thoi_gian'];

  if (!empty($ma) && !empty($ten) && !empty($tieuDe) && !empty($viTri) && !empty($thoiGian)) {
    $sql = "INSERT INTO ung_vien (ma_nhan_dien, ten, tieu_de, vi_tri, quy_trinh, thoi_gian)
            VALUES ('$ma', '$ten', '$tieuDe', '$viTri', '$quyTrinh', '$thoiGian')";
    mysqli_query($conn, $sql);
    header("location: ungvien.php");
  } else {
    echo "<p style='color:red;'>Vui lòng nhập đầy đủ thông tin!</p>";
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm mới ứng viên</title>
</head>
<body>

  <h2>Thêm mới hồ sơ ứng viên</h2>
  <form action="themmoi.php" method="POST">
    Mã nhận diện:<br>
    <input type="text" name="ma"><br><br>

    Tên ứng viên:<br>
    <input type="text" name="ten"><br><br>

    Tiêu đề:<br>
    <input type="text" name="tieu_de"><br><br>

    Vị trí ứng tuyển:<br>
    <input type="text" name="vi_tri"><br><br>

    Quy trình tuyển:<br>
    <select name="quy_trinh">
      <option value="Mới nộp">Mới nộp</option>
      <option value="Phỏng vấn">Phỏng vấn</option>
      <option value="Đạt">Đạt</option>
      <option value="Từ chối">Từ chối</option>
    </select><br><br>

    Thời gian:<br>
    <input type="date" name="thoi_gian"><br><br>

    <button type="submit">Thêm mới</button>
    <a href="ungvien.php">Quay lại</a>
  </form>

</body>
</html>