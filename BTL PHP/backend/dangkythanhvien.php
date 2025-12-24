<?php
require_once('DBTH.php');


$db = connect(); // Sử dụng kết nối đã có

if (!$db) {
    die("Không thể kết nối đến cơ sở dữ liệu");
}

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
    if (empty($txt_fullname) || empty($txt_username) || empty($txt_password) || empty($txt_email)) {
        echo "Vui lòng điền đầy đủ thông tin!";
    } else {
        // Thêm dữ liệu khách hàng
        $result1 = inkhachhang($txt_fullname, $txt_username, $txt_password, $txt_dienthoai, $txt_email, $txt_diachi, $txt_gioitinh, $uploadfile, $txt_level);

        // Thêm dữ liệu đăng nhập
        $result2 = inDangNhap($txt_username, $txt_password);
        
        if ($result1 && $result2) {
            echo "Đăng ký thành công.";
            header("Location: dangnhap.php");
            exit();
        } else {
            echo "Đăng ký thất bại. Vui lòng thử lại.";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thành viên - 2 cột</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }

        form {
            background-color: #fff;
            width: 100%;
            max-width: 700px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .form-group {
            width: 48%;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            height: 80px;
        }
.gender-options {
    display: flex;
    justify-content: center; /* Căn giữa theo chiều ngang */
    gap: 20px; /* Tạo khoảng cách giữa các lựa chọn */
    margin-top: 5px;
}

        .form-group-full {
            width: 100%;
            margin-bottom: 15px;
        }

        input[type="file"] {
            padding: 5px;
        }

        .gender-options {
            display: flex;
            align-items: center;
        }

        .gender-options input {
            margin-right: 5px;
        }

        input[type="submit"] {
            background-color: #400000;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #530000;
        }
    </style>
</head>
<body>

<form action="" method="post" enctype="multipart/form-data">
    <h2>Đăng ký thành viên</h2>

    <div class="form-row">
        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="txt_fullname" placeholder="Nhập họ và tên" value="">
        </div>
        <div class="form-group">
            <label>Tên đăng nhập</label>
            <input type="text" name="txt_username" placeholder="Nhập tên đăng nhập" value="">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="txt_password" placeholder="Nhập mật khẩu" value="">
        </div>
        <br>
        <div class="form-group">
            <label style="text-align: center; display: block; margin-bottom: 5px;">Giới tính</label>
        <div class="gender-options">
            <label><input type="radio" name="txt_gioitinh" value="Nam"> Nam</label>
            <label><input type="radio" name="txt_gioitinh" value="Nữ"> Nữ</label>
        </div>
</div>
</div>

        
   

    <div class="form-row">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="txt_email" value="">
        </div>
        <div class="form-group">
            <label>Điện thoại</label>
            <input type="number" name="txt_dienthoai" value="">
        </div>
        
       
    </div>

     <div class="form-group">
            <label>Địa chỉ</label>
            <textarea name="txt_diachi" cols="40" rows="3"></textarea>
        </div>


    <div class="form-group-full">
        <label>Avatar</label>
        <input type="file" name="uploadfile">
    </div>

    <div class="form-group-full">
        <input type="submit" value="Đăng ký thành viên">
    </div>
    
    
</form>

</body>
</html>
