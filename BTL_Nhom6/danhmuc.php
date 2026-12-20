<div style="width: 90%; margin: 20px auto;">
    <h2>QUẢN LÝ DANH MỤC</h2>
    <a href="index.php?trang=themmoidanhmuc">+ Thêm danh mục mới</a><br><br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr style="background: #ddd;">
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Chức năng</th>
        </tr>
        <?php
        $sql = "SELECT * FROM danh_muc";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_array($result)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['ten_danh_muc']; ?></td>
            <td>
                <a href="index.php?trang=capnhatdanhmuc&id=<?php echo $row['id']; ?>">Sửa</a> | 
                <a href="index.php?trang=xoadanhmuc&id=<?php echo $row['id']; ?>" onclick="return confirm('Xóa danh mục này?');">Xóa</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>