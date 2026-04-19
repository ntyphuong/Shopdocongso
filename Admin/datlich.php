<h2>📅 Quản lý lịch hẹn</h2>

<table class="DanhSach">

<tr>
    <th>ID</th>
    <th>Khách</th>
    <th>Ngày</th>
    <th>Ghi chú</th>
    <th>Trạng thái</th>
    <th>Hành động</th>
</tr>

<?php
$sql = "SELECT dl.*, nd.TenNguoiDung
        FROM tbl_datlich dl
        JOIN tbl_nguoidung nd ON dl.MaNguoiDung = nd.MaNguoiDung
        ORDER BY dl.Id DESC";

$ds = $connect->query($sql);

while($row = $ds->fetch_array()){
?>

<tr>
    <td><?php echo $row['Id']; ?></td>
    <td><?php echo $row['TenNguoiDung']; ?></td>
    <td><?php echo $row['NgayHen']; ?></td>
    <td><?php echo $row['GhiChu']; ?></td>

    <!-- 🔥 TRẠNG THÁI -->
    <td>
        <?php
        if($row['TrangThai'] == 0){
            echo "<span style='color:orange;'>Chờ duyệt</span>";
        } elseif($row['TrangThai'] == 1){
            echo "<span style='color:green;'>Đã duyệt</span>";
        } else {
            echo "<span style='color:red;'>Từ chối</span>";
        }
        ?>
    </td>

    <!-- 🔥 HÀNH ĐỘNG -->
    <td>
        <a href="datlich_duyet.php?id=<?php echo $row['Id']; ?>&trangthai=1">✔</a>
        |
        <a href="datlich_duyet.php?id=<?php echo $row['Id']; ?>&trangthai=2">❌</a>
    </td>

</tr>

<?php } ?>

</table>