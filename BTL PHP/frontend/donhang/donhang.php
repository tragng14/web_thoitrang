<?php 
require_once("./frontend/donhang/db_donhang.php");

// Bắt đầu session nếu chưa khởi tạo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']['txt_username']) || empty($_SESSION['user']['txt_username'])) {
    echo "<div class='login-alert'>
            <p>Bạn cần <a href='./backend/dangnhap.php'>Đăng nhập</a> để xem đơn hàng!</p>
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


$username = $_SESSION['user']['txt_username'];
$donhang = array();

// Kiểm tra nếu có tham số id đơn hàng trong URL
if (isset($_GET['id'])) {
    $id_donhang = intval($_GET['id']);
    $donhang = layDonHangTheoID($id_donhang);
} else {
    $donhang = laydonhangtheousername($username);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ĐƠN HÀNG CỦA BẠN</title>
  <style>
    /* Reset & font cơ bản */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7f6;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }
    /* Styles cho trang danh sách đơn hàng (tóm tắt) */
    .order-summary {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }
    .order-summary .card {
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      width: calc(33.33% - 20px); /* 3 card trên 1 hàng, điều chỉnh theo ý muốn */
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
    }
    .order-summary .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }
    .order-summary .card img {
      max-width: 100%;
      height: auto;
      border-radius: 5px;
      margin-bottom: 10px;
    }
    .order-summary .card .order-id {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #2c3e50;
    }
    .order-summary .card .status {
      font-size: 16px;
      color: #555;
      margin-bottom: 15px;
    }
    .order-summary .card a.button {
      display: inline-block;
      margin: 5px;
      padding: 8px 12px;
      background: #400000;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.3s ease;
    }
    .order-summary .card a.button:hover {
    background-color: #fff;
    color: #400000;
    border: 1px solid #400000;
    }
    /* Responsive cho danh sách đơn hàng */
    @media (max-width: 768px) {
      .order-summary .card {
        width: calc(50% - 20px);
      }
    }
    @media (max-width: 480px) {
      .order-summary .card {
        width: 100%;
      }
    }
  </style>
</head>
<body>


<div class="container">
    
        <h1>ĐƠN HÀNG CỦA BẠN</h1>
        <?php if (!empty($donhang)): ?>
            <div class="order-summary">
                <?php foreach ($donhang as $dh): ?>
                    <div class="card">
                        <div class="order-id">Mã đơn: <?php echo htmlspecialchars($dh['id']); ?></div>
                        <div class="status">Trạng thái: <?php echo htmlspecialchars($dh['trangthaidonhang']); ?></div>
<a href="user.php?action=chitietdonhang&id=<?php echo $dh['id']; ?>" class="button">Xem chi tiết</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="no-data">Hiện tại không có đơn hàng nào.</p>
        <?php endif; ?>

</div>
</body>
</html>
