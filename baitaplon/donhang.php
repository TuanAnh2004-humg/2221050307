<?php
// Nếu Admin bấm nút Duyệt đơn
if (isset($_GET['duyet_id'])) {
    $duyet_id = $_GET['duyet_id'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã duyệt' WHERE id = $duyet_id");
    header('location: index.php?trang=donhang');
}
?>

<div style="width: 90%; margin: 20px auto;">
    <h2>QUẢN LÝ ĐƠN HÀNG</h2>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr style="background: #ddd;">
            <th>Mã ĐH</th>
            <th>Khách hàng</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Sản phẩm</th>
            <th>SL</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
        <?php
        $sql = "SELECT * FROM don_hang ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_array($result)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['ten_khach']; ?></td>
            <td><?php echo $row['sdt']; ?></td>
            <td><?php echo $row['dia_chi']; ?></td>
            <td><?php echo $row['ten_sp']; ?></td>
            <td><?php echo $row['so_luong']; ?></td>
            <td><?php echo $row['tong_tien']; ?> VNĐ</td>
            <td style="font-weight: bold; color: green;"><?php echo $row['trang_thai']; ?></td>
            <td>
                <?php if ($row['trang_thai'] == 'Chờ duyệt') { ?>
                    <a href="index.php?trang=donhang&duyet_id=<?php echo $row['id']; ?>">Duyệt đơn</a>
                <?php } else { echo "Hoàn tất"; } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>