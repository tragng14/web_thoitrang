<?php
// Kết nối đến file db_khuyenmai.php
require_once("./backend/khuyenmai/db_khuyenmai.php");

// Lấy danh sách khuyến mãi từ cơ sở dữ liệu
$khuyenmai = laykhuyenmai();

// Kiểm tra xem có tham số 'id' trong URL không để hiển thị chi tiết khuyến mãi
$detail = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $detail = layidkhuyenmai($id);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Khuyến Mãi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
        }
        .khuyenmai-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .khuyenmai-item {
            border: 1px solid #ccc;
            border-radius: 5px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .khuyenmai-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .khuyenmai-item h3 {
            margin: 10px 0;
            font-size: 18px;
        }
        .khuyenmai-item a {
            display: inline-block;
            margin: 10px 0;
            padding: 5px 10px;
			background-color: #fff;
            color: #400000;
            background-color: #400000;
            color: #fff;
            text-decoration: none;
            border-radius: 3px;
        }
        .khuyenmai-item a:hover {
             background-color: #fff;
            color: #400000;
        }
        .khuyenmai-detail {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .khuyenmai-detail h2 {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="khuyenmai-list">
            <?php foreach ($khuyenmai as $km) : ?>
                <div class="khuyenmai-item">
                <img src="./hinhanh/khuyenmai/<?php echo $km["hinhanh"]; ?>" width="800">
                   
                    <h3><?= htmlspecialchars($km['ten_khuyen_mai']) ?></h3>
                      <a href="user.php?action=chitietkhuyenmai&id=<?php echo $km['id']; ?>">Xem khuyến mãi</a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</body>
</html>
