<h2>Danh sách gợi ý phối đồ</h2>

<table class="DanhSach">

<tr>
    <th>Sản phẩm chính</th>
    <th>Gợi ý</th>
</tr>

<?php
$sql = "
SELECT A.TenSanPham AS Chinh, B.TenSanPham AS GoiY
FROM tbl_goiy G
JOIN tbl_sanpham A ON G.SanPhamChinh = A.IdSanPham
JOIN tbl_sanpham B ON G.SanPhamGoiY = B.IdSanPham
";

$ds = $connect->query($sql);

while($row = $ds->fetch_array()){
?>

<tr>
    <td><?php echo $row['Chinh']; ?></td>
    <td><?php echo $row['GoiY']; ?></td>
</tr>

<?php } ?>

</table>