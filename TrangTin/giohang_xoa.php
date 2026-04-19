<?php
session_start();
include_once "cauhinh.php";

if(!isset($_SESSION['MaND'])){
    header("Location: index.php");
    exit();
}

$MaND = $_SESSION['MaND'];
$IdSanPham = $_GET['id'];

$connect->query("
    DELETE FROM tbl_giohang 
    WHERE MaNguoiDung = $MaND AND IdSanPham = $IdSanPham
");

header("Location: index.php?do=giohang");