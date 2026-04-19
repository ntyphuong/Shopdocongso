<?php
$sql = "SELECT * FROM tbl_danhmuc ORDER BY IdDanhMuc DESC";
$ds = $connect->query($sql);
?>

<h3>Danh sách danh mục</h3>

<table class="DanhSach">
<tr>
    <th>STT</th>
    <th>Tên danh mục</th>
    <th colspan="2">Hành động</th>
</tr>

<?php
$stt = 1;
while($row = $ds->fetch_array()){
?>
<tr>
    <td><?php echo $stt++; ?></td>
    <td><?php echo $row['TenDanhMuc']; ?></td>

    <td>
        <a href="index.php?do=danhmuc_sua&id=<?php echo $row['IdDanhMuc']; ?>">
            Sửa
        </a>
    </td>

    <td>
        <a href="index.php?do=danhmuc_xoa&id=<?php echo $row['IdDanhMuc']; ?>"
           onclick="return confirm('Xóa danh mục này?')">
            Xóa
        </a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php?do=danhmuc_them">+ Thêm danh mục</a>