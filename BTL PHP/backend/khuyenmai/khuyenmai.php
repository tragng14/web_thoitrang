<?php
require_once("./backend/khuyenmai/db_khuyenmai.php");

$khuyenmai = laykhuyenmai();

$id = isset($_POST["id"]) ? $_POST["id"] : "";
$ten_khuyen_mai = isset($_POST["ten_khuyen_mai"]) ? $_POST["ten_khuyen_mai"] : "";
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : "";
$mota = isset($_POST["mota"]) ? $_POST["mota"] : "";
$ngay_bat_dau = isset($_POST["ngay_bat_dau"]) ? $_POST["ngay_bat_dau"] : "";
$ngay_ket_thuc = isset($_POST["ngay_ket_thuc"]) ? $_POST["ngay_ket_thuc"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_submit"])) {
    	switch ($_POST["btn_submit"]) {
    	case "Thêm mới":
        	inkhuyenmai($id,$ten_khuyen_mai,$hinhanh, $mota, $ngay_bat_dau, $ngay_ket_thuc);
            break;
        case "Xóa":
            $id = isset($_GET["id"]) ? $_GET["id"] : "";
            if ($id) {
            xoakhuyenmai($id);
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
    $khuyenmai = timkiemkhuyenmai($search_name); 
} else {
    $khuyenmai = laykhuyenmai();; 
}

?>

<form action="" method="post" enctype="multipart/form-data">
<table>
<tr>
	<th>QUẢN LÝ CHƯƠNG TRÌNH KHUYẾN MÃI</th>
</tr>
<tr>
    <td>
    <a href="admin.php?action=themmoikhuyenmai">Thêm mới</a>
   
      </tr>
      <tr>
            <td>
                <input type="text" name="search_name" placeholder="Tìm kiếm theo tiêu đề khuyến mại..." value="<?php echo $search_name; ?>">
            </td>
        </tr>
	

</table>
</form>
<form action="" method="post" enctype="multipart/form-data">
<table width="1000" border="2">
<tr>
    <td>Mã khuyến mãi</td>
    <td>Tên khuyến mãi</td>
    <td>Hình ảnh</td>
    <td>Mô tả</td>
    <td>Ngày bắt đầu</td>
    <td>Ngày kết thúc</td>
    <td>Cập nhật</td>
    <td>Xóa</td>
</tr>
	<?php
		foreach ($khuyenmai as $km) { ?>
<tr>
        
    <td align="center"><?php echo $km["id"] ?> </td>
    <td align="center"><?php echo $km["ten_khuyen_mai"] ?> </td>
    <td align="center"><img src="./hinhanh/khuyenmai/<?php echo $km["hinhanh"]; ?>" width="100"></td>
	<td align="center"><?= nl2br(htmlspecialchars($km["mota"])) ?></td>
    <td align="center"><?php echo $km["ngay_bat_dau"] ?> </td>
    <td align="center"><?php echo $km["ngay_ket_thuc"] ?> </td>
    <td>
   		<a href="./admin.php?action=capnhatkhuyenmai&id=<?php echo $km["id"];?>">
     		Cập nhật
    	</a>
    </td>
    <td>
        <button type="submit" name="btn_submit" value="Xóa" 
        formaction="admin.php?action=khuyenmai&id=<?php echo $km["id"]; ?>" 
        onclick="return confirm('Bạn có chắc chắn muốn xóa khuyến mãi này không?');">
        Xóa
    </button>

    </td>
</tr>
    <?php }?>
</table>
</form>
