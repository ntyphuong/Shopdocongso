<?php
session_start();
include("cauhinh.php");

$MaND = $_SESSION['MaND'];
$IdSP = $_GET['id'];

$connect->query("
    INSERT INTO tbl_yeuthich(MaNguoiDung,IdSanPham)
    VALUES($MaND,$IdSP)
");

header("Location: yeuthich.php");