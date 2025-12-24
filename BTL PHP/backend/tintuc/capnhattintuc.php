<?php    
require_once("./backend/tintuc/db_tintuc.php");

$id = isset($_GET["id"]) ? $_GET["id"] : "";
$tieude = "";
$hinhanh = "";
$noidung_file = "";

// Nếu có ID, lấy thông tin từ CSDL
if ($id) {
    $db = connect();
    $stmt = $db->prepare("SELECT * FROM tintuc WHERE id = ?");
    $stmt->execute(array($id));
    $row = $stmt->fetch();

    if ($row) {
        $tieude = $row['tieude'];
        $hinhanh = $row['hinhanh'];
        $noidung_file = $row['noidung_file'];
    }
}

// Xử lý form khi submit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btn_submit"])) {
    $tieude = $_POST["tieude"];
    $noidung_file = $_POST["noidung_file"];

    // Kiểm tra và tải file hình ảnh nếu có
    if (isset($_FILES["hinhanh"]) && $_FILES["hinhanh"]["error"] == 0) {
        $file_tmp = $_FILES["hinhanh"]["tmp_name"];
        $hinhanh = $_FILES["hinhanh"]["name"];
        move_uploaded_file($file_tmp, "./hinhanh/sanpham/" . $hinhanh);
    }

    // Gọi hàm cập nhật tin tức
    capnhattintuc($id, $tieude, $noidung_file, $hinhanh);

    // Chuyển hướng sau khi cập nhật thành công
    header("Location: admin.php?action=tintuc");
    exit();
}
?>

<form action="" method="post" enctype="multipart/form-data">
    <table>
        <tr>
            <th colspan="2">Cập nhật tin tức</th>
        </tr>
        <tr>
            <td>Mã tin tức</td>
            <td>
                <input type="text" name="id" value="<?php echo htmlspecialchars($id); ?>" readonly />
            </td>
        </tr>
        <tr>
            <td>Tiêu đề</td>
            <td>
                <input type="text" name="tieude" value="<?php echo htmlspecialchars($tieude); ?>" required />
            </td>
        </tr>
        <tr>
            <td>Hình ảnh</td>
            <td>
                <input type="file" name="hinhanh" />
                <?php if ($hinhanh): ?>
                    <p> <img src="./hinhanh/sanpham/<?php echo htmlspecialchars($hinhanh); ?>" width="100" alt="Hình ảnh"></p>
                <?php endif; ?>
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
                <input name="btn_submit" type="submit" value="Cập nhật" />
            </td>
        </tr>
    </table>
</form>
