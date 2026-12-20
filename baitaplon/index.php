<?php
ob_start();
session_start();
include "connect.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Web Bán Hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="img/logo2.jpg" alt="Logo">
                <li class="muc dang-chon"><a class="lien-ket-muc" href="index.php?trang=trangchu">Trang chủ</a></li>
                <li class="muc"><a class="lien-ket-muc" href="index.php?trang=tracuu">Tra cứu đơn hàng</a></li>
                <?php if (isset($_SESSION['vai_tro']) && $_SESSION['vai_tro'] == 1) { ?>
                    <li class="muc"><a class="lien-ket-muc" href="index.php?trang=danhmuc">QL Danh mục</a></li>
                    <li class="muc"><a class="lien-ket-muc" href="index.php?trang=sanpham">QL Sản phẩm</a></li>
                    <li class="muc"><a class="lien-ket-muc" href="index.php?trang=donhang">QL Đơn hàng</a></li>
                    <li class="muc"><a class="lien-ket-muc" href="index.php?trang=taikhoan">QL Tài khoản</a></li>
                <?php } ?>

                <?php if (isset($_SESSION['ten_dang_nhap'])) { ?>
                    <li class="muc"><a class="lien-ket-muc" href="dangxuat.php">Đăng xuất (<?php echo $_SESSION['ho_ten']; ?>)</a></li>
                <?php } else { ?>
                    <li class="muc"><a class="lien-ket-muc" href="dangnhap.php">Đăng nhập</a></li>
                <?php } ?>
            </ul>
        </nav>
        <div class="chuc-nang">
            <img class="avata" src="img/avatar1.jpg" alt="">
        </div>
    </header>

    <main>
        <?php
        if (isset($_GET['trang'])) {
            $trang = $_GET['trang'];
        } else {
            $trang = 'trangchu';
        }

        // Chặn khách/chưa đăng nhập gõ thẳng URL trang quản trị
        $trang_admin = [
            'danhmuc', 'themmoidanhmuc', 'capnhatdanhmuc', 'xoadanhmuc',
            'sanpham', 'themmoisanpham', 'capnhatsanpham', 'xoasanpham',
            'donhang',
            'taikhoan', 'themmoitaikhoan', 'capnhattaikhoan', 'xoataikhoan'
        ];
        if (in_array($trang, $trang_admin) && (!isset($_SESSION['vai_tro']) || $_SESSION['vai_tro'] != 1)) {
            echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location='index.php';</script>";
            exit;
        }

        switch ($trang) {
            case 'trangchu':
                include "trangchu.php";
                break;
            case 'chitiet':
                include "chitiet.php";
                break;
            case 'danhmuc':
                include "danhmuc.php";
                break;
            case 'themmoidanhmuc':
                include "themmoidanhmuc.php";
                break;
            case 'capnhatdanhmuc':
                include "capnhatdanhmuc.php";
                break;
            case 'xoadanhmuc':
                include "xoadanhmuc.php";
                break;
            case 'sanpham':
                include "sanpham.php";
                break;
            case 'themmoisanpham':
                include "themmoisanpham.php";
                break;
            case 'capnhatsanpham':
                include "capnhatsanpham.php";
                break;
            case 'xoasanpham':
                include "xoasanpham.php";
                break;
            case 'donhang':
                include "donhang.php";
                break;
            case 'taikhoan':
                include "taikhoan.php";
                break;
            case 'themmoitaikhoan':
                include "themmoitaikhoan.php";
                break;
            case 'capnhattaikhoan':
                include "capnhattaikhoan.php";
                break;
            case 'xoataikhoan':
                include "xoataikhoan.php";
                break;
            case 'tracuu': include "tracuu.php"; 
                break;
            default:
                include "trangchu.php";
                break;
                
        }
        ?>
    </main>

    <footer>
        <div class="khoi-duoi-2">
            <div class="k1">
                <p><b>Cửa hàng Đồ Ăn Vặt</b></p>
                <p>Địa chỉ: Hà Nội</p>
            </div>
            <div class="k1">
                <p><b>Bài tập lớn Lập trình Web</b></p>
                <p>Nhóm 5 thành viên</p>
            </div>
        </div>
    </footer>
</body>
</html>