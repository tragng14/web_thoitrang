<?php
require_once("./backend/gopy/db_gopy.php");

$gopy = laygopy();

$txt_fullname = isset($_POST["txt_fullname"]) ? $_POST["txt_fullname"] : "";
$txt_username = isset($_POST["txt_username"]) ? $_POST["txt_username"] : "";
$txt_dienthoai = isset($_POST["txt_dienthoai"]) ? $_POST["txt_dienthoai"] : "";
$txt_email = isset($_POST["txt_email"]) ? $_POST["txt_email"] : "";
$txt_diachi = isset($_POST["txt_diachi"]) ? $_POST["txt_diachi"] : "";
$gopy = isset($_POST["gopy"]) ? $_POST["gopy"] : "";
$phanhoi = isset($_POST["phanhoi"]) ? $_POST["phanhoi"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btn_submit"])) {
    if ($_POST["btn_submit"] === "Xóa") {
        $id = isset($_GET["id"]) ? $_GET["id"] : "";
        if (!empty($id)) {
            xoagopy($id);
            header("Location: admin.php?action=gopy");
            exit();
        } else {
            echo "Không tìm thấy góp ý để xóa.";
        }
    }
}



$search_name = ''; // Khởi tạo biến để lưu trữ từ khóa tìm kiếm
if (isset($_POST['search_name'])) {
    $search_name = ($_POST['search_name']);
}

// Kiểm tra xem có tìm kiếm sản phẩm hay không
if (!empty($search_name)) {
    $gopy = timkiemgopy($search_name); 
} else {
    $gopy = laygopy();
}
?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
	<th>QUẢN LÝ GÓP Ý </th>
</tr>
<tr>
    <td>
	<a href="admin.php?action=capnhatgopy">Phản hồi</a>
   
   <input type="text" name="search_name" placeholder="Tìm kiếm góp ý của khách..." value="<?php echo ($search_name); ?>"></td>
      </tr>
	

</table>
</form>
<form action="" method="post" enctype="multipart/form-data">
<table width="1000" border="2">
<tr>
	<td>Id </td>
    <td>Họ và tên</td>
    <td>Tên đăng nhập</td>
    <td>Điện thoại</td>
    <td>Email</td>
    <td>Địa chỉ</td>
    <td>Góp ý</td>
    <td>Phản hồi</td>
    <td>Xóa</td>
</tr>
	<?php
		foreach ($gopy as $gy) { ?>
<tr>
    <td align="center"><?php echo $gy["id"] ?> </td>
    <td align="center"><?php echo $gy["txt_fullname"] ?> </td>
    <td align="center"><?php echo $gy["txt_username"] ?> </td>
    <td align="center"><?php echo $gy["txt_dienthoai"] ?> </td>
    <td align="center"><?php echo $gy["txt_email"] ?> </td>
    <td align="center"><?php echo $gy["txt_diachi"] ?> </td>
    <td align="center"><?php echo $gy["gopy"] ?> </td>
    <td align="center"><?php echo $gy["phanhoi"] ?> </td>

    <td>
    
                <button type="submit" name="btn_submit" value="Xóa" 
        formaction="admin.php?action=gopy&id=<?php echo $gy["id"]; ?>" 
        onclick="return confirm('Bạn có chắc chắn muốn xóa góp ý này không?');">
        Xóa
    </button>


</tr>
    <?php }?>
</table>
</form>
