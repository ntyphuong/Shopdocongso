<?php
include_once "cauhinh.php";

$id = $_POST['IdDanhMuc'];
$TenDanhMuc = $_POST['TenDanhMuc'];

$sql = "UPDATE tbl_danhmuc SET
        TenDanhMuc='$TenDanhMuc'
        WHERE IdDanhMuc='$id'";

if(!$connect->query($sql)){
    die("Lỗi SQL: " . $connect->error);
}

header("Location: index.php?do=danhmuc");
exit();
?>