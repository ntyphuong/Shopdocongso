<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include_once "cauhinh.php";
include_once "thuvien.php";

/* 🔥 XỬ LÝ ROUTE */
$do = isset($_GET['do']) ? $_GET['do'] : "home";

/* 🔥 CHỐNG INCLUDE BỪA */
$allow = [
    "home",
    "sanpham",
    "sanpham_chitiet",
    "sanpham_danhmuc",
    "search_xuly",
    "dangnhap",
    "dangky",
    "dangxuat",
    "datlich",
    "sale",
    "giohang",
    "yeuthich"
];

if(!in_array($do, $allow)){
    $do = "home";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <title>LOURA - Thời trang công sở</title>

    <link rel="stylesheet" href="css/style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div id="TrangWeb">

    <!-- HEADER -->
    <div class="header-top">

        <!-- LOGO -->
        <div class="logo">
            <a href="index.php">LOURA</a>
        </div>

        <!-- SEARCH -->
        <div class="search-box">
        <form onsubmit="return false;">
            <input type="text" id="search" placeholder="Tìm sản phẩm...">
        </form>

            <div id="goiy"></div> 
        </div>

        <!-- USER -->
        <div class="header-icon">

            <?php if(isset($_SESSION['MaND'])){ ?>
                
                👤 <b><?php echo $_SESSION['HoTen']; ?></b> |

                <?php if($_SESSION['QuyenHan'] == 1){ ?>
                    <a href="../Admin/index.php">Admin</a> |
                <?php } ?>

                <a href="../Admin/dangxuat.php">Đăng xuất</a> |

                <a href="index.php?do=giohang">🛒</a> |
                <a href="index.php?do=yeuthich">❤️</a>

            <?php } else { ?>

                <a href="../Admin/dangnhap.php">Đăng nhập</a>

            <?php } ?>

        </div>

    </div>

    <!-- MENU -->
    <div class="menu-main">
        <a href="index.php">Trang chủ</a>
        <a href="index.php?do=sanpham">Sản phẩm</a>
        <a href="index.php?do=datlich">Thiết kế</a>
        <a href="index.php?do=sale">Sale</a>
    </div>

    <!-- BANNER -->
    <div class="banner">
        <img src="images/BANNER.jpg" id="slide">
    </div>

    <!-- BODY -->
    <div id="PhanGiua">

        <!-- SIDEBAR -->
        <div id="BenTrai">

            <h3>Danh mục</h3>
            <ul>
            <?php
            $sql = "SELECT * FROM tbl_danhmuc";
            $ds = $connect->query($sql);

            if($ds){
                while($row = $ds->fetch_array()){
                    echo "<li>
                        <a href='index.php?do=sanpham_danhmuc&id=".$row['IdDanhMuc']."'>
                        ".$row['TenDanhMuc']."
                        </a>
                    </li>";
                }
            }
            ?>
            </ul>

            <h3>Chức năng</h3>
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="index.php?do=sanpham">Sản phẩm</a></li>
                <li><a href="index.php?do=datlich">Đặt lịch</a></li>
                <li><a href="index.php?do=giohang">Giỏ hàng</a></li>
                <li><a href="index.php?do=yeuthich">Yêu thích</a></li>
            </ul>

        </div>

        <!-- CONTENT -->
        <div id="Giua">
            <?php 
            $file = $do . ".php";

            if(file_exists($file)){
                include($file);
            } else {
                echo "<p>Trang không tồn tại!</p>";
            }
            ?>
        </div>

    </div>

    <!-- FOOTER -->
    <div id="PhanCuoi">
        <p><b>LOURA - Thời trang công sở nữ</b></p>
        <p>Thanh lịch - Hiện đại - Tinh tế</p>
        <p>Email: shop@gmail.com | Hotline: 0123 456 789</p>
    </div>

</div>

<!-- 🔥 SLIDE BANNER -->
<script>
    var images = [
        "images/BANNER.jpg",
        "images/BANNER 2.jpg"
    ];

    var index = 0;

    function changeSlide(){
        var slide = document.getElementById("slide");
        index++;
        if(index >= images.length) index = 0;
        slide.src = images[index];
    }

    setInterval(changeSlide, 3000);
</script>

<!-- 🔥 AJAX SEARCH -->
<script>
document.getElementById("search").addEventListener("keyup", function(){

    let keyword = this.value;

    if(keyword.length == 0){
        document.getElementById("goiy").innerHTML = "";
        return;
    }

    fetch("search_ajax.php?keyword=" + keyword)
    .then(res => res.text())
    .then(data => {
        document.getElementById("goiy").innerHTML = data;
    });

});
</script>

</body>
</html>