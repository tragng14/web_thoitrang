<?php
require_once("./frontend/donhang/db_donhang.php");

// Bắt đầu session nếu chưa khởi tạo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$username = $_SESSION['user']['txt_username']; // Đảm bảo gán giá trị cho username từ session


if (isset($_GET['id'])) {
    $id_donhang = intval($_GET['id']);
    $donhang = layDonHangTheoID($id_donhang);
    if (!$donhang) {
        die("Lỗi: Không tìm thấy đơn hàng hoặc truy vấn thất bại.");
    }
} else {
    die("Lỗi: Không có ID đơn hàng được cung cấp.");
}



// Hàm cập nhật trạng thái đơn hàng thành "Hủy đơn"
function huyDonHang($id_donhang) {
    $db = connect(); // Hàm connect() cần trả về đối tượng PDO

    // Kiểm tra xem đơn hàng có tồn tại không
    $stmt_check = $db->prepare("SELECT trangthaidonhang FROM donhang WHERE id = :id");
    $stmt_check->bindParam(':id', $id_donhang, PDO::PARAM_INT);
    $stmt_check->execute();
    $result = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        return "Lỗi: Đơn hàng không tồn tại!";
    }

    // Chỉ cho phép hủy nếu trạng thái là "Chờ xác nhận"
    if ($result['trangthaidonhang'] !== 'Chờ xác nhận') {
        return "Lỗi: Không thể hủy đơn hàng khi trạng thái là '" . htmlspecialchars($result['trangthaidonhang']) . "'";
    }

    // Cập nhật trạng thái đơn hàng thành "Hủy đơn"
    $stmt = $db->prepare("UPDATE donhang SET trangthaidonhang = 'Người dùng hủy đơn' WHERE id = :id");
    $stmt->bindParam(':id', $id_donhang, PDO::PARAM_INT);

    if ($stmt->execute()) {
        return "Đã hủy đơn hàng thành công!";
    } else {
        return "Lỗi khi hủy đơn hàng!";
    }
}


if (isset($_GET['cancel'])) {
    $id_donhang = intval($_GET['cancel']);
    
    // Gọi hàm hủy đơn hàng
    if (huyDonHang($id_donhang)) {
        echo "<script>alert('Đã hủy đơn hàng thành công!'); window.location.href='user.php?action=chitietdonhang&id=$id_donhang';</script>";
        exit();
    } else {
        echo "<script>alert('Lỗi khi hủy đơn hàng!');</script>";
    }
}

// Hàm cập nhật trạng thái đơn hàng thành "Hoàn thành đơn"
function hoanThanhDonHang($id_donhang) {
    $db = connect();
    if (!$db) {
        die("Lỗi kết nối database");
    }

    var_dump("ID đơn hàng:", $id_donhang); // Kiểm tra ID có đúng không

    $stmt_check = $db->prepare("SELECT trangthaidonhang FROM donhang WHERE id = :id");
    $stmt_check->bindParam(':id', $id_donhang, PDO::PARAM_INT);
    $stmt_check->execute();
    $result = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        die("Lỗi: Không tìm thấy đơn hàng!");
    }

    var_dump("Trạng thái hiện tại:", $result['trangthaidonhang']); // Xem trạng thái trước khi cập nhật

    if ($result['trangthaidonhang'] === 'Đã xác nhận đơn hàng') {  
        $stmt = $db->prepare("UPDATE donhang SET trangthaidonhang = 'Hoàn thành đơn' WHERE id = :id");
        $stmt->bindParam(':id', $id_donhang, PDO::PARAM_INT);
        if ($stmt->execute()) {
            return "Đã xác nhận hoàn thành đơn hàng!";
        } else {
            die("Lỗi khi cập nhật trạng thái đơn hàng!");
        }
    }

    die("Lỗi: Chỉ có thể hoàn thành đơn khi trạng thái là 'Đã xác nhận đơn'!");
}



