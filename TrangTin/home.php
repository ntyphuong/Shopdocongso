<h2 style="text-align:center; margin:25px 0;">SẢN PHẨM MỚI</h2>

<div class="product-grid">

<?php
$sql = "SELECT * FROM tbl_sanpham ORDER BY IdSanPham DESC LIMIT 8";
$ds = $connect->query($sql);

if(!$ds){
    echo "Lỗi SQL!";
    exit();
}

while($row = $ds->fetch_array()){

    $giagoc = (int)$row['DonGia'];
    $giagiam = (int)$row['GiaGiam'];

    $phantram = 0;
    if($giagiam > 0 && $giagoc > 0){
        $phantram = round((($giagoc - $giagiam) / $giagoc) * 100);
    }
?>

<div class="product-card">

    <!-- SALE -->
    <?php if($giagiam > 0){ ?>
        <div class="sale">-<?php echo $phantram; ?>%</div>
    <?php } ?>

    <!-- IMAGE + OVERLAY -->
    <div class="product-img">

        <a href="index.php?do=sanpham_chitiet&id=<?php echo $row['IdSanPham']; ?>">
            <img src="<?php echo $row['HinhAnh']; ?>">
        </a>

        <!-- 🔥 OVERLAY MỚI -->
        <div class="overlay">
            <a href="index.php?do=sanpham_chitiet&id=<?php echo $row['IdSanPham']; ?>" 
               style="color:white; text-decoration:none;">
               Xem chi tiết
            </a>
        </div>

    </div>

    <!-- NAME -->
    <div class="product-name">
        <?php echo $row['TenSanPham']; ?>
    </div>

    <!-- PRICE -->
    <div class="price">
        <?php if($giagiam > 0){ ?>
            <span class="old-price"><?php echo number_format($giagoc); ?>đ</span>
            <span class="new-price"><?php echo number_format($giagiam); ?>đ</span>
        <?php } else { ?>
            <span class="new-price"><?php echo number_format($giagoc); ?>đ</span>
        <?php } ?>
    </div>

    <!-- ACTION -->
    <div class="product-action">

        <a href="index.php?do=sanpham_chitiet&id=<?php echo $row['IdSanPham']; ?>">
            🔍
        </a>

        <?php if(isset($_SESSION['MaND'])){ ?>
            <a href="giohang_them.php?id=<?php echo $row['IdSanPham']; ?>">🛒</a>
            <a href="yeuthich_them.php?id=<?php echo $row['IdSanPham']; ?>">❤️</a>
        <?php } ?>

    </div>

</div>

<?php } ?>

</div>

<!-- 🔥 XEM THÊM -->
<div style="text-align:center; margin:30px 0;">
    <a href="index.php?do=sanpham" 
       style="padding:10px 20px; background:black; color:white; text-decoration:none;">
        Xem tất cả sản phẩm →
    </a>
</div>