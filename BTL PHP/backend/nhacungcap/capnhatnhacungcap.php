<?php
require_once("./backend/nhacungcap/db_nhacungcap.php");

$id=$_GET ["id"];
$manhacungcap=laymanhacungcap($id);
$nhacungcap = laynhacungcap();

$manhacc = isset($_POST["manhacc"]) ? $_POST["manhacc"] :$manhacungcap["manhacc"];
$tennhacc = isset($_POST["tennhacc"]) ? $_POST["tennhacc"] : $manhacungcap["tennhacc"];
$dienthoai = isset($_POST["dienthoai"]) ? $_POST["dienthoai"] : $manhacungcap["dienthoai"];
$email = isset($_POST["email"]) ? $_POST["email"] : $manhacungcap["email"];
$diachi = isset($_POST["diachi"]) ? $_POST["diachi"] : $manhacungcap["diachi"];
$ghichu = isset($_POST["ghichu"]) ? $_POST["ghichu"] : $manhacungcap["ghichu"];

if($_SERVER["REQUEST_METHOD"]=="POST"){
	capnhatmanhacungcap($manhacc,$tennhacc,$dienthoai,$email,$diachi,$ghichu);
	echo "Bạn cập nhật thành công";
	header("location:admin.php?action=nhacungcap");
	exit();
	}
?>
<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
    <th colspan="2">CẬP NHẬT THÔNG TIN NHÀ CUNG CẤP</th>
</tr>
<tr> 
	<td>Mã nhà cung cấp</td>
	<td>
	<input type="text" name="manhacc" placeholder="Nhập mã nhà cung cấp" value="<?php echo $manhacc; ?>"/>
    </td>
</tr>
<tr> 
	<td>Tên nhà cung cấp</td>
	<td>
	<input type="text" name="tennhacc" placeholder="Nhập tên nhà cung cấp" value="<?php echo $tennhacc; ?>"/>
    </td>
</tr>
<tr> 
	<td>Điện thoại</td>
	<td>
	<input type="number" name="dienthoai" placeholder="Nhập số điện thoại" value="<?php echo $dienthoai; ?>"/>
    </td>
</tr>
<tr> 
	<td>Email</td>
	<td>
	<input type="email" name="email" placeholder="Nhập email" value="<?php echo $email; ?>"/>
    </td>
</tr>
<tr> 
    <td>Địa chỉ</td>
    <td>
        <textarea name="diachi" cols="40" rows="3" placeholder="Nhập địa chỉ"><?php echo $diachi; ?></textarea>
    </td>
</tr>
<tr> 
    <td>Ghi chú</td>
    <td>
        <textarea name="ghichu" cols="40" rows="3" placeholder="Nhập ghi chú"><?php echo $ghichu; ?></textarea>
    </td>
</tr>
<tr>
	<td colspan="2" style="text-align:center">
    <input name="btn_submit" type="submit" value="CẬP NHẬT" />
    </td>
</tr>
</table>
</form>

