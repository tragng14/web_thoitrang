<?php
// Kết nối đến file db_khuyenmai.php
require_once("./backend/khuyenmai/db_khuyenmai.php");

// Kiểm tra xem có tham số 'id' trong URL hay không
if (!isset($_GET['id'])) {
    echo "Không có khuyến mãi để hiển thị.";
    exit;
}

$id = $_GET['id'];
$idkhuyenmai = layidkhuyenmai($id);

// Kiểm tra nếu không tìm thấy khuyến mãi
if (!$idkhuyenmai) {
    echo "Khuyến mãi không tồn tại.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Khuyến Mãi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        h2 {
            color: #400000;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .details {
            line-height: 1.6;
        }
        .details p {
            margin: 10px 0;
        }
        .details strong {
            color: #555;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #400000;
            color: #fff;
            text-decoration: none;
            border-radius: 3px;
        }
        .back-link:hover {
            background-color: #fff;
			color: #400000;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="details">
            <h2><?= htmlspecialchars($idkhuyenmai['ten_khuyen_mai']) ?></h2>
            <p><?= nl2br(htmlspecialchars($idkhuyenmai["mota"])) ?></p>
            <p><strong>Ngày bắt đầu: </strong><?= htmlspecialchars($idkhuyenmai['ngay_bat_dau']) ?></p>
            <p><strong>Ngày kết thúc: </strong><?= htmlspecialchars($idkhuyenmai['ngay_ket_thuc']) ?></p>
        </div>

        <a class="back-link" href="./user.php?action=khuyenmai">Quay lại </a>
    </div>
</body>
</html>
