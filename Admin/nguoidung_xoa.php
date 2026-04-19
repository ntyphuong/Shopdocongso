<?php
include_once "cauhinh.php";

$id = (int)$_GET['id'];

// ❌ KHÔNG CHO XÓA CHÍNH MÌNH
if($id == $_SESSION['MaND']){
    echo "Không thể xóa chính bạn!";
    exit();
}

$connect->query("DELETE FROM tbl_nguoidung WHERE MaNguoiDung=$id");

header("Location: index.php?do=nguoidung");
exit();
?>