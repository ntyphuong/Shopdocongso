<h2>Sản phẩm giảm giá 🔥</h2>

<?php
$sql = "SELECT * FROM tbl_sanpham WHERE GiaGiam > 0";
$ds = $connect->query($sql);
?>

<div class="product-grid">

<?php while($row = $ds->fetch_array()){ ?>

<div class="product-card">
    <img src="<?php echo $row['HinhAnh']; ?>">
    <p><?php echo $row['TenSanPham']; ?></p>

    <span class="old-price"><?php echo number_format($row['DonGia']); ?>đ</span>
    <span class="new-price"><?php echo number_format($row['GiaGiam']); ?>đ</span>
</div>

<?php } ?>

</div>