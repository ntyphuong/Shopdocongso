<?php
<?php
include(__DIR__ . "/../TrangTin/cauhinh.php");
include(__DIR__ . "/../TrangTin/thuvien.php");
?>

// Lấy dữ liệu
$HoVaTen = trim($_POST['HoVaTen']);
$TenDangNhap = trim($_POST['TenDangNhap']);
$MatKhau = trim($_POST['MatKhau']);
$XacNhanMatKhau = trim($_POST['XacNhanMatKhau']);

// Validate
if($HoVaTen == "")
    ThongBaoLoi("Họ và tên không được bỏ trống!");
elseif($TenDangNhap == "")
    ThongBaoLoi("Tên đăng nhập không được bỏ trống!");
elseif($MatKhau == "")
    ThongBaoLoi("Mật khẩu không được bỏ trống!");
elseif($MatKhau != $XacNhanMatKhau)
    ThongBaoLoi("Xác nhận mật khẩu không đúng!");
else
{
    // KIỂM TRA TRÙNG
    $sql_check = "SELECT * FROM tbl_nguoidung WHERE TenDangNhap='$TenDangNhap'";
    $kq = $connect->query($sql_check);

    if($kq->num_rows > 0){
        ThongBaoLoi("Tên đăng nhập đã tồn tại!");
        exit();
    }

    // MÃ HÓA
    $MatKhau = md5($MatKhau);

    // THÊM USER (MẶC ĐỊNH LÀ KHÁCH = 2)
    $sql = "INSERT INTO tbl_nguoidung
            (TenNguoiDung, TenDangNhap, MatKhau, QuyenHan, Khoa)
            VALUES ('$HoVaTen','$TenDangNhap','$MatKhau',2,0)";

    if($connect->query($sql)){
        ThongBao("Đăng ký thành công!");
    } else {
        ThongBaoLoi("Lỗi đăng ký!");
    }
}
?>