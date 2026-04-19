<?php
include_once "cauhinh.php";

$TenSanPham = $_POST['TenSanPham'];
$IdDanhMuc = $_POST['IdDanhMuc'];
$MoTa = $_POST['MoTa'];
$ChatLieu = $_POST['ChatLieu'];
$DonGia = $_POST['DonGia'];
$SoLuong = $_POST['SoLuong'];

$GiaGiam = ($_POST['GiaGiam'] == "") ? 0 : $_POST['GiaGiam'];

$tenAnh = time() . "_" . $_FILES['HinhAnh']['name'];
$path = "images/" . $tenAnh; // 🔥 FIX Ở ĐÂY

move_uploaded_file($_FILES['HinhAnh']['tmp_name'], $path);


$sql = "INSERT INTO tbl_sanpham
(TenSanPham,IdDanhMuc,HinhAnh,DonGia,GiaGiam,MoTa,SoLuong,ChatLieu)
VALUES
('$TenSanPham','$IdDanhMuc','$path','$DonGia','$GiaGiam','$MoTa','$SoLuong','$ChatLieu')";


if(!$connect->query($sql)){
    die("Lỗi SQL: " . $connect->error);
}

header("Location: index.php?do=sanpham");
exit();
?>