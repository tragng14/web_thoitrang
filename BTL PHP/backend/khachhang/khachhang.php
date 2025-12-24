<?php
require_once("./backend/DBTH.php");
$khachhang = laykhachhang();
$txt_fullname = isset($_POST["txt_fullname"]) ? $_POST["txt_fullname"] : "";
$txt_username = isset($_POST["txt_username"]) ? $_POST["txt_username"] : "";
$txt_password = isset($_POST["txt_password"]) ? $_POST["txt_password"] : "";
$txt_dienthoai = isset($_POST["txt_dienthoai"]) ? $_POST["txt_dienthoai"] : "";
$txt_email = isset($_POST["txt_email"]) ? $_POST["txt_email"] : "";
$txt_diachi = isset($_POST["txt_diachi"]) ? $_POST["txt_diachi"] : "";
$txt_gioitinh = isset($_POST["txt_gioitinh"]) ? $_POST["txt_gioitinh"] : "";
$uploadfile = isset($_FILES["uploadfile"]) ? $_FILES["uploadfile"]["name"] : "";
$txt_level = isset($_POST["txt_level"]) ? $_POST["txt_level"] : "nguoidung";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_submit"])) {
        switch ($_POST["btn_submit"]) {
            case "Thêm mới":
                // Thêm mới
                inkhachhang( $txt_fullname, $txt_username, $txt_password, $txt_dienthoai, $txt_email, $txt_diachi, $txt_gioitinh, $uploadfile,$txt_level);
                break;
            case "Xóa":
                // Xóa
                $id = isset($_GET["id"]) ? $_GET["id"] : "";
                if ($id) {
                    xoakhachhang($id);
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
    $khachhang = timkiemkhachhang($search_name); 
} else {
    $khachhang = laykhachhang(); 
}
?>
<form action="" method="post" enctype="multipart/form-data">
    <table>
        <tr>
            <th>QUẢN LÝ TÀI KHOẢN</th>
        </tr>
        <tr>
            <td>
                <a href="admin.php?action=themmoikhachhang">Thêm mới</a>
            </td>
        </tr>
        <tr>
            <td>
                <input type="text" name="search_name" placeholder="Tìm kiếm thông tin theo SDT..." value="<?php echo $search_name; ?>">
            </td>
        </tr>
    </table>
</form>

<!-- Bảng người dùng -->
<h2>Danh sách tài khoản User</h2>
<form action="" method="post" enctype="multipart/form-data">
    <table id="cuon" width="1000" border="2">
        <tr>
            <td>Họ và tên</td>
            <td>Tên đăng nhập</td>
            <td>Mật khẩu</td>
            <td>Điện thoại</td>
            <td>Email</td>
            <td>Địa chỉ</td>
            <td>Giới tính</td>
            <td>Avata</td>
            <td>Phạm vi truy cập</td>
            <td>Cập nhật</td>
            <td>Xóa</td>
        </tr>
        <?php
        foreach ($khachhang as $v1) {
            if ($v1["txt_level"] == "nguoidung") { ?>
                <tr>
                    <td align="center"><?php echo $v1["txt_fullname"]; ?></td>
                    <td align="center"><?php echo $v1["txt_username"]; ?></td>
                    <td align="center"><?php echo $v1["txt_password"]; ?></td>
                    <td align="center"><?php echo $v1["txt_dienthoai"]; ?></td>
                    <td align="center"><?php echo $v1["txt_email"]; ?></td>
                    <td align="center"><?php echo $v1["txt_diachi"]; ?></td>
                    <td align="center"><?php echo $v1["txt_gioitinh"]; ?></td>
                    <td align="center"><img src="./hinhanh/khachhang/<?php echo $v1["uploadfile"]; ?>" width="100"></td>
                    <td align="center"><?php echo $v1["txt_level"]; ?></td>
                    <td>
                        <a href="./admin.php?action=capnhatkhachhang&id=<?php echo $v1["txt_username"]; ?>">Cập nhật</a>
                    </td>
<td>
    <button type="submit" name="btn_submit" value="Xóa" 
        formaction="admin.php?action=khachhang&id=<?php echo $v1['txt_username']; ?>" 
        onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này không?');">
        Xóa
    </button>
</td>
                </tr>
        <?php }
        } ?>
    </table>
</form>

<!-- Bảng quản trị -->
<h2>Danh sách tài khoản Admin</h2>
<form action="" method="post" enctype="multipart/form-data">
    <table id="cuon" width="1000" border="2">
        <tr>
            <td>Họ và tên</td>
            <td>Tên đăng nhập</td>
            <td>Mật khẩu</td>
            <td>Điện thoại</td>
            <td>Email</td>
            <td>Địa chỉ</td>
            <td>Giới tính</td>
            <td>Avata</td>
            <td>Phạm vi truy cập</td>
            <td>Cập nhật</td>
            <td>Xóa</td>
        </tr>
        <?php
        foreach ($khachhang as $v1) {
            if ($v1["txt_level"] == "quantri") { ?>
                <tr>
                    <td align="center"><?php echo $v1["txt_fullname"]; ?></td>
                    <td align="center"><?php echo $v1["txt_username"]; ?></td>
                    <td align="center"><?php echo $v1["txt_password"]; ?></td>
                    <td align="center"><?php echo $v1["txt_dienthoai"]; ?></td>
                    <td align="center"><?php echo $v1["txt_email"]; ?></td>
                    <td align="center"><?php echo $v1["txt_diachi"]; ?></td>
                    <td align="center"><?php echo $v1["txt_gioitinh"]; ?></td>
                    <td align="center"><img src="./hinhanh/khachhang/<?php echo $v1["uploadfile"]; ?>" width="100"></td>
                    <td align="center"><?php echo $v1["txt_level"]; ?></td>
                    <td>
                        <a href="./admin.php?action=capnhatkhachhang&id=<?php echo $v1["txt_username"]; ?>">Cập nhật</a>
                    </td>
<td>
    <button type="submit" name="btn_submit" value="Xóa" 
        formaction="admin.php?action=khachhang&id=<?php echo $v1['txt_username']; ?>" 
        onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này không?');">
        Xóa
    </button>
</td>
                </tr>
        <?php }
        } ?>
    </table>
</form>
