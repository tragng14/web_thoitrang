<?php
// Bắt đầu session nếu chưa khởi tạo
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Bắt đầu session nếu chưa có
}

require_once ("./backend/DBTH.php");
if (!isset($_SESSION['user'])) {
    header("Location: ./backend/dangnhap.php");
    exit();
}

$user = $_SESSION['user']; // Lấy thông tin từ session


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_account'])) {
    $txt_fullname = $_POST['txt_fullname'];
    $txt_username = $user['txt_username']; // Giữ nguyên tên đăng nhập
    $txt_password = $_POST['txt_password'];
    $txt_dienthoai = $_POST['txt_dienthoai'];
    $txt_email = $_POST['txt_email'];
    $txt_diachi = $_POST['txt_diachi'];
    $txt_gioitinh = $_POST['txt_gioitinh'];
    $uploadfile = $_FILES['uploadfile']['name']; // Lấy tên file upload
    $txt_level = $user['txt_level']; // Lấy cấp độ người dùng từ session

    // Cập nhật thông tin tài khoản vào cơ sở dữ liệu
    $result = capnhatkhachhang($txt_fullname, $txt_username, $txt_password, $txt_dienthoai, $txt_email, $txt_diachi, $txt_gioitinh, $uploadfile, $txt_level);

    if ($result) {
        // Cập nhật thành công
        $_SESSION['user']['txt_fullname'] = $txt_fullname;
        $_SESSION['user']['txt_username'] = $txt_username;
        $_SESSION['user']['txt_email'] = $txt_email;
        $_SESSION['user']['txt_dienthoai'] = $txt_dienthoai;
        $_SESSION['user']['txt_diachi'] = $txt_diachi;
        $_SESSION['user']['txt_gioitinh'] = $txt_gioitinh;
        
        // Nếu hình ảnh mới được upload, cập nhật lại đường dẫn
        if (!empty($uploadfile)) {
            $_SESSION['user']['uploadfile'] = $uploadfile;
        }

        echo "Cập nhật thông tin thành công!";
    } else {
        echo "Cập nhật thông tin thất bại, vui lòng thử lại.";
    }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin tài khoản</title>
    <link href="../css/CSS.css" rel="stylesheet" />
</head>
<body>
<style>
/* General container */
.container {
    max-width: 600px;
	
    margin: 0 auto;
    padding: 1px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #f9f9f9;
}

h2 {
    text-align: center;
    color: #333;
}

form {
    margin-top: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table td {
    padding: 1px;
    border-bottom: 1px solid #ddd;
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="file"],
input[type="radio"] {
    width: 100%;
    padding: 8px;
    margin: 4px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

input[type="radio"] {
    width: auto; /* Điều chỉnh khoảng cách giữa radio buttons */
}

input[type="submit"] {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 4px;
    background-color: #400000;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #fff;
    color: #400000;
    border: 1px solid #400000;
}

img {
    max-width: 100px;
    display: block;
    margin-bottom: 10px;
}

.error-message {
    color: red;
    font-size: 14px;
    margin-bottom: 10px;
}

.success-message {
    color: green;
    font-size: 14px;
    margin-bottom: 10px;
}

</style>
    <div class="container">
        <h2>THÔNG TIN TÀI KHOẢN</h2>
        <form method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td>Họ và tên:</td>
                    <td><input type="text" name="txt_fullname" value="<?php echo $user['txt_fullname']; ?>" required /></td>
                </tr>
                <tr>
                    <td>Tên đăng nhập:</td>
                    <td><input type="text" name="txt_username" value="<?php echo $user['txt_username']; ?>" required /></td>
                </tr>
                <tr>
                    <td>Mật khẩu:</td>
                    <td><input type="text" name="txt_password" value="<?php echo $user['txt_password']; ?>" required /></td>
                </tr>
                <tr>
                    <td>Email:</td>
                    <td><input type="email" name="txt_email" value="<?php echo $user['txt_email']; ?>" required /></td>
                </tr>
                <tr>
                    <td>Điện thoại:</td>
                    <td><input type="text" name="txt_dienthoai" value="<?php echo $user['txt_dienthoai']; ?>" required /></td>
                </tr>
                <tr>
                    <td>Địa chỉ:</td>
                    <td><input type="text" name="txt_diachi" value="<?php echo $user['txt_diachi']; ?>" required /></td>
                </tr>
                <tr>
                    <td>Giới tính:</td>
                    <td>
                        <input type="radio" name="txt_gioitinh" value="Nam" <?php echo $user['txt_gioitinh'] == 'Nam' ? 'checked' : ''; ?> /> Nam
                        <input type="radio" name="txt_gioitinh" value="Nữ" <?php echo $user['txt_gioitinh'] == 'Nữ' ? 'checked' : ''; ?> /> Nữ
                    </td>
                </tr>
                <tr>
                    <td>Ảnh đại diện:</td>
                   
                    <td>
                    <?php 
                        if (!empty($user['uploadfile'])) {
                            echo "<img src='./hinhanh/khachhang/{$user['uploadfile']}' alt='Hình ảnh tài khoản' width='100px' />";
                        } else {
                            echo "No image available.";
                        } ?>
                        <input type="file" name="uploadfile" />
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="update_account" value="Cập nhật thông tin" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>