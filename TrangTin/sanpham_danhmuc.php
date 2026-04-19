<h2>Sản phẩm theo danh mục</h2>

<?php
$id = $_GET['id'];

$sql = "SELECT * FROM tbl_sanpham WHERE IdDanhMuc = $id";
$ds = $connect->query($sql);
?>

<div class="product-grid">

<?php while($row = $ds->fetch_array()){ ?>

<div class="product-card">
    <img src="<?php echo $row['HinhAnh']; ?>">
    <p><?php echo $row['TenSanPham']; ?></p>
</div>

<?php } ?>

</div>