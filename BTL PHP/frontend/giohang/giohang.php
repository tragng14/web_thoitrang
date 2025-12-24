<?php
require_once("./frontend/giohang/db_giohang.php");
require_once("./backend/sanpham/db_sanpham.php");

// Bắt đầu session nếu chưa khởi tạo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']['txt_username']) || empty($_SESSION['user']['txt_username'])) {
    echo "<div class='login-alert'>
            <p>Bạn cần <a href='./backend/dangnhap.php'>Đăng nhập</a> trước khi thêm sản phẩm vào giỏ hàng!</p>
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

// Lấy danh sách giỏ hàng của người dùng
$giohang = laygiohang($username);


// Xử lý thêm vào giỏ hàng
if (isset($_POST['action_them']) && isset($_POST['tensp'])) {
    $tensp = $_POST['tensp'];
    $mausacChon = isset($_POST['mausac']) ? $_POST['mausac'] : null;
    $sizeChon = isset($_POST['size']) ? $_POST['size'] : null;

    // Kiểm tra nếu thiếu màu sắc hoặc size
    if (!$mausacChon || !$sizeChon) {
        die("Vui lòng chọn màu sắc và kích thước.");
    }

    $sanpham = laythongtinsanpham($tensp, 'tensp', $mausacChon, $sizeChon);

    if ($sanpham) {
        $giaMauSize = laygiatheomausacvsize($tensp, $mausacChon, $sizeChon);
if (!$giaMauSize) {
    die("Không tìm thấy giá cho màu sắc và size này.");
}

// Đảm bảo giá xuất và khuyến mãi hợp lệ
$giaxuat = intval($giaMauSize["giaxuat"]);
$khuyenmai = intval($giaMauSize["khuyenmai"]);
$thanhtien = max(0, $giaxuat - $khuyenmai);

$tongthanhtoan = $thanhtien;




        // Kiểm tra sản phẩm có cùng tên, màu và size đã tồn tại chưa
        $sanphamTrongGio = laythongtingiohang($tensp, $mausacChon, $sizeChon, $_SESSION['user']['txt_username']);

        if ($sanphamTrongGio) {
            // Nếu sản phẩm đã tồn tại, cập nhật số lượng
            $soluongMoi = $sanphamTrongGio['soluong'] + 1;
            capnhatgiohang($tensp, $mausacChon, $sizeChon, $soluongMoi, $_SESSION['user']['txt_username']);
        } else {
            // Nếu chưa có, thêm mới vào giỏ hàng
            $result = ingiohang(
                $tensp,
                $sanpham["hinhanh"],
                $mausacChon,
                $sizeChon,
                $giaMauSize["giaxuat"],
                $giaMauSize["khuyenmai"],
                1,
                $thanhtien,
                $thanhtien,
                0,
                $tongthanhtoan,
                date("Y-m-d H:i:s"),
                $username
            );

            if (!$result) {
                die("Không thể thêm sản phẩm vào giỏ hàng.");
            }
        }

        echo "<script>alert('Sản phẩm đã được thêm vào giỏ hàng!'); window.location.href='user.php?action=giohang';</script>";
    } else {
        echo "<script>alert('Không tìm thấy sản phẩm.'); window.location.href='user.php?action=giohang';</script>";
    }
}

