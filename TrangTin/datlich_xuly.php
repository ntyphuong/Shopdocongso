<?php
session_start();
include_once "cauhinh.php";

if(!isset($_SESSION['MaND'])){
    header("Location: index.php");
    exit();
}

$MaND = $_SESSION['MaND'];
$NgayHen = $_POST['NgayHen'];
$GhiChu = $_POST['GhiChu'];

$sql = "INSERT INTO tbl_datlich(MaNguoiDung, NgayHen, GhiChu, TrangThai)
        VALUES ($MaND, '$NgayHen', '$GhiChu', 0)";

$connect->query($sql);

header("Location: index.php?do=datlich");