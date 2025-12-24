<?php
require_once("./backend/nhacungcap/db_nhacungcap.php");

$nhacungcap = laynhacungcap();

$manhacc = isset($_POST["manhacc"]) ? $_POST["manhacc"] : "";
$tennhacc = isset($_POST["tennhacc"]) ? $_POST["tennhacc"] : "";
$dienthoai = isset($_POST["dienthoai"]) ? $_POST["dienthoai"] : "";
$email = isset($_POST["email"]) ? $_POST["email"] : "";
$diachi = isset($_POST["diachi"]) ? $_POST["diachi"] : "";
$ghichu = isset($_POST["ghichu"]) ? $_POST["ghichu"] : "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_submit"])) {
        switch ($_POST["btn_submit"]) {
            case "Thêm mới":
                // Thêm mới
               innhacungcap($manhacc,$tennhacc,$dienthoai,$email,$diachi,$ghichu);
                break;
            case "Xóa":
                // Xóa
                $id = isset($_GET["id"]) ? $_GET["id"] : "";
                if ($id) {
                    xoanhacungcap($id);
                } else {
                    echo "Không tìm thấy mã để xóa.";
                }
                break;
        }
    }
}


$search_name = ''; // Khởi tạo biến để lưu trữ từ khóa tìm kiếm
if (isset($_POST['search_name'])) {
    $search_name = ($_POST['search_name']);
}

// Kiểm tra xem có tìm kiếm sản phẩm hay không
if (!empty($search_name)) {
    $nhacungcap = timkiemnhacungcap($search_name); 
} else {
    $nhacungcap = laynhacungcap();
}
?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
	<th>QUẢN LÝ NHÀ CUNG CẤP</th>
</tr>
<tr>
    <td>
    <a href="admin.php?action=themmoinhacungcap">Thêm mới</a>
   
   <input type="text" name="search_name" placeholder="Tìm kiếm nhà cung cấp theo SDT..." value="<?php echo ($search_name); ?>"></td>
      </tr>
	

</table>
</form>
<form action="" method="post" enctype="multipart/form-data">
<table width="1000" border="2">
<tr>
    <td>Mã nhà cung cấp</td>
    <td>Tên nhà cung cấp</td>
    <td>Điện thoại</td>
    <td>Email</td>
    <td>Địa chỉ</td>
    <td>Ghi chú</td>
    <td>Cập nhật</td>
    <td>Xóa</td>
</tr>
	<?php
		foreach ($nhacungcap as $k => $v) { ?>
<tr>

    <td align="center"><?php echo $v["manhacc"] ?> </td>
    <td align="center"><?php echo $v["tennhacc"] ?> </td>
    <td align="center"><?php echo $v["dienthoai"] ?> </td>
    <td align="center"><?php echo $v["email"] ?> </td>
    <td align="center"><?php echo $v["diachi"] ?> </td>
    <td align="center"><?php echo $v["ghichu"] ?> </td>
    <td>
   		<a href="./admin.php?action=capnhatnhacungcap&id=<?php echo $v["manhacc"];?>">
     		Cập nhật
    	</a>
    </td>

    <td>
    <button type="submit" name="btn_submit" value="Xóa" 
        formaction="admin.php?action=nhacungcap&id=<?php echo $v["manhacc"]; ?>" 
        onclick="return confirm('Bạn có chắc chắn muốn xóa nhà cung cấp này không?');">
        Xóa
    </button>
</td>

</tr>
    <?php }?>
</table>
</form>
