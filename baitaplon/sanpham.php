<div style="width: 90%; margin: 20px auto;">
    <h2>QUẢN LÝ SẢN PHẨM</h2>
    <a href="index.php?trang=themmoisanpham">+ Thêm sản phẩm mới</a><br><br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr style="background: #ddd;">
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Mô tả</th>
            <th>Chức năng</th>
        </tr>
        <?php
        $sql = "SELECT * FROM san_pham";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_array($result)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><img src="img/<?php echo $row['hinh_anh']; ?>" width="60"></td>
            <td><?php echo $row['ten_sp']; ?></td>
            <td><?php echo $row['gia']; ?> VNĐ</td>
            <td><?php echo $row['mo_ta']; ?></td>
            <td>
                <a href="index.php?trang=capnhatsanpham&id=<?php echo $row['id']; ?>">Sửa</a> | 
                <a href="index.php?trang=xoasanpham&id=<?php echo $row['id']; ?>" onclick="return confirm('Xóa sản phẩm này?');">Xóa</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>