// Xử lý khi người dùng bấm "Đã nhận được hàng"
if (isset($_GET['received'])) {
    $id_donhang = intval($_GET['received']);
	$message = hoanThanhDonHang($id_donhang);

echo "<script>alert('$message'); window.location.href='user.php?action=chitietdonhang&id=" . $id_donhang . "';</script>";
exit();
    exit();
}


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng</title>
    <style>
        
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 22px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }
        p {
            margin: 8px 0;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        .button {
            display: inline-block;
            padding: 10px 15px;
            margin-top: 10px;
            background: #400000;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-huy {
            background: #400000;
        }
        .btn-huy:hover {
background-color: #fff;
    color: #400000;
    border: 1px solid #400000;
        }
		.sanpham-container {
    display: flex;
    align-items: center;
    background: #f9f9f9;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.sanpham-container img {
    width: 120px;
    height: auto;
    border-radius: 8px;
    margin-right: 15px;
    object-fit: cover;
}

.sanpham-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.sanpham-info strong {
    font-size: 16px;
    margin-bottom: 5px;
}

.sanpham-info span {
    color: #400000;
    font-size: 14px;
    margin-bottom: 2px;
}

    </style>
</head>
<body>
<div class="container">
    <?php if (!empty($donhang)): ?>
        <h1>Thông tin đơn hàng</h1>
        <p><strong>Mã đơn hàng:</strong> <?php echo htmlspecialchars($donhang['id']); ?></p>
        <p><strong>Trạng thái đơn hàng:</strong> <?php echo htmlspecialchars($donhang['trangthaidonhang']); ?></p>
        
        <h1>Địa chỉ nhận hàng</h1>
        <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($donhang['tenkhachhang']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($donhang['email']); ?></p>
        <p><strong>SĐT:</strong> <?php echo htmlspecialchars($donhang['sodienthoai']); ?></p>
        <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($donhang['diachi']); ?></p>
        
        <h1>Sản phẩm</h1>
        <?php if (!empty($donhang['chitiet'])): ?>
            <ul>
                <?php foreach ($donhang['chitiet'] as $sp): ?>
                    <div class="sanpham-container">
    <img src="./hinhanh/sanpham/<?php echo htmlspecialchars($sp['hinhanh']); ?>" 
         alt="Hình ảnh sản phẩm">
    <div class="sanpham-info">
        <strong><?php echo htmlspecialchars($sp['tensanpham']); ?></strong>
        <span><strong>Màu sắc:</strong> <?php echo htmlspecialchars($sp['mausac']); ?></span>
        <span><strong>Size:</strong> <?php echo htmlspecialchars($sp['size']); ?></span>
        <span><strong>Số lượng:</strong> <?php echo htmlspecialchars($sp['soluong']); ?></span>
        <span><strong>Giá:</strong> <?php echo number_format($sp['gia'], 0, ',', '.'); ?> VND</span>
        <span><strong>Thành tiền:</strong> <?php echo number_format($sp['thanhtien'], 0, ',', '.'); ?> VND</span>
    </div>
</div>

                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Không có sản phẩm trong đơn hàng.</p>
        <?php endif; ?>
        
        <h1>Thanh toán</h1>
        <p><strong>Phí vận chuyển:</strong> <?php echo number_format($donhang['phivanchuyen'], 0, ',', '.'); ?> VND</p>
        <p><strong>Tổng tiền:</strong> <?php echo number_format($donhang['tongtien'], 0, ',', '.'); ?> VND</p>
        <p><strong>Ghi chú:</strong> <?php echo htmlspecialchars($donhang['ghichu']); ?></p>
        
        <h1>Vận chuyển</h1>
        <p><strong>Hình thức giao hàng:</strong> <?php echo htmlspecialchars($donhang['hinhthucgiaohang']); ?></p>
     
        <!-- Nút hành động -->
        <?php if ($donhang['trangthaidonhang'] === 'Đã xác nhận đơn hàng'): ?>
            <a href="user.php?action=chitietdonhang&id=<?php echo $donhang['id']; ?>&received=<?php echo $donhang['id']; ?>" class="button">
                Đã nhận được hàng
            </a>
        <?php elseif ($donhang['trangthaidonhang'] === 'Hoàn thành đơn'): ?>
            <span style="display: inline-block; padding: 8px 12px; background: #400000; color: #fff; 	border-radius: 5px;">
                Đơn hàng đã hoàn thành
            </span>
        <?php endif; ?>
        
        <?php if ($donhang['trangthaidonhang'] == 'Chờ xác nhận'): ?>
<a href="user.php?action=chitietdonhang&id=<?php echo $donhang['id']; ?>&cancel=<?php echo $donhang['id']; ?>" 
   class="button btn-huy" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">
   Hủy đơn
</a>
        <?php else: ?>
            <span style="display: inline-block; padding: 8px 12px; background: #7f8c8d; color: #fff; border-radius: 5px;">Không hủy được</span>
        <?php endif; ?>
    <?php else: ?>
        <p class="no-data">Hiện tại không có đơn hàng nào.</p>
    <?php endif; ?>
</div>
<div>
       <center><a href="javascript:history.back()" class="button">Quay lại</a></center>

</div>
</div>
</body>
</html>
