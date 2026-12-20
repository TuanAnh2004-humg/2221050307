<?php
// Xử lý Duyệt đơn
if (isset($_GET['duyet_id'])) {
    $duyet_id = (int)$_GET['duyet_id'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã duyệt' WHERE id = $duyet_id");
    header('location: index.php?trang=donhang');
    exit;
}

// Xử lý Hủy đơn
if (isset($_GET['huy_id'])) {
    $huy_id = (int)$_GET['huy_id'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã hủy' WHERE id = $huy_id");
    header('location: index.php?trang=donhang');
    exit;
}

// Xử lý Xóa đơn
if (isset($_GET['xoa_id'])) {
    $xoa_id = (int)$_GET['xoa_id'];
    mysqli_query($conn, "DELETE FROM don_hang WHERE id = $xoa_id");
    header('location: index.php?trang=donhang');
    exit;
}

// Thống kê nhanh
$tong_don = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS sl FROM don_hang"))['sl'];
$cho_duyet = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS sl FROM don_hang WHERE trang_thai = 'Chờ duyệt'"))['sl'];
$doanh_thu = mysqli_fetch_array(mysqli_query($conn, "SELECT IFNULL(SUM(tong_tien), 0) AS tong FROM don_hang WHERE trang_thai = 'Đã duyệt'"))['tong'];
?>

<div style="width: 90%; margin: 20px auto;">
    <h2>QUẢN LÝ ĐƠN HÀNG</h2>

    <div style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">
        <div style="background: white; border: 1px solid #ddd; padding: 12px 20px; border-radius: 8px;">
            <b>Tổng số đơn:</b> <?php echo $tong_don; ?>
        </div>
        <div style="background: white; border: 1px solid #ddd; padding: 12px 20px; border-radius: 8px;">
            <b>Chờ duyệt:</b> <span style="color: #e67e22; font-weight: bold;"><?php echo $cho_duyet; ?></span>
        </div>
        <div style="background: white; border: 1px solid #ddd; padding: 12px 20px; border-radius: 8px;">
            <b>Doanh thu (đã duyệt):</b> <span style="color: green; font-weight: bold;"><?php echo number_format($doanh_thu, 0, ',', '.'); ?> VNĐ</span>
        </div>
    </div>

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
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
                if ($row['trang_thai'] == 'Đã duyệt') {
                    $mau = 'green';
                } elseif ($row['trang_thai'] == 'Đã hủy') {
                    $mau = 'red';
                } else {
                    $mau = '#e67e22';
                }
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['ten_khach']; ?></td>
                <td><?php echo $row['sdt']; ?></td>
                <td><?php echo $row['dia_chi']; ?></td>
                <td><?php echo $row['ten_sp']; ?></td>
                <td><?php echo $row['so_luong']; ?></td>
                <td><?php echo number_format($row['tong_tien'], 0, ',', '.'); ?> VNĐ</td>
                <td style="font-weight: bold; color: <?php echo $mau; ?>;"><?php echo $row['trang_thai']; ?></td>
                <td>
                    <?php if ($row['trang_thai'] == 'Chờ duyệt') { ?>
                        <a href="index.php?trang=donhang&duyet_id=<?php echo $row['id']; ?>">Duyệt</a> |
                        <a href="index.php?trang=donhang&huy_id=<?php echo $row['id']; ?>" onclick="return confirm('Hủy đơn hàng này?');">Hủy</a> |
                    <?php } ?>
                    <a href="index.php?trang=donhang&xoa_id=<?php echo $row['id']; ?>" style="color: red;" onclick="return confirm('Xóa hẳn đơn hàng này?');">Xóa</a>
                </td>
            </tr>
            <?php
            }
        } else {
            echo "<tr><td colspan='9' style='text-align: center;'>Chưa có đơn hàng nào.</td></tr>";
        }
        ?>
    </table>
</div>