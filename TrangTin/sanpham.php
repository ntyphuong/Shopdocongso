<h2>Tất cả sản phẩm</h2>

<?php
$sql = "SELECT * FROM tbl_sanpham ORDER BY IdSanPham DESC";
$ds = $connect->query($sql);
?>

<div class="product-grid">

<?php while($row = $ds->fetch_array()){ ?>

<div class="product-card">
    <a href="index.php?do=sanpham_chitiet&id=<?php echo $row['IdSanPham']; ?>">
        <img src="<?php echo $row['HinhAnh']; ?>">
    </a>

    <div class="product-name"><?php echo $row['TenSanPham']; ?></div>

    <div class="price">
        <?php if($row['GiaGiam'] > 0){ ?>
            <span class="old-price"><?php echo number_format($row['DonGia']); ?>đ</span>
            <span class="new-price"><?php echo number_format($row['GiaGiam']); ?>đ</span>
        <?php } else { ?>
            <span class="new-price"><?php echo number_format($row['DonGia']); ?>đ</span>
        <?php } ?>
    </div>
</div>

<?php } ?>

</div>