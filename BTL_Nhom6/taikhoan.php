<div style="width: 90%; margin: 20px auto;">
    <h2>QUẢN LÝ TÀI KHOẢN</h2>
    <a href="index.php?trang=themmoitaikhoan">+ Thêm tài khoản mới</a><br><br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr style="background: #ddd;">
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Mật khẩu</th>
            <th>Họ tên</th>
            <th>Vai trò</th>
            <th>Chức năng</th>
        </tr>
        <?php
        $sql = "SELECT * FROM nguoi_dung";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_array($result)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['ten_dang_nhap']; ?></td>
            <td><?php echo $row['mat_khau']; ?></td>
            <td><?php echo $row['ho_ten']; ?></td>
            <td><?php echo ($row['vai_tro'] == 1) ? "Admin" : "Khách hàng"; ?></td>
            <td>
                <a href="index.php?trang=capnhattaikhoan&id=<?php echo $row['id']; ?>">Sửa</a> | 
                <a href="index.php?trang=xoataikhoan&id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa?');">Xóa</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>