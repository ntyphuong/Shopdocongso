<?php
$id = $_GET['id'];

$sql = "SELECT * FROM tbl_danhmuc WHERE IdDanhMuc = $id";
$result = $connect->query($sql);
$row = $result->fetch_array();
?>

<h3>Sửa danh mục</h3>

<form action="index.php?do=danhmuc_sua_xuly" method="post">

<input type="hidden" name="IdDanhMuc" value="<?php echo $row['IdDanhMuc']; ?>">

<input type="text" name="TenDanhMuc"
       value="<?php echo $row['TenDanhMuc']; ?>" required>

<br><br>
<button type="submit">Cập nhật</button>

</form>
