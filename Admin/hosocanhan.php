<?php
$sql = "SELECT * FROM tbl_nguoidung WHERE MaNguoiDung = " . $_SESSION['MaND'];

$danhsach = $connect->query($sql);

if (!$danhsach) {
    die("Lỗi SQL: " . $connect->error);
}

$dong = $danhsach->fetch_array(MYSQLI_ASSOC);
?>

<h3>Hồ sơ cá nhân</h3>

<form action="index.php?do=hosocanhan_xuly" method="post">

<input type="hidden" name="MaNguoiDung" value="<?php echo $dong['MaNguoiDung']; ?>">

<table class="Form">

<tr>
    <td>Họ và tên:</td>
    <td>
        <input type="text" name="TenNguoiDung"
        value="<?php echo $dong['TenNguoiDung']; ?>" required>
    </td>
</tr>

<tr>
    <td>Tên đăng nhập:</td>
    <td>
        <input type="text"
        value="<?php echo $dong['TenDangNhap']; ?>" disabled>
    </td>
</tr>

<tr>
    <td>Mật khẩu mới:</td>
    <td>
        <input type="password" name="MatKhauMoi"
        placeholder="Không nhập nếu không đổi">
    </td>
</tr>

</table>

<br>
<button type="submit">Cập nhật</button>

</form>