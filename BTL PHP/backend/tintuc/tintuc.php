`<?php
require_once("./backend/tintuc/db_tintuc.php");

$tintuc = laytintuc();

$id = isset($_POST["id"]) ? $_POST["id"] : "";
$tieude = isset($_POST["tieude"]) ? $_POST["tieude"] : "";
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : "";
$noidung_file = isset($_POST["noidung_file"]) ? $_POST["noidung_file"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_submit"])) {
    	switch ($_POST["btn_submit"]) {
    	case "Thêm mới":
        	intintuc($id,$tieude,$hinhanh, $noidung_file);
            break;
        case "Xóa":
            $id = isset($_GET["id"]) ? $_GET["id"] : "";
            if ($id) {
            xoatintuc($id);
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
    $tintuc = timkiemtintuc($search_name); 
} else {
    $tintuc = laytintuc();
}
?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
	<th>QUẢN LÝ TIN TỨC</th>
</tr>
<tr>
    <td>
    <a href="admin.php?action=themmoitintuc">Thêm mới</a>
   
   <input type="text" name="search_name" placeholder="Tìm kiếm theo tiêu đề..." value="<?php echo ($search_name); ?>"></td>
      </tr>
	

</table>
</form>
<form action="" method="post" enctype="multipart/form-data">
<table width="1000" border="2">
<tr>
    <td>Mã Tin Tức</td>
    <td> Tin Tức</td>
    <td>Hình ảnh</td>
    <td>Nội Dung</td>
    <td>Cập nhật</td>
    <td>Xóa</td>
</tr>
	<?php
		foreach ($tintuc as $tt) { ?>
<tr>
        
    <td align="center"><?php echo $tt["id"] ?> </td>
    <td align="center"><?php echo $tt["tieude"] ?> </td>
    <td align="center"><img src="./hinhanh/sanpham/<?php echo $tt["hinhanh"]; ?>" width="100"></td>
	<td align="center"><?= nl2br(htmlspecialchars($tt["noidung_file"])) ?></td>
    <td>
   		<a href="./admin.php?action=capnhattintuc&id=<?php echo $tt["id"];?>">
     		Cập nhật
    	</a>
    </td>
    <td>
        <button type="submit" name="btn_submit" value="Xóa" 
        formaction="admin.php?action=tintuc&id=<?php echo $tt["id"]; ?>" 
        onclick="return confirm('Bạn có chắc chắn muốn xóa tin tức này không?');">
        Xóa
    </button>
    </td>

</tr>
    <?php }?>
</table>
</form>