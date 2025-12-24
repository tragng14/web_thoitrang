<?php 
require_once("./backend/vechungtoi/db_vechungtoi.php");

$vechungtoi = layvechungtoi();

$id = isset($_POST["id"]) ? $_POST["id"] : "";
$tengioithieu = isset($_POST["tengioithieu"]) ? $_POST["tengioithieu"] : "";
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : "";
$mota = isset($_POST["mota"]) ? $_POST["mota"] : "";

// Xử lý thêm 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btn_submit"])) {
    if (isset($_FILES["hinhanh"])) {
        $file_tmp = $_FILES["hinhanh"]["tmp_name"];
        move_uploaded_file($file_tmp, "./hinhanh/vechungtoi/" . $hinhanh);  
    } 
    // Thêm sản phẩm vào cơ sở dữ liệu
     invechungtoi($id ,$tengioithieu,$hinhanh, $mota);
    header("location:admin.php?action=vechungtoi");
    exit();
}
?>
<form action="" method="post" enctype="multipart/form-data">
<table>
	<tr>
		<th colspan="2">Thêm mới giới thiệu cửa hàng</th>
	</tr>
	<tr>
		<td>Mã giới thiệu</td>
        <td>
        	<input type="text" name="id" maxlength="20" placeholder="Nhập mã giới thiệu" required value="<?php echo $id; ?>" />
        	</td>
	</tr>
	<tr>
    	<td>Tên giới thiệu</td>
    	<td>
        	<input type="text" name="tengioithieu" placeholder="Nhập tên giới thiệu" value="<?php echo $tengioithieu; ?>" />
    	</td>
	</tr>
	<tr>
		<td>Hình ảnh</td>
		<td>
			<input type="file" name="hinhanh" />
		</td>
	</tr>
	<tr>
    	<td>Mô tả</td>
    	<td>
        <textarea cols="30" rows="8" name="mota"><?= htmlspecialchars($mota) ?></textarea>
    	</td>
	</tr>
	<tr>
		<td colspan="2">
			<input name="btn_submit" type="submit" value="Thêm mới" />
		</td>
	</tr>
</table>
</form>
