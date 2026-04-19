<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include_once "cauhinh.php";

// 🔒 chưa login
if(!isset($_SESSION['MaND'])){
    echo "<p style='color:red;'>Bạn cần đăng nhập để đặt lịch!</p>";
    exit();
}
?>

<h2 style="margin-bottom:20px;">📅 Đặt lịch thiết kế</h2>

<!-- ================= FORM ================= -->
<form action="datlich_xuly.php" method="post" style="max-width:400px;">

    <label>Ngày hẹn:</label>
    <input type="date" name="NgayHen" required>

    <label>Ghi chú:</label>
    <textarea name="GhiChu" placeholder="Nhập yêu cầu thiết kế..."></textarea>

    <input type="submit" value="Đặt lịch">

</form>

<hr style="margin:30px 0;">

<!-- ================= DANH SÁCH ================= -->
<h3>Lịch của bạn</h3>

<?php
$MaND = $_SESSION['MaND'];

$sql = "SELECT * FROM tbl_datlich WHERE MaNguoiDung = $MaND ORDER BY Id DESC";
$ds = $connect->query($sql);

if($ds->num_rows == 0){
    echo "<p>Bạn chưa đặt lịch nào.</p>";
}

while($row = $ds->fetch_array()){
?>

<div style="padding:10px; border-bottom:1px solid #eee;">

    📅 <b><?php echo $row['NgayHen']; ?></b> <br>

    📝 <?php echo $row['GhiChu']; ?> <br>

    Trạng thái:
    <?php
    if($row['TrangThai'] == 0){
        echo "<span style='color:orange;'>Chờ duyệt</span>";
    } elseif($row['TrangThai'] == 1){
        echo "<span style='color:green;'>Đã duyệt</span>";
    } else {
        echo "<span style='color:red;'>Từ chối</span>";
    }
    ?>

</div>

<?php } ?>