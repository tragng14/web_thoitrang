<?php
require_once("./backend/loaisanpham/db_loaisanpham.php");

$maloaisp = isset($_POST["maloaisp"]) ? $_POST["maloaisp"] : "";
$tenloaisp = isset($_POST["tenloaisp"]) ? $_POST["tenloaisp"] : "";
$motaloaisp = isset($_POST["motaloaisp"]) ? $_POST["motaloaisp"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    inloaisanpham($maloaisp,$tenloaisp,$motaloaisp);
    echo "Bạn thêm mới thành công";
    header("location:admin.php?action=loaisanpham");
    exit();
}


?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
    <th colspan="2">THÊM MỚI LOẠI SẢN PHẨM</th>
</tr>

<tr>
    <td>Mã loại sản phẩm</td>
    <td>
    <input name="maloaisp" type="text" value= "<?php echo $maloaisp ?>" />
    </td>
</tr>
<tr>
    <td>Tên loại sản phẩm</td>
    <td>
    <input name="tenloaisp" type="text" value= "<?php echo $tenloaisp ?>" />
    </td>
</tr>
<tr>
    <td>Mô tả loại sản phẩm</td>    
    <td>
    <textarea name="motaloaisp" type="text"><?php echo $motaloaisp ?></textarea>
    </td>
</tr>
<tr>
    <td colspan="2">
    <input name="btn_submit" type="submit" value= "Thêm mới"/>
    </td>           
</tr>
</table>
</form>
