<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include_once "cauhinh.php";
include_once "thuvien.php";

// 🔒 CHƯA LOGIN
if(!isset($_SESSION['MaND'])){
    echo "<p style='color:red;'>Bạn cần đăng nhập để xem giỏ hàng!</p>";
    exit();
}

$MaND = $_SESSION['MaND'];
?>

<h2 style="margin-bottom:20px;">🛒 Giỏ hàng</h2>

<div class="product-grid">

<?php
$sql = "SELECT sp.* 
        FROM tbl_giohang gh
        JOIN tbl_sanpham sp ON gh.IdSanPham = sp.IdSanPham
        WHERE gh.MaNguoiDung = $MaND";

$ds = $connect->query($sql);

if(!$ds || $ds->num_rows == 0){
    echo "<p>Giỏ hàng trống.</p>";
} else {

while($row = $ds->fetch_array()){

    $giagoc = (int)$row['DonGia'];
    $giagiam = (int)$row['GiaGiam'];
?>

<div class="product-card">

    <a href="index.php?do=sanpham_chitiet&id=<?php echo $row['IdSanPham']; ?>">
        <img src="<?php echo $row['HinhAnh']; ?>">
    </a>

    <div class="product-name"><?php echo $row['TenSanPham']; ?></div>

    <div class="price">
        <?php if($giagiam > 0){ ?>
            <span class="old-price"><?php echo number_format($giagoc); ?>đ</span>
            <span class="new-price"><?php echo number_format($giagiam); ?>đ</span>
        <?php } else { ?>
            <span class="new-price"><?php echo number_format($giagoc); ?>đ</span>
        <?php } ?>
    </div>

    <!-- 🔥 NÚT XOÁ -->
    <div class="product-action">
        <a href="giohang_xoa.php?id=<?php echo $row['IdSanPham']; ?>" style="color:red;">
            ❌ Xoá
        </a>
    </div>

</div>

<?php } } ?>

</div>