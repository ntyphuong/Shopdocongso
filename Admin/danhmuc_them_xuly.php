<?php
include_once "cauhinh.php";

$TenDanhMuc = $_POST['TenDanhMuc'];

$sql = "INSERT INTO tbl_danhmuc (TenDanhMuc)
        VALUES ('$TenDanhMuc')";

if(!$connect->query($sql)){
    die("Lỗi SQL: " . $connect->error);
}

header("Location: index.php?do=danhmuc");
exit();
?>