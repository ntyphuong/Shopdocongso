<?php
$id = $_GET['id'];

$sql = "SELECT * FROM tbl_sanpham WHERE IdSanPham = $id";
$result = $connect->query($sql);

if (!$result) {
    die("Lỗi SQL: " . $connect->connect_error);
}

$dong = $result->fetch_array(MYSQLI_ASSOC);
?>

<h3>Sửa sản phẩm</h3>

<form action="index.php?do=sanpham_sua_xuly" method="post" enctype="multipart/form-data">
<table class="FormDangBaiViet">

<input type="hidden" name="IdSanPham" value="<?php echo $dong['IdSanPham']; ?>" />

<tr>
    <td>Tên sản phẩm:</td>
    <td><input type="text" name="TenSanPham" value="<?php echo $dong['TenSanPham']; ?>"></td>
</tr>

<tr>
    <td>Danh mục:</td>
    <td>
        <select name="IdDanhMuc">
            <option value="">-- Chọn --</option>
            <?php
            $sql_dm = "SELECT * FROM tbl_danhmuc";
            $ds_dm = $connect->query($sql_dm);

            while($dm = $ds_dm->fetch_array()){
                if($dong['IdDanhMuc'] == $dm['IdDanhMuc']){
                    echo "<option value='".$dm['IdDanhMuc']."' selected>".$dm['TenDanhMuc']."</option>";
                } else {
                    echo "<option value='".$dm['IdDanhMuc']."'>".$dm['TenDanhMuc']."</option>";
                }
            }
            ?>
        </select>
    </td>
</tr>

<tr>
    <td>Mô tả:</td>
    <td><textarea name="MoTa"><?php echo $dong['MoTa']; ?></textarea></td>
</tr>

<tr>
    <td>Chất liệu:</td>
    <td><input type="text" name="ChatLieu" value="<?php echo $dong['ChatLieu']; ?>"></td>
</tr>

<tr>
    <td>Đơn giá:</td>
    <td><input type="text" name="DonGia" value="<?php echo $dong['DonGia']; ?>"></td>
</tr>

<tr>
    <td>Số lượng:</td>
    <td><input type="text" name="SoLuong" value="<?php echo $dong['SoLuong']; ?>"></td>
</tr>

<tr>
    <td>Hình mới:</td>
    <td><input type="file" name="HinhAnh"></td>
</tr>

<tr>
    <td>Giá giảm:</td>
    <td><input type="text" name="GiaGiam" value="<?php echo $dong['GiaGiam']; ?>"></td>
</tr>

</table>

<input type="submit" value="Cập nhật">
</form>