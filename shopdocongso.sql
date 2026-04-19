-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.43 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for shopdocongso
CREATE DATABASE IF NOT EXISTS `shopdocongso` /*!40100 DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `shopdocongso`;

-- Dumping structure for table shopdocongso.tbl_danhmuc
CREATE TABLE IF NOT EXISTS `tbl_danhmuc` (
  `IdDanhMuc` int NOT NULL AUTO_INCREMENT,
  `TenDanhMuc` varchar(100) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`IdDanhMuc`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table shopdocongso.tbl_datlich
CREATE TABLE IF NOT EXISTS `tbl_datlich` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `MaNguoiDung` int DEFAULT NULL,
  `NgayHen` date DEFAULT NULL,
  `GhiChu` text COLLATE utf8mb3_unicode_ci,
  `TrangThai` int DEFAULT '0',
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table shopdocongso.tbl_giohang
CREATE TABLE IF NOT EXISTS `tbl_giohang` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `MaNguoiDung` int DEFAULT NULL,
  `IdSanPham` int DEFAULT NULL,
  `SoLuong` int DEFAULT '1',
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table shopdocongso.tbl_goiy
CREATE TABLE IF NOT EXISTS `tbl_goiy` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `SanPhamChinh` int DEFAULT NULL,
  `SanPhamGoiY` int DEFAULT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table shopdocongso.tbl_nguoidung
CREATE TABLE IF NOT EXISTS `tbl_nguoidung` (
  `MaNguoiDung` int NOT NULL AUTO_INCREMENT,
  `TenNguoiDung` varchar(50) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `TenDangNhap` varchar(50) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `MatKhau` varchar(100) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `QuyenHan` tinyint DEFAULT NULL,
  `Khoa` tinyint DEFAULT '0',
  PRIMARY KEY (`MaNguoiDung`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table shopdocongso.tbl_sanpham
CREATE TABLE IF NOT EXISTS `tbl_sanpham` (
  `IdSanPham` int NOT NULL AUTO_INCREMENT,
  `TenSanPham` varchar(200) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `IdDanhMuc` int DEFAULT NULL,
  `HinhAnh` varchar(200) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `DonGia` int DEFAULT NULL,
  `MoTa` text COLLATE utf8mb3_unicode_ci,
  `SoLuong` int DEFAULT NULL,
  `ChatLieu` varchar(200) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `LuotXem` int DEFAULT '0',
  `GiaGiam` int DEFAULT '0',
  PRIMARY KEY (`IdSanPham`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table shopdocongso.tbl_yeuthich
CREATE TABLE IF NOT EXISTS `tbl_yeuthich` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `MaNguoiDung` int DEFAULT NULL,
  `IdSanPham` int DEFAULT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Data exporting was unselected.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