// Xử lý xóa sản phẩm khỏi giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_xoa']) && $_POST['action_xoa'] == '1') {
    if (isset($_POST['tensp'])) {
        $tensp = trim(htmlspecialchars($_POST['tensp'], ENT_QUOTES, 'UTF-8'));
        $username = trim(htmlspecialchars($_SESSION['user']['txt_username'], ENT_QUOTES, 'UTF-8'));

        if (xoagiohangtheotensp($tensp, $username)) {
            echo "<script>alert('Sản phẩm đã được xóa khỏi giỏ hàng!'); window.location.href='user.php?action=giohang';</script>";
        } else {
            echo "<script>alert('Không thể xóa sản phẩm. Vui lòng thử lại!'); window.location.href='user.php?action=giohang';</script>";
        }
    } else {
        echo "Không nhận được thông tin sản phẩm.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_capnhat']) && $_POST['action_capnhat'] == '1') {
    if (isset($_POST['tensp'], $_POST['soluong'], $_POST['mausac'], $_POST['size'])) {
        $tensp = trim(htmlspecialchars($_POST['tensp'], ENT_QUOTES, 'UTF-8'));
        $mausac = trim(htmlspecialchars($_POST['mausac'], ENT_QUOTES, 'UTF-8'));
        $size = trim(htmlspecialchars($_POST['size'], ENT_QUOTES, 'UTF-8'));
        $soluong = intval($_POST['soluong']);
        $username = trim(htmlspecialchars($_SESSION['user']['txt_username'], ENT_QUOTES, 'UTF-8'));

        if ($soluong > 0) {
            capnhatgiohang($tensp, $mausac, $size, $soluong, $username);
            echo "<script>alert('Cập nhật số lượng thành công!'); window.location.href='user.php?action=giohang';</script>";
        } else {
            echo "<script>alert('Số lượng phải lớn hơn 0.'); window.location.href='user.php?action=giohang';</script>";
        }
    } else {
        echo "Dữ liệu không hợp lệ.";
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng</title>
    <style>
      .giohang-container {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
    padding: 30px;
    background: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    text-align: center; /* Căn giữa toàn bộ container */
}

.giohang-container h1 {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 20px;
    text-transform: uppercase;
    color: #333;
}

/* Danh sách sản phẩm */
.giohang-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #ddd;
    padding: 15px 0;
    text-align: left; /* Chỉ phần sản phẩm text canh trái */
}

.giohang-item img {
    width: 100px;
    height: 100px;
    object-fit: cover; /* Giữ tỉ lệ */
    border-radius: 5px;
    margin-right: 15px;
}

.giohang-item .info {
    flex-grow: 1;
    font-size: 16px;
}

.giohang-item h2 {
    font-size: 18px;
    margin: 0 0 5px;
    color: #444;
}

.giohang-item p {
    margin: 3px 0;
    font-size: 15px;
    color: #666;
}

/* Form cập nhật số lượng */
.giohang-item form {
    display: inline-block;
    margin-right: 10px;
}

.giohang-item input[type="number"] {
    width: 60px;
    padding: 6px;
    font-size: 14px;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* Nút cập nhật và xóa */
.giohang-item button {
    padding: 6px 12px;
    background-color: #400000;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.giohang-item button:hover {
    background-color: #620000;
}

/* Nút xóa */
.giohang-item form[action*="xoa"] button {
    background-color: #400000;
}

.giohang-item form[action*="xoa"] button:hover {
    background-color: #620000;
}

/* Tổng tiền và nút thanh toán */
.total-price {
    font-weight: bold;
    font-size: 20px;
    margin: 30px 0 15px;
    padding: 15px;
    background: #f1f1f1;
    border-radius: 5px;
    display: inline-block; /* Giúp tổng tiền bám sát nội dung */
}

/* Nút thanh toán chính */
.btn-primary {
    padding: 12px 25px;
    background-color: #400000;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 18px;
    cursor: pointer;
    transition: background-color 0.3s;
    display: inline-block;
    margin-top: 10px;
}

.btn-primary:hover {
    background-color: #620000;
}

/* Responsive - Mobile */
@media (max-width: 768px) {
    .giohang-item {
        flex-wrap: wrap;
        text-align: center;
    }

    .giohang-item img {
        width: 80px;
        height: 80px;
        margin-bottom: 10px;
    }

    .giohang-item .info {
        width: 100%;
    }

    .giohang-item form {
        margin-top: 10px;
    }
}

    </style>
</head>
<body>
    <div class="giohang-container">
        <h1>Giỏ hàng</h1>
        <?php if (!empty($giohang)): ?>
    <ul>
    <?php
$tongtien = 0;
foreach ($giohang as $item): 
    // Kiểm tra lại giá đúng theo màu sắc & size
    $giaChiTiet = laygiatheomausacvsize($item['tensp'], $item['mausac'], $item['size']);

    if (!$giaChiTiet) {
        continue; // Nếu không tìm thấy giá, bỏ qua sản phẩm này
    }

    $giaxuat = intval($giaChiTiet['giaxuat']);
    $khuyenmai = intval($giaChiTiet['khuyenmai']);
    $giaSauKhuyenMai = max(0, $giaxuat - $khuyenmai);
    $thanhtien = $item['soluong'] * $giaSauKhuyenMai;
    $tongtien += $thanhtien;
?>
    <li class="giohang-item">
        <img src="./hinhanh/sanpham/<?php echo htmlspecialchars($item['hinhanh']); ?>" alt="<?php echo htmlspecialchars($item['tensp']); ?>">
        <div class="info">
            <h2><?php echo htmlspecialchars($item['tensp']); ?></h2>
            <p>Giá: <?php echo number_format($giaSauKhuyenMai, 0, ',', '.'); ?> VND</p>
            <p>Màu sắc: <strong><?php echo htmlspecialchars($item['mausac']); ?></strong></p>
            <p>Size: <strong><?php echo htmlspecialchars($item['size']); ?></strong></p>
            
            <form action="user.php?action=giohang" method="POST">
                <label for="soluong-<?php echo $item['tensp']; ?>">Số lượng:</label>
                <input type="number" id="soluong-<?php echo $item['tensp']; ?>" name="soluong" value="<?php echo $item['soluong']; ?>" min="1" required>
                
                <input type="hidden" name="action_capnhat" value="1">
                <input type="hidden" name="tensp" value="<?php echo htmlspecialchars($item['tensp']); ?>">
                <input type="hidden" name="mausac" value="<?php echo htmlspecialchars($item['mausac']); ?>">
                <input type="hidden" name="size" value="<?php echo htmlspecialchars($item['size']); ?>">
                <button type="submit">+</button>
            </form>

            <form action="user.php?action=giohang" method="POST" style="display: inline;">
                <input type="hidden" name="action_xoa" value="1">
                <input type="hidden" name="tensp" value="<?php echo htmlspecialchars($item['tensp']); ?>">
                <input type="hidden" name="mausac" value="<?php echo htmlspecialchars($item['mausac']); ?>">
                <input type="hidden" name="size" value="<?php echo htmlspecialchars($item['size']); ?>">
                <button type="submit">Xóa</button>
            </form>
            
            <p>Thành tiền: <?php echo number_format($thanhtien, 0, ',', '.'); ?> VND</p>
        </div>
    </li>
<?php endforeach; ?>

</ul>
        <button class="btn-primary" onclick="window.history.back();">Quay lại trang trước</button>

    <div class="total-price">
        Tổng tiền: <?php echo number_format($tongtien, 0, ',', '.'); ?> VND
    </div>

    <button class="btn-primary" onclick="window.location.href='user.php?action=thanhtoan';">Thanh toán</button>
    

<?php else: ?>
    <p>Giỏ hàng trống.</p>
<?php endif; ?>
