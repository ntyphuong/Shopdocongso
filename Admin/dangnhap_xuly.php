<?php
session_start();

// ✅ include đúng
include(__DIR__ . "/../TrangTin/cauhinh.php");
include(__DIR__ . "/../TrangTin/thuvien.php");

$TenDangNhap = trim($_POST['TenDangNhap']);
$MatKhau = trim($_POST['MatKhau']);

if($TenDangNhap == ""){
    echo "Thiếu tên đăng nhập";
    exit();
}

if($MatKhau == ""){
    echo "Thiếu mật khẩu";
    exit();
}

// ✅ mã hóa
$MatKhau = md5($MatKhau);

$sql = "SELECT * FROM tbl_nguoidung 
        WHERE TenDangNhap='$TenDangNhap' 
        AND MatKhau='$MatKhau'";

$kq = $connect->query($sql);

if($kq && $kq->num_rows > 0){

    $row = $kq->fetch_array();

    $_SESSION['MaND'] = $row['MaNguoiDung'];
    $_SESSION['HoTen'] = $row['TenNguoiDung'];
    $_SESSION['QuyenHan'] = $row['QuyenHan'];

    // 🔥 PHÂN QUYỀN
    if($row['QuyenHan'] == 1){
        header("Location: ../Admin/index.php");
    } else {
        header("Location: ../TrangTin/index.php");
    }

    exit();

} else {
    echo "Sai tài khoản hoặc mật khẩu";
}
?>