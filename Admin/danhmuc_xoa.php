<?php
include_once "cauhinh.php";

$id = $_GET['id'];

$connect->query("DELETE FROM tbl_danhmuc WHERE IdDanhMuc=$id");

header("Location: index.php?do=danhmuc");
exit();
?>