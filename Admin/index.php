<?php
session_start();

// 🔒 CHẶN TRUY CẬP (CHỈ ADMIN)
if(!isset($_SESSION['MaND']) || $_SESSION['QuyenHan'] != 1){
    header("Location: ../TrangTin/index.php?do=dangnhap");
    exit();
}

include_once __DIR__ . "/../TrangTin/cauhinh.php";
include_once __DIR__ . "/../TrangTin/thuvien.php";

// 🔥 DANH SÁCH FILE CHO PHÉP
$allow = [
    "home",

    // sản phẩm
    "sanpham",
    "sanpham_them",
    "sanpham_them_xuly",
    "sanpham_sua",
    "sanpham_sua_xuly",
    "sanpham_xoa",

    // danh mục
    "danhmuc",
    "danhmuc_them",
    "danhmuc_them_xuly",
    "danhmuc_sua",
    "danhmuc_sua_xuly",
    "danhmuc_xoa",

    // người dùng
    "nguoidung",
    "nguoidung_kichhoat",
    "nguoidung_xoa",
    "nguoidung_sua",
    "nguoidung_sua_xuly",


    // cá nhân
    "hosocanhan",
    "doimatkhau",
    "dangxuat",
    "hosocanhan",
    "hosocanhan_xuly",

    // đặt lịch
    "datlich",
    "datlich_duyet",

    // gợi ý phối đồ
    "goiy",
    "goiy_them",
    "goiy_them_xuly"
];

// 🔥 LẤY TRANG
$do = isset($_GET['do']) ? $_GET['do'] : "home";

// 🔥 CHỐNG TRUY CẬP BẬY
if(!in_array($do, $allow)){
    $do = "home";
}

// 🔥 XỬ LÝ FILE
$file = $do . ".php";

// 🔥 KIỂM TRA FILE TỒN TẠI
if(!file_exists($file)){
    $file = "home.php";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản trị Shop Thời Trang</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="css/style.css" />
    <script src="scripts/ckeditor/ckeditor.js"></script>
</head>

<body>

<div id="TrangWeb">

    <!-- HEADER -->
    <div id="PhanDau">
        Xin chào <b><?php echo $_SESSION['HoTen']; ?></b> |
        <a href="index.php?do=dangxuat">Đăng xuất</a>
    </div>

    <!-- BODY -->
    <div id="PhanGiua">

        <!-- MENU -->
        <div id="BenTrai">

            <h3>Hệ thống</h3>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
            </ul>

            <h3>Quản lý</h3>
            <ul>
                <li><a href="index.php?do=sanpham">Sản phẩm</a></li>
                <li><a href="index.php?do=sanpham_them">Thêm sản phẩm</a></li>
                <li><a href="index.php?do=danhmuc">Danh mục</a></li>
                <li><a href="index.php?do=datlich">Đặt lịch</a></li>
                <li><a href="index.php?do=goiy">Gợi ý phối đồ</a></li>
                <li><a href="index.php?do=goiy_them">Thêm gợi ý</a></li>

                <?php if($_SESSION['QuyenHan'] == 1){ ?>
                    <li><a href="index.php?do=nguoidung">Người dùng</a></li>
                <?php } ?>
            </ul>

            <h3>Cá nhân</h3>
            <ul>
                <li><a href="index.php?do=hosocanhan">Hồ sơ</a></li>
                <li><a href="index.php?do=doimatkhau">Đổi mật khẩu</a></li>
            </ul>

            <h3>Tiện ích</h3>
            <ul>
                <li><a href="../TrangTin/index.php">Trang người dùng</a></li>
            </ul>

        </div>

        <!-- CONTENT -->
        <div id="BenPhai">
            <?php include($file); ?>
        </div>

    </div>

    <!-- FOOTER -->
    <div id="PhanCuoi">
        © Shop Thời Trang | Admin Panel
    </div>

</div>

</body>
</html>