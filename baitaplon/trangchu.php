<div class="banner">
    <img class="banner-img" src="img/banner.jpg" alt="Banner">
</div>

<div class="the-loai">
    <!-- Form tìm kiếm -->
    <form method="GET" action="index.php" style="margin-bottom: 20px;">
        <input type="hidden" name="trang" value="trangchu">
        <input type="text" name="tukhoa" placeholder="Nhập tên món cần tìm..." style="padding: 8px; width: 250px;">
        <input type="submit" value="Tìm kiếm" style="padding: 8px 15px;">
    </form>

    <div class="ten-the-loai">
        <h3>Danh sách sản phẩm</h3>
    </div>

    <div class="danh-sach-san-pham">
        <?php
        if (isset($_GET['tukhoa']) && $_GET['tukhoa'] != "") {
            $tukhoa = $_GET['tukhoa'];
            $sql = "SELECT * FROM san_pham WHERE ten_sp LIKE '%$tukhoa%'";
        } else {
            $sql = "SELECT * FROM san_pham";
        }

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_array($result)) {
        ?>
            <div class="san-pham">
                <img src="img/<?php echo $row['hinh_anh']; ?>" alt="">
                <h4><?php echo $row['ten_sp']; ?></h4>
                <p style="color: red; font-weight: bold;"><?php echo $row['gia']; ?> VNĐ</p>
                <a href="index.php?trang=chitiet&id=<?php echo $row['id']; ?>">Xem chi tiết</a>
            </div>
        <?php
        }
        ?>
    </div>
</div>