<?php
include_once "cauhinh.php";

$id = $_POST['MaNguoiDung'];
$Ten = $_POST['TenNguoiDung'];
$Quyen = $_POST['QuyenHan'];
$MatKhauMoi = $_POST['MatKhauMoi'];

// UPDATE
$sql = "UPDATE tbl_nguoidung SET
        TenNguoiDung='$Ten',
        QuyenHan='$Quyen'
        WHERE MaNguoiDung=$id";

if(!$connect->query($sql)){
    die("Lỗi SQL: " . $connect->error);
}

// ĐỔI MẬT KHẨU
if($MatKhauMoi != ""){
    $mk = md5($MatKhauMoi);

    $connect->query("UPDATE tbl_nguoidung
        SET MatKhau='$mk'
        WHERE MaNguoiDung=$id");
}

header("Location: index.php?do=nguoidung");
exit();
?>