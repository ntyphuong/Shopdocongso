<?php
$sql = "SELECT A.*, B.TenDanhMuc 
        FROM tbl_sanpham A, tbl_danhmuc B
        WHERE A.IdDanhMuc = B.IdDanhMuc
        ORDER BY IdSanPham DESC";

$danhsach = $connect->query($sql);
?>

<h3>Danh sách sản phẩm</h3>
<table class="DanhSach">
<tr>
    <th>STT</th>
    <th>Tên</th>
    <th>Danh mục</th>
    <th>Giá</th>
    <th>Hình</th>
    <th colspan="2">Hành động</th>
</tr>

<?php
$stt = 1;
while ($dong = $danhsach->fetch_array()) {
    echo "<tr>";
    echo "<td>$stt</td>";
    echo "<td>".$dong['TenSanPham']."</td>";
    echo "<td>".$dong['TenDanhMuc']."</td>";

    // 🔥 HIỂN THỊ GIÁ
    echo "<td>";
    if($dong['GiaGiam'] > 0){
        echo "<del>".number_format($dong['DonGia'])."</del><br>";
        echo "<span style='color:red;'>".number_format($dong['GiaGiam'])." 🔥</span>";
    } else {
        echo number_format($dong['DonGia']);
    }
    echo "</td>";

    echo "<td><img src='".$dong['HinhAnh']."' width='80'></td>";
    echo "<td><a href='index.php?do=sanpham_sua&id=".$dong['IdSanPham']."'>Sửa</a></td>";
    echo "<td><a href='index.php?do=sanpham_xoa&id=".$dong['IdSanPham']."' onclick='return confirm(\"Xóa?\")'>Xóa</a></td>";
    echo "</tr>";
    $stt++;
}
?>
</table>

<a href="index.php?do=sanpham_them">+ Thêm sản phẩm</a>