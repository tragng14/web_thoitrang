<?php
require_once("./backend/loaisanpham/db_loaisanpham.php");
$id=$_GET ["id"];

$tenloaisanpham = laytenloaisanpham($id);

$maloaisp = isset($_POST["maloaisp"]) ? $_POST["maloaisp"] : $tenloaisanpham["maloaisp"];
$tenloaisp = isset($_POST["tenloaisp"]) ? $_POST["tenloaisp"] : $tenloaisanpham["tenloaisp"];
    $motaloaisp = isset($_POST["motaloaisp"]) ? $_POST["motaloaisp"] : $tenloaisanpham["motaloaisp"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    capnhatloaisanpham($maloaisp,$tenloaisp,$motaloaisp);
    echo "Bạn cập nhật thành công";
    header("location:admin.php?action=loaisanpham");
    exit();
}
?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
    <th colspan="2">CẬP NHẬT THÔNG TIN LOẠI SẢN PHẨM</th>
</tr>

<tr>
    <td>Mã loại sản phẩm</td>
    <td>
    <input name="maloaisp" type="text" value= "<?php echo $maloaisp ?>" readonly />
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
    <input name="btn_submit" type="submit" value= "CẬP NHẬT"/>
    </td>           
</tr>
</table>
</form>
