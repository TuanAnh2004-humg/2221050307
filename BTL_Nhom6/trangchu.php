<?php
$id_dm = isset($_GET['danhmuc']) ? (int)$_GET['danhmuc'] : 0;
$tukhoa = isset($_GET['tukhoa']) ? trim($_GET['tukhoa']) : '';
?>
<div class="banner">
    <img class="banner-img" src="img/banner1.jpg" alt="Banner">
</div>

<div class="the-loai">
    <!-- Form tìm kiếm -->
    <form method="GET" action="index.php" style="margin-bottom: 15px;">
        <input type="hidden" name="trang" value="trangchu">
        <?php if ($id_dm > 0) { ?>
            <input type="hidden" name="danhmuc" value="<?php echo $id_dm; ?>">
        <?php } ?>
        <input type="text" name="tukhoa" placeholder="Nhập tên món cần tìm..." value="<?php echo htmlspecialchars($tukhoa); ?>" style="padding: 8px; width: 250px;">
        <input type="submit" value="Tìm kiếm" style="padding: 8px 15px;">
    </form>

    <!-- Dãy nút lọc theo danh mục -->
    <div style="margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 10px;">
        <a href="index.php?trang=trangchu" style="padding: 7px 15px; border-radius: 20px; text-decoration: none; background: <?php echo ($id_dm == 0) ? '#e67e22' : '#ddd'; ?>; color: <?php echo ($id_dm == 0) ? 'white' : '#333'; ?>;">
            Tất cả
        </a>
        <?php
        $ds_dm = mysqli_query($conn, "SELECT * FROM danh_muc");
        while ($dm = mysqli_fetch_array($ds_dm)) {
            $active = ($id_dm == $dm['id']);
            ?>
            <a href="index.php?trang=trangchu&danhmuc=<?php echo $dm['id']; ?>" style="padding: 7px 15px; border-radius: 20px; text-decoration: none; background: <?php echo $active ? '#e67e22' : '#ddd'; ?>; color: <?php echo $active ? 'white' : '#333'; ?>;">
                <?php echo $dm['ten_danh_muc']; ?>
            </a>
        <?php } ?>
    </div>

    <div class="ten-the-loai">
        <h3>Danh sách sản phẩm</h3>
    </div>

    <div class="danh-sach-san-pham">
        <?php
        $sql = "SELECT * FROM san_pham WHERE 1=1";
        if ($id_dm > 0) {
            $sql .= " AND id_danh_muc = $id_dm";
        }
        if ($tukhoa != "") {
            $tukhoa_safe = mysqli_real_escape_string($conn, $tukhoa);
            $sql .= " AND ten_sp LIKE '%$tukhoa_safe%'";
        }

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
            ?>
                <div class="san-pham">
                    <img src="img/<?php echo $row['hinh_anh']; ?>" alt="">
                    <h4 style="min-height: 38px;"><?php echo $row['ten_sp']; ?></h4>
                    <p style="color: red; font-weight: bold;"><?php echo number_format($row['gia'], 0, ',', '.'); ?> VNĐ</p>
                    <a href="index.php?trang=chitiet&id=<?php echo $row['id']; ?>">Xem chi tiết</a>
                </div>
            <?php
            }
        } else {
            echo "<p>Không tìm thấy sản phẩm nào phù hợp.</p>";
        }
        ?>
    </div>
</div>