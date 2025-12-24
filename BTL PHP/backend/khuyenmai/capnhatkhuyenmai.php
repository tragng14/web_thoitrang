<?php
require_once("./backend/khuyenmai/db_khuyenmai.php");


$id=$_GET ["id"];
$idkhuyenmai=layidkhuyenmai($id);
$khuyenmai = laykhuyenmai();

$id = isset($_POST["id"]) ? $_POST["id"] : $idkhuyenmai["id"];
$ten_khuyen_mai = isset($_POST["ten_khuyen_mai"]) ? $_POST["ten_khuyen_mai"] :$idkhuyenmai ["ten_khuyen_mai"];
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : $idkhuyenmai["hinhanh"];
$mota = isset($_POST["mota"]) ? $_POST["mota"] : $idkhuyenmai["mota"];
$ngay_bat_dau = isset($_POST["ngay_bat_dau"]) ? $_POST["ngay_bat_dau"] : $idkhuyenmai["ngay_bat_dau"];
$ngay_ket_thuc = isset($_POST["ngay_ket_thuc"]) ? $_POST["ngay_ket_thuc"] : $idkhuyenmai["ngay_ket_thuc"];

if($_SERVER["REQUEST_METHOD"]=="POST"){
	// Kiểm tra nếu có upload file mới hay không
    if (isset($_FILES["hinhanh"]) && $_FILES["hinhanh"]["size"] > 0) {
        $file_tmp = $_FILES["hinhanh"]["tmp_name"];
        $hinhanh = $_FILES["hinhanh"]["name"];
        move_uploaded_file($file_tmp, "./hinhanh/khuyenmai/" . $hinhanh);
    } else {
        // Nếu không upload file mới, giữ nguyên file cũ
        $hinhanh = $idkhuyenmai["hinhanh"];
    }
	capnhatkhuyenmai($id,$ten_khuyen_mai, $hinhanh, $mota, $ngay_bat_dau, $ngay_ket_thuc);
	echo "Bạn cập nhật thành công";
	header("location:admin.php?action=khuyenmai");
	exit();
	}
?>
<form action="" method="post" enctype="multipart/form-data">
<table>
	<tr>
		<th colspan="2">Cập nhật khuyến mãi</th>
	</tr>
	<tr>
		<td>Mã khuyến mãi</td>
        <td>
        	<input type="text" name="id" maxlength="20" placeholder="Nhập mã khuyến mãi" required value="<?php echo $id; ?>" />
        	</td>
	</tr>
	<tr>
    	<td>Tên khuyến mãi</td>
    	<td>
        	<input type="text" name="ten_khuyen_mai" placeholder="Nhập tên khuyến mãi" value="<?php echo $ten_khuyen_mai; ?>" />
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
    	<td>Ngày bắt đầu</td>
    	<td>
        	<input type="date" name="ngay_bat_dau" value="<?php echo $ngay_bat_dau; ?>" />
    	</td>
	</tr>
    <tr>
    	<td>Ngày kết thúc</td>
    	<td>
        	<input type="date" name="ngay_ket_thuc" value="<?php echo $ngay_ket_thuc; ?>" />
    	</td>
	</tr>
	<tr>
		<td colspan="2">
			<input name="btn_submit" type="submit" value="Cập nhật" />
		</td>
	</tr>
</table>
</form>
