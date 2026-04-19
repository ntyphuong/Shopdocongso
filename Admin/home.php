<h2 class="title">Dashboard</h2>
<p>Xin chào <b><?php echo $_SESSION['HoTen']; ?></b></p>

<!-- ================= THỐNG KÊ ================= -->
<div class="dashboard">

<?php
$sp = $connect->query("SELECT COUNT(*) as tong FROM tbl_sanpham")->fetch_array();
$dm = $connect->query("SELECT COUNT(*) as tong FROM tbl_danhmuc")->fetch_array();
$nd = $connect->query("SELECT COUNT(*) as tong FROM tbl_nguoidung")->fetch_array();
?>

<div class="box black">
    <h3>Sản phẩm</h3>
    <p><?php echo $sp['tong']; ?></p>
</div>

<div class="box gray">
    <h3>Danh mục</h3>
    <p><?php echo $dm['tong']; ?></p>
</div>

<div class="box light">
    <h3>Người dùng</h3>
    <p><?php echo $nd['tong']; ?></p>
</div>

</div>

<!-- ================= SẢN PHẨM MỚI ================= -->
<h3 class="title2">Sản phẩm mới</h3>
<div class="product-admin">

<?php
$new = $connect->query("SELECT * FROM tbl_sanpham ORDER BY IdSanPham DESC LIMIT 4");

while($n = $new->fetch_array()){
?>

<div class="card-admin">
    <img src="<?php echo $n['HinhAnh']; ?>">
    <p><?php echo $n['TenSanPham']; ?></p>
    <p class="price"><?php echo number_format($n['DonGia']); ?> đ</p>
</div>

<?php } ?>
</div>

<!-- ================= SẢN PHẨM GIẢM GIÁ ================= -->
<h3 class="title2">Sản phẩm giảm giá 🔥</h3>
<div class="product-admin">

<?php
// ⚠️ GiaGiam = GIÁ SAU GIẢM (không phải %)
$sale = $connect->query("SELECT * FROM tbl_sanpham WHERE GiaGiam > 0 LIMIT 4");

while($s = $sale->fetch_array()){

    $giagoc = $s['DonGia'];
    $giaban = $s['GiaGiam'];

    // 🔥 tính % giảm cho hiển thị
    if($giagoc > 0){
        $phantram = round((($giagoc - $giaban) / $giagoc) * 100);
    } else {
        $phantram = 0;
    }
?>

<div class="card-admin">
    <img src="<?php echo $s['HinhAnh']; ?>">
    <p><?php echo $s['TenSanPham']; ?></p>

    <p class="old"><?php echo number_format($giagoc); ?> đ</p>
    <p class="new"><?php echo number_format($giaban); ?> đ</p>

    <p style="color:red; font-size:12px;">
        -<?php echo $phantram; ?>%
    </p>
</div>

<?php } ?>
</div>

<!-- ================= XEM NHIỀU ================= -->
<h3 class="title2">Xem nhiều 👀</h3>
<div class="product-admin">

<?php
$view = $connect->query("SELECT * FROM tbl_sanpham ORDER BY LuotXem DESC LIMIT 4");

while($v = $view->fetch_array()){
?>

<div class="card-admin">
    <img src="<?php echo $v['HinhAnh']; ?>">
    <p><?php echo $v['TenSanPham']; ?></p>
    <p>Lượt xem: <?php echo $v['LuotXem']; ?></p>
</div>

<?php } ?>
</div>

<!-- ================= ACTION ================= -->
<h3 class="title2">Chức năng nhanh</h3>
<div class="quick">
    <a href="index.php?do=sanpham_them">+ Thêm sản phẩm</a>
    <a href="index.php?do=sanpham">+ Quản lý sản phẩm</a>
    <a href="index.php?do=danhmuc">+ Danh mục</a>
</div>