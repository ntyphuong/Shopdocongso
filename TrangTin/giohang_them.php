<?php
session_start();
include_once "cauhinh.php";

if(!isset($_SESSION['MaND'])){
    header("Location: ../Admin/dangnhap.php");
    exit();
}

$MaND = $_SESSION['MaND'];
$IdSanPham = $_GET['id'];

// ❗ tránh thêm trùng
$check = $connect->query("
    SELECT * FROM tbl_giohang 
    WHERE MaNguoiDung = $MaND AND IdSanPham = $IdSanPham
");

if($check->num_rows == 0){
    $connect->query("
        INSERT INTO tbl_giohang(MaNguoiDung, IdSanPham)
        VALUES ($MaND, $IdSanPham)
    ");
}

header("Location: index.php?do=giohang");