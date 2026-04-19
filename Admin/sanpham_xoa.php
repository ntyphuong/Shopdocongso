<?php
$id = $_GET['id'];
$connect->query("DELETE FROM tbl_sanpham WHERE IdSanPham=$id");
header("Location: index.php?do=sanpham");
?>