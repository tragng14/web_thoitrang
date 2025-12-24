<?php   
require_once("./backend/tintuc/db_tintuc.php");

$tintuc = laytintuc();

$id = isset($_POST["id"]) ? $_POST["id"] : "";
$tieude = isset($_POST["tieude"]) ? $_POST["tieude"] : "";
$hinhanh = isset($_FILES["hinhanh"]) ? $_FILES["hinhanh"]["name"] : "";
$noidung_file = isset($_POST["noidung_file"]) ? $_POST["noidung_file"] : "";  // Nội dung nhập từ bàn phím

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btn_submit"])) {
    // Kiểm tra và tải tệp hình ảnh lên
    if (isset($_FILES["hinhanh"]) && $_FILES["hinhanh"]["error"] == 0) {
        $file_tmp = $_FILES["hinhanh"]["tmp_name"];
        $hinhanh = $_FILES["hinhanh"]["name"]; // Tên file hình ảnh

        // Di chuyển tệp vào thư mục chứa hình ảnh
        move_uploaded_file($file_tmp, "./hinhanh/sanpham/" . $hinhanh);  
    }

    // Lưu nội dung tệp vào cơ sở dữ liệu (cột noidung_file)
   intintuc($id,$tieude,$hinhanh,$noidung_file);

    // Chuyển hướng sau khi thêm thành công
    header("Location: admin.php?action=tintuc");
    exit();
}
?>

<form action="" method="post" enctype="multipart/form-data">
    <table>
        <tr>
            <th colspan="2">Thêm mới tin tức</th>
        </tr>
        <tr>
            <td>Mã tin tức</td>
            <td>
                <input type="text" name="id" maxlength="20" placeholder="Nhập mã tin tức" required value="<?php echo $id; ?>" />
            </td>
        </tr>
        <tr>
            <td>Tin tức</td>
            <td>
                <input type="text" name="tieude" placeholder="Nhập tin tức" value="<?php echo $tieude; ?>" />
            </td>
        </tr>
        <tr>
            <td>Hình ảnh</td>
            <td>
                <input type="file" name="hinhanh" />
            </td>
        </tr>
        <tr>
            <td>Nội dung</td>
            <td>
                <textarea name="noidung_file" rows="10" cols="50"><?php echo htmlspecialchars($noidung_file); ?></textarea>
            </td>
        </tr>
        
        <tr>
            <td colspan="2">
                <input name="btn_submit" type="submit" value="Thêm mới" />
            </td>
        </tr>
    </table>
</form>
