<?php
session_start();
include("cauhinh.php");

$MaNguoiDung = $_POST['MaNguoiDung'];
$MatKhauCu = md5($_POST['MatKhauCu']);
$MatKhauMoi = md5($_POST['MatKhauMoi']);
$XacNhan = md5($_POST['XacNhanMatKhauMoi']);
// Kiểm tra mật khẩu mới và xác nhận có khớp không
if ($MatKhauMoi != $XacNhan) {
    echo "<script>alert('Mật khẩu xác nhận không khớp!'); window.history.back();</script>";
    exit();
}
// Kiểm tra mật khẩu cũ có đúng không
$sql = "SELECT * FROM tbl_nguoidung 
        WHERE MaNguoiDung='$MaNguoiDung' AND MatKhau='$MatKhauCu'";
$result = mysqli_query($connect, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Mật khẩu cũ không đúng!'); window.history.back();</script>";
    exit();
}
// Cập nhật mật khẩu mới
$sql_update = "UPDATE tbl_nguoidung 
               SET MatKhau='$MatKhauMoi' 
               WHERE MaNguoiDung='$MaNguoiDung'";

if (mysqli_query($connect, $sql_update)) {
    echo "<script>alert('Đổi mật khẩu thành công!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Lỗi khi cập nhật!'); window.history.back();</script>";
}
?>