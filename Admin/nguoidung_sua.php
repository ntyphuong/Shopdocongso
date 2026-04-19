<?php
$id = (int)$_GET['id'];

$sql = "SELECT * FROM tbl_nguoidung WHERE MaNguoiDung = $id";
$result = $connect->query($sql);

if(!$result || $result->num_rows == 0){
    echo "Không tìm thấy người dùng!";
    exit();
}

$row = $result->fetch_array(MYSQLI_ASSOC);
?>

<h3>Sửa người dùng</h3>

<form action="index.php?do=nguoidung_sua_xuly" method="post">

<input type="hidden" name="MaNguoiDung" value="<?php echo $row['MaNguoiDung']; ?>">

<table class="Form">

<tr>
    <td>Họ và tên:</td>
    <td><input type="text" name="TenNguoiDung"
        value="<?php echo $row['TenNguoiDung']; ?>" required></td>
</tr>

<tr>
    <td>Tên đăng nhập:</td>
    <td><input type="text"
        value="<?php echo $row['TenDangNhap']; ?>" disabled></td>
</tr>

<tr>
    <td>Quyền:</td>
    <td>
        <select name="QuyenHan">
            <option value="1" <?php if($row['QuyenHan']==1) echo "selected"; ?>>Admin</option>
            <option value="2" <?php if($row['QuyenHan']==2) echo "selected"; ?>>User</option>
        </select>
    </td>
</tr>

<tr>
    <td>Mật khẩu mới:</td>
    <td><input type="password" name="MatKhauMoi"></td>
</tr>

</table>

<br>
<button type="submit">Cập nhật</button>

</form>