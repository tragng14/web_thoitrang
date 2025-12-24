<?php
require_once("./backend/gopy/db_gopy.php");


if (!isset($_SESSION['user']['txt_username']) || empty($_SESSION['user']['txt_username'])) {
    echo "<div class='login-alert'>
            <p>Bạn cần <a href='./backend/dangnhap.php'>Đăng nhập</a> để góp ý!</p>
          </div>
          <style>
              .login-alert {
                  background-color: #ffe6e6;
                  color: #d9534f;
                  border: 1px solid #d9534f;
                  padding: 15px;
                  border-radius: 5px;
                  text-align: center;
                  width: 50%;
                  margin: 20px auto;
                  font-size: 16px;
              }
              .login-alert a {
                  color: #d9534f;
                  font-weight: bold;
                  text-decoration: none;
                  margin-left: 5px;
              }
              .login-alert a:hover {
                  text-decoration: underline;
              }
          </style>";
    exit();
}


// Lấy thông tin người dùng từ session
$txt_fullname = $_SESSION['user']['txt_fullname'];
$txt_username = $_SESSION['user']['txt_username'];
$txt_email = $_SESSION['user']['txt_email'];
$txt_dienthoai = $_SESSION['user']['txt_dienthoai'];
$txt_diachi = $_SESSION['user']['txt_diachi'];
$gopy = isset($_POST["gopy"]) ? $_POST["gopy"] : "";
$phanhoi = isset($_POST["phanhoi"]) ? $_POST["phanhoi"] : "";

// Xử lý khi người dùng gửi góp ý
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        ingopy($txt_fullname, $txt_username, $txt_dienthoai, $txt_email, $txt_diachi, $gopy, $phanhoi);
        $success = true; // Đánh dấu thành công
    } catch (Exception $e) {
        die("Lỗi khi lưu góp ý: " . $e->getMessage());
    }
    if ($success) {
        header("location:user.php?action=gopy");
        exit();
    }
}

// Lấy danh sách góp ý của người dùng hiện tại
$gopy_current_user = laygopytheoten($txt_username); // Lấy góp ý của người dùng hiện tại



?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Góp ý khách hàng</title>
</head>
<body>
    <div class="container">
        <h1>Góp ý khách hàng</h1>
        
        <div class="form-container">
            <form action="" method="post">
                <table>
                    <!-- Các trường thông tin người dùng (họ tên, username, điện thoại, email, địa chỉ) sẽ được hiển thị ở đây -->
                    <tr>
                        <td>Góp ý</td>
                        <td>
                            <textarea name="gopy" cols="40" rows="3"><?php echo htmlspecialchars($gopy); ?></textarea>

                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align:center">
                            <input name="btn_submit" type="submit" value="Gửi" />
                        </td>
                    </tr>
                </table>
            </form>
        </div>

        <!-- Hiển thị thông tin góp ý đã gửi -->
        <?php if ($gopy_current_user): ?>
        <div class="table-container">
            <h2>Góp ý của bạn</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nội dung góp ý</th>
                        <th>Phản hồi từ cửa hàng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gopy_current_user as $gy): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($gy['gopy']); ?></td>
                        <td><?php echo htmlspecialchars($gy['phanhoi']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p>Chưa có góp ý nào được gửi.</p>
        <?php endif; ?>
    </div>
    
</body>
</html>
