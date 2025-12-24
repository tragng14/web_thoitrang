<?php
// Kết nối đến file db
require_once("./backend/tintuc/db_tintuc.php");

// Lấy danh sách  từ cơ sở dữ liệu
$tintuc = laytintuc();

// Kiểm tra xem có tham số 'id' trong URL không để hiển thị chi tiết
$detail = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $detail = layidtintuc($id);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Tin Tức</title>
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
        .tintuc-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .tintuc-item {
            border: 1px solid #ccc;
            border-radius: 5px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .tintuc-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .tintuc-item h3 {
            margin: 10px 0;
            font-size: 18px;
        }
        .tintuc-item a {
            display: inline-block;
            margin: 10px 0;
            padding: 5px 10px;
            background-color: #400000;
            color: #fff;
            text-decoration: none;
            border-radius: 3px;
        }
        .tintuc-item a:hover {
            background-color:#fff ;
			color: #400000;
        }
        .tintuc-detail {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .tintuc-detail h2 {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="tintuc-list">
            <?php foreach ($tintuc as $tt) : ?>
                <div class="tintuc-item">
                <img src="./hinhanh/sanpham/<?php echo $tt["hinhanh"]; ?>" width="800">
                   
                    <h3><?= htmlspecialchars($tt['tieude']) ?></h3>
                      <a href="user.php?action=chitiettintuc&id=<?php echo $tt['id']; ?>">Xem tin tức</a>
                </div>
            <?php endforeach; ?>
        </div>

       
    </div>
</body>
</html>
