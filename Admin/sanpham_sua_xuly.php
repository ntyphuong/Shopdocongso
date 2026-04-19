<?php
include_once "cauhinh.php";

$IdSanPham = $_POST['IdSanPham'];
$TenSanPham = $_POST['TenSanPham'];
$IdDanhMuc = $_POST['IdDanhMuc'];
$DonGia = $_POST['DonGia'];
$GiaGiam = $_POST['GiaGiam'];
$SoLuong = $_POST['SoLuong'];
$MoTa = $_POST['MoTa'];
$ChatLieu = $_POST['ChatLieu'];

// 🔥 CÓ UP ẢNH MỚI
if($_FILES['HinhAnh']['name'] != ""){

    $tenAnh = time() . "_" . $_FILES['HinhAnh']['name'];
    $path = "Admin/images/" . $tenAnh;

    move_uploaded_file($_FILES['HinhAnh']['tmp_name'], $path);

    $sql = "UPDATE tbl_sanpham SET
    TenSanPham='$TenSanPham',
    IdDanhMuc='$IdDanhMuc',
    DonGia='$DonGia',
    GiaGiam='$GiaGiam',
    SoLuong='$SoLuong',
    MoTa='$MoTa',
    ChatLieu='$ChatLieu',
    HinhAnh='$path'
    WHERE IdSanPham='$IdSanPham'";

} else {

    // 🔥 KHÔNG ĐỔI ẢNH
    $sql = "UPDATE tbl_sanpham SET
    TenSanPham='$TenSanPham',
    IdDanhMuc='$IdDanhMuc',
    DonGia='$DonGia',
    GiaGiam='$GiaGiam',
    SoLuong='$SoLuong',
    MoTa='$MoTa',
    ChatLieu='$ChatLieu'
    WHERE IdSanPham='$IdSanPham'";
}

// DEBUG
if(!$connect->query($sql)){
    die("Lỗi SQL: " . $connect->error);
}

header("Location: index.php?do=sanpham");
exit();
?>