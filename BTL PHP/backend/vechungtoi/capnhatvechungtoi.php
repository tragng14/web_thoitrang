<?php
require_once("./backend/vechungtoi/db_vechungtoi.php");

$id=$_GET ["id"];
$idvechungtoi=layidvechungtoi($id);
$vechungtoi = layvechungtoi();

$id = isset($_POST["id"]) ? $_POST["id"] : $idvechungtoi["id"];
$tengioithieu = isset($_POST["tengioithieu"]) ? $_POST["tengioithieu"] :$idvechungtoi ["tengioithieu"];
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : $idvechungtoi["hinhanh"];
$mota = isset($_POST["mota"]) ? $_POST["mota"] : $idvechungtoi["mota"];

if($_SERVER["REQUEST_METHOD"]=="POST"){
	// Kiểm tra nếu có upload file mới hay không
    if (isset($_FILES["hinhanh"]) && $_FILES["hinhanh"]["size"] > 0) {
        $file_tmp = $_FILES["hinhanh"]["tmp_name"];
        $hinhanh = $_FILES["hinhanh"]["name"];
        move_uploaded_file($file_tmp, "./hinhanh/vechungtoi/" . $hinhanh);
    } else {
        // Nếu không upload file mới, giữ nguyên file cũ
        $hinhanh = $idvechungtoi["hinhanh"];
    }
		capnhatvechungtoi($id,$tengioithieu, $hinhanh, $mota);
		echo "Bạn cập nhật thành công";
	header("location:admin.php?action=vechungtoi");
	exit();
	}
?>
<form action="" method="post" enctype="multipart/form-data">
<table>
	<tr>
		<th colspan="2">Cập nhật giới thiệu cửa hàng</th>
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
			<input name="btn_submit" type="submit" value="Cập nhật" />
		</td>
	</tr>
</table>
</form>
