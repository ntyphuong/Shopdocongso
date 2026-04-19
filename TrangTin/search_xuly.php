<?php
if(!isset($_SESSION)){
    session_start();
}

include_once "cauhinh.php";
include_once "thuvien.php";

$keyword = isset($_POST['search']) ? trim($_POST['search']) : "";

if($keyword == ""){
    echo "<p>Vui lòng nhập từ khóa tìm kiếm!</p>";
    exit();
}

// 🔥 CHỐNG SQL INJECTION
$keyword = $connect->real_escape_string($keyword);

// 🔥 QUERY
$sql = "SELECT * FROM tbl_sanpham 
        WHERE TenSanPham LIKE '%$keyword%'
        ORDER BY IdSanPham DESC";

$danhsach = $connect->query($sql);

if(!$danhsach){
    die("Lỗi SQL: " . $connect->error);
}
?>

<h2 style="margin-bottom:20px;">
    Kết quả tìm kiếm: "<span style="color:red;"><?php echo $keyword; ?></span>"
</h2>

<div class="product-grid">

<?php
if($danhsach->num_rows == 0){
    echo "<p>Không tìm thấy sản phẩm nào!</p>";
}

while ($row = $danhsach->fetch_array(MYSQLI_ASSOC)) {

    $giagoc = $row['DonGia'];
    $giam = isset($row['TiLeGiamGia']) ? $row['TiLeGiamGia'] : 0;

    $giaban = $giagoc - (($giam / 100) * $giagoc);
?>

<div class="product-card">

    <!-- SALE -->
    <?php if($giam > 0){ ?>
        <div class="sale">-<?php echo $giam; ?>%</div>
    <?php } ?>

    <!-- IMAGE -->
    <a href="index.php?do=sanpham_chitiet&id=<?php echo $row['IdSanPham']; ?>">
        <img src="<?php echo $row['HinhAnh']; ?>">
    </a>

    <!-- NAME -->
    <div class="product-name">
        <?php echo $row['TenSanPham']; ?>
    </div>

    <!-- PRICE -->
    <div class="price">
        <?php if($giam > 0){ ?>
            <span class="old-price"><?php echo number_format($giagoc); ?>đ</span>
            <span class="new-price"><?php echo number_format($giaban); ?>đ</span>
        <?php } else { ?>
            <span class="new-price"><?php echo number_format($giagoc); ?>đ</span>
        <?php } ?>
    </div>

</div>

<?php } ?>

</div>