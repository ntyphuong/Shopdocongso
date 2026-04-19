<?php
include_once "cauhinh.php";

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";

if($keyword == "") exit();

$keyword = $connect->real_escape_string($keyword);

$sql = "SELECT * FROM tbl_sanpham 
        WHERE TenSanPham LIKE '%$keyword%' 
        LIMIT 5";

$result = $connect->query($sql);

while($row = $result->fetch_array()){
?>
<div class="search-item">
    <a href="index.php?do=sanpham_chitiet&id=<?php echo $row['IdSanPham']; ?>">
        <?php echo $row['TenSanPham']; ?>
    </a>
</div>
<?php } ?>