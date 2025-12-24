<?php
session_start(); // Bắt đầu session

require_once('DBTH.php'); // Bao gồm file kết nối cơ sở dữ liệu

// Kết nối cơ sở dữ liệu
$db = connect();
if (!$db) {
    die("Không thể kết nối đến cơ sở dữ liệu");
}

// Lấy dữ liệu từ POST
$username = isset($_POST['txt_username']) ? $_POST['txt_username'] : '';
$password = isset($_POST['txt_password']) ? $_POST['txt_password'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Kiểm tra xem tên đăng nhập có tồn tại không
    $sql = "SELECT * FROM dangkythanhvien WHERE txt_username = :txt_username";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':txt_username', $username);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Kiểm tra mật khẩu
        if ($password === $user['txt_password']) { 
            $_SESSION['user'] = $user; 

            // Kiểm tra quyền
            if ($user['txt_level'] == 'quantri') {
                header("Location: /BTL PHP/admin.php?action=trangchu");
                exit();
            } else {
                // Kiểm tra nếu có trang trước đó -> Quay lại
                if (!empty($_SESSION['trang_truoc_do'])) {
                    $trang_truoc_do = $_SESSION['trang_truoc_do'];
                    unset($_SESSION['trang_truoc_do']); // Xóa session tránh lỗi
                    header("Location: $trang_truoc_do");
                    exit();
                }

                // Nếu không có trang trước đó, về trang user
                header("Location: /BTL PHP/user.php");
                exit();
            }
        } else {
            $_SESSION['thongbao'] = "Mật khẩu không đúng.";
        }
    } else {
        $_SESSION['thongbao'] = "Tên đăng nhập không tồn tại.";
    }
}

// Hiển thị thông báo lỗi nếu có
if (isset($_SESSION['thongbao'])) {
    echo "<p style='color: red;'>".$_SESSION['thongbao']."</p>";
    unset($_SESSION['thongbao']);
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
/* Cấu hình toàn bộ trang */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    height: 100vh;
    display: flex;
}

/* Phần bên trái chứa hình ảnh */
.login-image {
    flex: 2;
    background: url('../hinhanh/vechungtoi/mau-gia-ke-treo-quan-ao-shop-thoi-trang-dep-nhat-hien-nay-31.webp') no-repeat center center;
    background-size: cover;
    height: 100vh;
}

/* Phần bên phải chứa form đăng nhập */
.login-form {
    flex: 1;
    background: rgba(255, 255, 255, 0.95);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* Thêm khung bao cho form */
.login-container {
    width: 100%;
    max-width: 400px;
    padding: 30px;
    background: white;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    border-radius: 10px;
}

/* Tiêu đề */
.login-form h2 {
    color: #333;
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: bold;
    text-align: center;
}

/* Input và label */
.form-group {
    width: 100%;
    margin-bottom: 15px;
}

label {
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
    font-size: 14px;
}

input[type="text"], input[type="password"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

/* Nút đăng nhập */
.btn-submit {
    width: 100%;
    background: #400000;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
}

.btn-submit:hover {
    background: #770000;
}

/* Link đăng ký */
.register-link {
    margin-top: 15px;
    text-align: center;
}

.register-link a {
    color: #400000;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}

/* Responsive cho màn hình nhỏ */
@media (max-width: 768px) {
    body {
        flex-direction: column;
    }

    .login-image {
        flex: none;
        height: 200px;
        width: 100%;
    }

    .login-form {
        flex: none;
        width: 100%;
        padding: 15px;
    }

    .login-container {
        max-width: 100%;
    }
}
    </style>
</head>
<body>

<!-- Phần hình ảnh -->
<div class="login-image"></div>

<div class="login-form">
    <div class="login-container">
        <h2>ĐĂNG NHẬP</h2>
        <form action="dangnhap.php" method="post">
            <div class="form-group">
                <label for="txt_username">Tên đăng nhập</label>
                <input id="txt_username" name="txt_username" type="text" placeholder="Nhập tên đăng nhập" required />
            </div>
            <div class="form-group">
                <label for="txt_password">Mật khẩu</label>
                <input id="txt_password" name="txt_password" type="password" placeholder="Nhập mật khẩu" required />
            </div>
            <div class="form-group">
                <input name="txt_luumatkhau" type="checkbox" value="1" /> Lưu mật khẩu
            </div>
            <div class="form-group">
                <input class="btn-submit" name="txt_dangnhap" type="submit" value="Đăng nhập" />
            </div>
            <div class="register-link">
                <a href="dangkythanhvien.php">Đăng ký thành viên</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
