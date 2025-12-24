<?php
require_once("./backend/sanpham/db_sanpham.php");

$sanpham = laysanpham();
$phanloai = isset($_POST["phanloai"]) ? $_POST["phanloai"] : "Nữ";
$manhacc = isset($_POST["manhacc"]) ? $_POST["manhacc"] : "";
$maloaisp = isset($_POST["maloaisp"]) ? $_POST["maloaisp"] : "";
$masp = isset($_POST["masp"]) ? $_POST["masp"] : "";
$tensp = isset($_POST["tensp"]) ? $_POST["tensp"] : "";
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : "";
$mausac = isset($_POST["mausac"]) ? $_POST["mausac"] : "";
$size = isset($_POST["size"]) ? implode(", ", $_POST["size"]) : "";
$gianhap = isset($_POST["gianhap"]) ? $_POST["gianhap"] : "";
$giaxuat = isset($_POST["giaxuat"]) ? $_POST["giaxuat"] : "";
$khuyenmai = isset($_POST["khuyenmai"]) ? $_POST["khuyenmai"] : "";
$soluong = isset($_POST["soluong"]) ? $_POST["soluong"] : "";
$motasp = isset($_POST["motasp"]) ? $_POST["motasp"] : "";
$ngaynhap = isset($_POST["ngaynhap"]) ? $_POST["ngaynhap"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_submit"])) {
    	switch ($_POST["btn_submit"]) {
    	case "Thêm mới":
        	insanpham($manhacc,$maloaisp,$masp,$phanloai,$tensp,$hinhanh,$mausac,$size,$gianhap,$giaxuat,$khuyenmai,$soluong,$motasp,$ngaynhap);
            break;
    case "Xóa":
    $id = isset($_POST["masp"]) ? $_POST["masp"] : "";
    
	    if (!empty($id)) {
        xoasanpham($id);
    } else {
        echo "Không tìm thấy mã sản phẩm để xóa.";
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

// Kiểm tra xem có tìm kiếm sản phẩm hay không
if (!empty($search_name)) {
    $sanpham = timkiemSanpham($search_name); // Giả sử hàm timkiemSanpham() sẽ trả về danh sách sản phẩm theo tên
} else {
    $sanpham = laysanpham(); // Nếu không tìm kiếm, hiển thị tất cả sản phẩm
}

?>


<form action="" method="post">
    <table>
        <tr>
            <th colspan="3">QUẢN LÝ SẢN PHẨM</th>
        </tr>
        <tr>
            <td colspan="12">
                <a href="admin.php?action=themmoisanpham">Thêm mới</a>
                <input type="text" name="search_name" placeholder="Tìm kiếm sản phẩm..." value="<?php echo $search_name; ?>">
            </td>
        </tr>
    </table>
</form>

<form method="post">
    <table id="cuon" width="1000" border="2">
        <tr>
            <td>STT</td>
            <td>Mã sản phẩm</td>
            <td>Tên sản phẩm</td>
            <td>Phân loại</td>
            <td>Hình ảnh</td>
            <td>Mô tả</td>
            <td>Chi tiết sản phẩm</td>
            <td>Cập nhật</td>
            <td>Xóa</td>
        </tr>
        <?php
        $stt = 1;
        foreach ($sanpham as $k=>$v1) {
            // Lấy danh sách chi tiết sản phẩm từ bảng chitietsanpham
            $chitietsanpham = layChiTietSanPham($v1['masp']);
			
        ?>
            <tr>
                <td align="center"><?php echo $stt++; ?></td>
                <td align="center"><?php echo $v1["masp"]; ?></td>
                <td align="center"><?php echo $v1["tensp"]; ?></td>
                <td align="center"><?php echo $v1["phanloai"]; ?></td>
                <td align="center"><img src="./hinhanh/sanpham/<?php echo $v1["hinhanh"]; ?>" width="100"></td>
                <td align="center"><?php echo $v1["motasp"]; ?></td>
                <td>
                    <table border="1" width="200%">
                        <tr>
                            <td>Màu sắc</td>
                            <td>Size</td>
                            <td>Số lượng</td>
                            <td>Giá nhập</td>
                            <td>Giá xuất</td>
                            <td>Khuyến mại</td>
                            <td>Ngày nhập</td>
                        </tr>
                        <?php foreach ($chitietsanpham as $ct) { ?>
                            <tr>
                                <td><?php echo $ct["mausac"]; ?></td>
                                <td><?php echo $ct["size"]; ?></td>
                                <td><?php echo $ct["soluong"]; ?></td>
                                <td><?php echo $ct["gianhap"]; ?></td>
                                <td><?php echo $ct["giaxuat"]; ?></td>
                                <td><?php echo $ct["khuyenmai"]; ?></td>
                                <td><?php echo $ct["ngaynhap"]; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </td>
                <td>
                    <a href="./admin.php?action=capnhatsanpham&id=<?php echo $v1['masp']; ?>">Cập nhật</a>
                </td>
 
<td>
    <form method="POST" action="">
        <input type="hidden" name="masp" value="<?= $v1['masp'] ?>"> 
        <button type="submit" name="btn_submit" value="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">Xóa</button>
    </form>
</td>
            </tr>
        <?php } ?>
    </table>
</form>

<style>
#cuon td.mota {
    max-width: 800px;
    max-height: 80px;
    overflow-y: auto;
    white-space: normal;
    text-align: center;
    padding: 8px;
    font-size: 14px;
    line-height: 1.4;
    border: 1px solid #ddd;
}
</style>
