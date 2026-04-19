<?php
session_start();
include_once "cauhinh.php";

$id = $_GET['id'];
$trangthai = $_GET['trangthai'];

$connect->query("
    UPDATE tbl_datlich 
    SET TrangThai = $trangthai 
    WHERE Id = $id
");

header("Location: index.php?do=datlich");