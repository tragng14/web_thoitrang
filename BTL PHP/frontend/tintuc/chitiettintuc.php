<?php
/// Kết nối đến file db
require_once("./backend/tintuc/db_tintuc.php");

// Kiểm tra xem có tham số 'id' trong URL hay không
if (!isset($_GET['id'])) {
    echo "Không có khuyến mãi để hiển thị.";
    exit;
}

$id = $_GET['id'];
$idtintuc= layidtintuc($id);


if (!$idtintuc) {
    echo "Khuyến mãi không tồn tại.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết tin tức</title>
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
            <h2><?= htmlspecialchars($idtintuc['tieude']) ?></h2>
            <p><?= nl2br(htmlspecialchars($idtintuc["noidung_file"])) ?></p>
            
        </div>

        <a class="back-link" href="./user.php?action=tintuc">Quay lại </a>
    </div>
</body>
</html>
