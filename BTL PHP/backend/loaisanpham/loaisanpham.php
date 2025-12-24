<?php
require_once("./backend/loaisanpham/db_loaisanpham.php");

$loaisanpham =layloaisanpham();

$maloaisp=isset($_POST["maloaisp"])?$_POST["maloaisp"]:"";
$tenloaisp=isset($_POST["tenloaisp"])?$_POST["tenloaisp"]:"";
$motaloaisp=isset($_POST["motaloaisp"])?$_POST["motaloaisp"]:"";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_submit"])) {
    	switch ($_POST["btn_submit"]) {
    	case "Thêm mới":
        	inloaisanpham($maloaisp,$tenloaisp,$motaloaisp);
            break;
        case "Xóa":
            $id = isset($_GET["id"]) ? $_GET["id"] : "";
            if ($id) {
            xoaloaisanpham($id);
            } else {
              echo "Không tìm thấy mã để xóa.";
                }
            break;
        }
    }
}

// Xử lý tìm kiếm sản phẩm
$search_name = ''; // Khởi tạo biến để lưu trữ từ khóa tìm kiếm
if (isset($_POST['search_name'])) {
    $search_name = ($_POST['search_name']);
}

// Kiểm tra xem có tìm kiếm loại sản phẩm hay không
if (!empty($search_name)) {
    $loaisanpham = timkiemloaisanpham($search_name); 
} else {
   $loaisanpham =layloaisanpham(); 
}
?>

<form action="" method="post">
<table>
<tr>
    <th colspan="2">QUẢN LÝ LOẠI SẢN PHẨM</th>
</tr>
<tr>
    <td colspan="12">
    <a href="admin.php?action=themmoiloaisanpham">Thêm mới</a>
     <input type="text" name="search_name" placeholder="Tìm kiếm loại sản phẩm..." value="<?php echo ($search_name); ?>">
	</td>
</tr>
</table>
</form>

<form action="" method="post" enctype="multipart/form-data">
<table width="1000" border="2">
<tr>
    <td>STT</td> <!-- Cột số thứ tự -->
    <td>Mã loại sản phẩm</td>
    <td>Tên loại sản phẩm</td>
    <td>Mô tả loại sản phẩm</td>
    <td>Cập nhật</td>
    <td>Xóa</td>   
</tr>
    <?php 
    $stt = 1; // Bắt đầu đếm từ 1
    foreach ($loaisanpham as $v) { ?>
    <tr>
        <td align="center"><?php echo $stt++; ?></td> <!-- Hiển thị số thứ tự và tăng biến đếm -->
        <td align="center"><?php echo $v["maloaisp"]; ?></td>
        <td align="center"><?php echo $v["tenloaisp"]; ?></td>
        <td align="center"><?php echo $v["motaloaisp"]; ?></td>
        <td>
            <a href="admin.php?action=capnhatloaisanpham&id=<?php echo $v["maloaisp"];?>">
                Cập nhật
            </a>
        </td>
        <td>

                <button type="submit" name="btn_submit" value="Xóa" 
        formaction="admin.php?action=loaisanpham&id=<?php echo $v["maloaisp"]; ?>" 
        onclick="return confirm('Bạn có chắc chắn muốn xóa loại sản phẩm này không?');">
        Xóa
    </button>
        </td>
    </tr>
    <?php } ?>
</table>
</form>
