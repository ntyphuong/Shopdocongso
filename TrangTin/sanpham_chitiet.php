<?php
// 🔥 LẤY ID AN TOÀN
$IdSanPham = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($IdSanPham <= 0){
    echo "Không tìm thấy sản phẩm!";
    exit();
}

// 🔥 LẤY THÔNG TIN SẢN PHẨM
$sql = "SELECT A.*, B.TenDanhMuc
        FROM tbl_sanpham A
        JOIN tbl_danhmuc B ON A.IdDanhMuc = B.IdDanhMuc
        WHERE A.IdSanPham = $IdSanPham";

$result = $connect->query($sql);

if(!$result || $result->num_rows == 0){
    echo "Sản phẩm không tồn tại!";
    exit();
}

$dong = $result->fetch_array(MYSQLI_ASSOC);
$IdDanhMuc = (int)$dong['IdDanhMuc'];

// 🔥 TĂNG LƯỢT XEM
$connect->query("UPDATE tbl_sanpham SET LuotXem = LuotXem + 1 WHERE IdSanPham = $IdSanPham");
?>

<!-- ================= CHI TIẾT ================= -->
<div class="product-detail">

    <h2><?php echo $dong['TenSanPham']; ?></h2>

    <p><b>Danh mục:</b> <?php echo $dong['TenDanhMuc']; ?></p>

    <img src="<?php echo $dong['HinhAnh']; ?>" width="300">

    <div class="price">
        <?php if($dong['GiaGiam'] > 0){ ?>
            <span class="old-price"><?php echo number_format($dong['DonGia']); ?>đ</span>
            <span class="new-price"><?php echo number_format($dong['GiaGiam']); ?>đ</span>
        <?php } else { ?>
            <span class="new-price"><?php echo number_format($dong['DonGia']); ?>đ</span>
        <?php } ?>
    </div>

    <p><b>Số lượng:</b> <?php echo $dong['SoLuong']; ?></p>
    <p><b>Chất liệu:</b> <?php echo $dong['ChatLieu']; ?></p>

    <p><?php echo $dong['MoTa']; ?></p>

    <div class="product-action">
        <a href="giohang_them.php?id=<?php echo $IdSanPham; ?>">🛒 Thêm giỏ</a>
        <a href="yeuthich_them.php?id=<?php echo $IdSanPham; ?>">❤️ Yêu thích</a>
    </div>

</div>

<!-- ================= GỢI Ý ================= -->
<h3 style="margin-top:40px;">🔥 Gợi ý phối đồ</h3>

<div class="product-grid">

<?php
// 🔥 LẤY GỢI Ý
$suggest = $connect->query("
    SELECT sp.* 
    FROM tbl_goiy g
    JOIN tbl_sanpham sp ON g.SanPhamGoiY = sp.IdSanPham
    WHERE g.SanPhamChinh = $IdSanPham
");

// fallback
if(!$suggest || $suggest->num_rows == 0){
    $suggest = $connect->query("
        SELECT * FROM tbl_sanpham 
        WHERE IdDanhMuc = $IdDanhMuc 
        AND IdSanPham != $IdSanPham 
        LIMIT 4
    ");
}

if($suggest && $suggest->num_rows > 0){
    while($sp = $suggest->fetch_array()){
        $giagoc = (int)$sp['DonGia'];
        $giagiam = (int)$sp['GiaGiam'];

        echo '<div class="product-card">

            <a href="index.php?do=sanpham_chitiet&id='.$sp['IdSanPham'].'">
                <img src="'.$sp['HinhAnh'].'">
            </a>

            <div class="product-name">
                '.$sp['TenSanPham'].'
            </div>

            <div class="price">';

        if($giagiam > 0){
            echo '<span class="old-price">'.number_format($giagoc).'đ</span>
                  <span class="new-price">'.number_format($giagiam).'đ</span>';
        } else {
            echo '<span class="new-price">'.number_format($giagoc).'đ</span>';
        }

        echo '</div>

            <div class="product-action">
                <a href="giohang_them.php?id='.$sp['IdSanPham'].'">🛒</a>
                <a href="yeuthich_them.php?id='.$sp['IdSanPham'].'">❤️</a>
            </div>

        </div>';
    }
} else {
    echo "<p>Không có sản phẩm gợi ý.</p>";
}
?>

</div>