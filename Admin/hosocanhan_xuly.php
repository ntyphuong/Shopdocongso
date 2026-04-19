<?php
include_once "cauhinh.php";

$id = $_POST['MaNguoiDung'];
$Ten = $_POST['TenNguoiDung'];
$MatKhauMoi = $_POST['MatKhauMoi'];

// 🔥 UPDATE TÊN
$sql = "UPDATE tbl_nguoidung SET
        TenNguoiDung = '$Ten'
        WHERE MaNguoiDung = $id";

if(!$connect->query($sql)){
    die("Lỗi SQL: " . $connect->error);
}

// 🔥 NẾU ĐỔI MẬT KHẨU
if($MatKhauMoi != ""){
    
    $mk = md5($MatKhauMoi);

    $connect->query("UPDATE tbl_nguoidung SET
        MatKhau = '$mk'
        WHERE MaNguoiDung = $id");
}

header("Location: index.php?do=hosocanhan");
exit();
?>