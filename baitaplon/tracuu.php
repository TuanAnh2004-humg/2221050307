<h2>Tra cứu đơn hàng</h2>

<!-- BƯỚC 1: Form nhập số điện thoại -->
<form method="POST" action="">
    <input type="text" name="sdt" placeholder="Nhập SĐT đặt hàng" required>
    <button type="submit" name="tim">Tra cứu</button>
</form>

<br>

<?php
// BƯỚC 2: Khi bấm nút Tra cứu thì chạy câu lệnh SQL
if (isset($_POST['tim'])) {
    $sdt = trim($_POST['sdt']);

    $sql = "SELECT * FROM don_hang WHERE sdt = '$sdt' ORDER BY id DESC";
    $ket_qua = mysqli_query($conn, $sql);

    // BƯỚC 3: Có đơn thì in bảng, không có thì báo không tìm thấy
    if ($ket_qua && mysqli_num_rows($ket_qua) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr>
                <th>Mã đơn</th>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
              </tr>";

        while ($row = mysqli_fetch_assoc($ket_qua)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['ten_sp'] . "</td>";
            echo "<td>" . $row['so_luong'] . "</td>";
            echo "<td>" . number_format($row['tong_tien']) . "đ</td>";
            echo "<td>" . $row['trang_thai'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Không tìm thấy đơn hàng nào với SĐT này.</p>";
    }
}
?>