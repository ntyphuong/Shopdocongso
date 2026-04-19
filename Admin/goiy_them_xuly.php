<?php
include_once __DIR__ . "/../TrangTin/cauhinh.php";

$sp_chinh = (int)$_POST['sp_chinh'];
$sp_goiy = (int)$_POST['sp_goiy'];

// tránh chọn trùng
if($sp_chinh == $sp_goiy){
    echo "Không hợp lệ!";
    exit();
}

$connect->query("
    INSERT INTO tbl_goiy(SanPhamChinh, SanPhamGoiY)
    VALUES ($sp_chinh, $sp_goiy)
");

header("Location: index.php?do=goiy");