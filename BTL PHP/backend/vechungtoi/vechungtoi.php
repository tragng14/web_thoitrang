<?php
require_once("./backend/vechungtoi/db_vechungtoi.php");

$vechungtoi = layvechungtoi();

$id = isset($_POST["id"]) ? $_POST["id"] : "";
$tengioithieu = isset($_POST["tengioithieu"]) ? $_POST["tengioithieu"] : "";
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : "";
$mota = isset($_POST["mota"]) ? $_POST["mota"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_submit"])) {
    	switch ($_POST["btn_submit"]) {
    	case "Thêm mới":
    		 invechungtoi($id ,$tengioithieu,$hinhanh, $mota);
            break;
        case "Xóa":
            $id = isset($_GET["id"]) ? $_GET["id"] : "";
            if ($id) {
            xoavechungtoi($id);
            } else {
              echo "Không tìm thấy mã để xóa.";
                }
            break;
        }
    }
}



?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
	<th>QUẢN LÝ GIỚI THIỆU CỬA HÀNG</th>
</tr>
<tr>
    <td>
    <a href="admin.php?action=themmoivechungtoi">Thêm mới</a>
     </tr>
	

</table>
</form>
<form action="" method="post" enctype="multipart/form-data">
<table width="1000" border="2">
<tr>
    <td>ID</td>
    <td>Tên giới thiệu</td>
    <td>Hình ảnh</td>
    <td>Mô tả</td>
    <td>Cập nhật</td>
    <td>Xóa</td>
</tr>
	<?php
		foreach ($vechungtoi as $v) { ?>
<tr>
        
    <td align="center"><?php echo $v["id"] ?> </td>
    <td align="center"><?php echo $v["tengioithieu"] ?> </td>
    <td align="center"><img src="./hinhanh/vechungtoi/<?php echo $v["hinhanh"]; ?>" width="100"></td>
	<td align="center"><?= nl2br(htmlspecialchars($v["mota"])) ?></td>
    <td>
   		<a href="./admin.php?action=capnhatvechungtoi&id=<?php echo $v["id"];?>">
     		Cập nhật
    	</a>
    </td>
    <td>
    	<button type="submit" name="btn_submit" value="Xóa"
        formaction="admin.php?action=vechungtoi&id=<?php echo $v["id"];?>">
			Xóa
    	</button>
    </td>
</tr>
    <?php }?>
</table>
</form>
