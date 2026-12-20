<?php
include "connect.php";
$sql = "SELECT * FROM ung_vien";
$ketQua = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý hồ sơ ứng viên</title>
  <style>
    table {
      width: 100%;
    }
    th, td {
      border: 1px solid black;
      padding: 8px;
      text-align: left;
    }
    a {
      text-decoration: none;
    }
    .xoa {
      color: red;
    }
  </style>
</head>
<body>

  <h2>Danh sách hồ sơ ứng viên</h2>
  <p><a href="themmoi.php">+ Thêm mới ứng viên</a></p>

  <table>
    <tr>
      <th>Mã nhận diện</th>
      <th>Tên</th>
      <th>Tiêu đề</th>
      <th>Vị trí ứng tuyển</th>
      <th>Quy trình tuyển</th>
      <th>Thời gian</th>
      <th>Chức năng</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($ketQua)) { ?>
      <tr>
        <td><?php echo $row['ma_nhan_dien']; ?></td>
        <td><?php echo $row['ten']; ?></td>
        <td><?php echo $row['tieu_de']; ?></td>
        <td><?php echo $row['vi_tri']; ?></td>
        <td><?php echo $row['quy_trinh']; ?></td>
        <td><?php echo $row['thoi_gian']; ?></td>
        <td>
          <a class="xoa" href="xoa.php?id=<?php echo $row['id']; ?>">Xóa</a>
        </td>
      </tr>
    <?php } ?>
  </table>

</body>
</html>