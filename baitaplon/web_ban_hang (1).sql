-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 03:54 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_ban_hang`
--

-- --------------------------------------------------------

--
-- Table structure for table `danh_muc`
--

CREATE TABLE `danh_muc` (
  `id` int NOT NULL,
  `ten_danh_muc` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `danh_muc`
--

INSERT INTO `danh_muc` (`id`, `ten_danh_muc`) VALUES
(1, 'Trà sữa'),
(2, 'Đồ ăn vặt');

-- --------------------------------------------------------

--
-- Table structure for table `don_hang`
--

CREATE TABLE `don_hang` (
  `id` int NOT NULL,
  `ten_khach` varchar(100) NOT NULL,
  `sdt` varchar(15) NOT NULL,
  `dia_chi` varchar(255) NOT NULL,
  `ten_sp` varchar(150) NOT NULL,
  `so_luong` int NOT NULL,
  `tong_tien` int NOT NULL,
  `trang_thai` varchar(50) DEFAULT 'Chờ duyệt'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `id` int NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(50) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `vai_tro` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`id`, `ten_dang_nhap`, `mat_khau`, `ho_ten`, `vai_tro`) VALUES
(1, 'admin', '123', 'Quản Trị Viên', 1),
(2, 'khach', '123', 'Bui Tuan Anh', 0);

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

CREATE TABLE `san_pham` (
  `id` int NOT NULL,
  `ten_sp` varchar(150) NOT NULL,
  `gia` int NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `mo_ta` text,
  `id_danh_muc` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `san_pham`
--

INSERT INTO `san_pham` (`id`, `ten_sp`, `gia`, `hinh_anh`, `mo_ta`, `id_danh_muc`) VALUES
(1, 'Trà sữa trân châu', 25000, 'trasua.jpg', 'Trà sữa thơm béo, nhiều trân châu', 1),
(2, 'Bánh tráng trộn', 20000, 'banhtrang.jpg', 'Bánh tráng Tây Ninh đầy đủ topping', 2),
(3, 'khoai America ', 20000, 'Gemini_Generated_Image_fbee67df65820f53 (3).png', 'củ khoai được trồng ở mĩ gọt vỏ ở pháp cắt ở trung quốc và chiên ở Việt Nam', 1),
(4, 'trà chanh', 15000, 'Gemini_Generated_Image_fbee67df65820f53 (8).png', 'chanh vàng châu phi', 1),
(5, 'chân đà điểu mini sả tắc', 45000, 'Gemini_Generated_Image_fbee67df65820f53 (7).png', 'chân đà điểu mini thơm ngon ', 2),
(6, 'xúc xich rán', 30000, 'Gemini_Generated_Image_fbee67df65820f53 (6).png', 'xúc xích ponnie 99% thịt\r\n', 2),
(7, 'pizza Việt Nam', 35000, 'Gemini_Generated_Image_fbee67df65820f53 (5).png', 'Pizza Việt Nam được sản xuất tại Việt Nam', 2),
(8, 'Matcha latte', 40000, 'Gemini_Generated_Image_fbee67df65820f53 (1).png', 'được làm từ sữa của những chú bò mông cổ và lá trà trên đỉnh núi phú sĩ', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
