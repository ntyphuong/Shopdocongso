<h3>Thêm sản phẩm</h3>
<form enctype="multipart/form-data" action="index.php?do=sanpham_them_xuly" method="post">
<table>

<tr>
<td>Tên sản phẩm:</td>
<td><input type="text" name="TenSanPham"></td>
</tr>

<tr>
<td>Danh mục:</td>
<td>
<select name="IdDanhMuc">
<option value="">--Chọn--</option>
<?php
$sql = "SELECT * FROM tbl_danhmuc";
$ds = $connect->query($sql);
while($d = $ds->fetch_array()){
    echo "<option value='".$d['IdDanhMuc']."'>".$d['TenDanhMuc']."</option>";
}
?>
</select>
</td>
</tr>

<tr>
<td>Mô tả:</td>
<td><textarea name="MoTa"></textarea></td>
</tr>

<tr>
<td>Chất liệu:</td>
<td><input type="text" name="ChatLieu"></td>
</tr>

<tr>
<td>Giá:</td>
<td><input type="text" name="DonGia"></td>
</tr>

<tr>
<td>Số lượng:</td>
<td><input type="text" name="SoLuong"></td>
</tr>

<tr>
<td>Hình:</td>
<td><input type="file" name="HinhAnh"></td>
</tr>

<tr>
<td>Giá giảm:</td>
<td><input type="text" name="GiaGiam"></td>
</tr>

</table>
<button type="submit">Thêm</button>
</form>