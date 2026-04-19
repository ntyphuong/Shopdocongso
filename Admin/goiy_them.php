<h2>Thêm gợi ý phối đồ</h2>

<form action="goiy_them_xuly.php" method="post">

<label>Sản phẩm chính:</label>
<select name="sp_chinh">
<?php
$ds = $connect->query("SELECT * FROM tbl_sanpham");
while($row = $ds->fetch_array()){
    echo "<option value='{$row['IdSanPham']}'>{$row['TenSanPham']}</option>";
}
?>
</select>

<label>Sản phẩm gợi ý:</label>
<select name="sp_goiy">
<?php
$ds = $connect->query("SELECT * FROM tbl_sanpham");
while($row = $ds->fetch_array()){
    echo "<option value='{$row['IdSanPham']}'>{$row['TenSanPham']}</option>";
}
?>
</select>

<input type="submit" value="Thêm">

</form>