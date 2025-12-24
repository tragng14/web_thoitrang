<?php
require_once("./backend/vechungtoi/db_vechungtoi.php");

// Lấy danh sách từ bảng vechungtoi
$vechungtoi = layvechungtoi();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Về Chúng Tôi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .item {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
            background-color: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .item:hover {
            transform: scale(1.02);
        }
        .item img {
            width: 50%;
            object-fit: cover;
        }
        .item-content {
            width: 50%;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }
        .item-content h2 {
            font-size: 22px;
            color: #400000;
            margin-bottom: 10px;
        }
        .item-content p {
            font-size: 18px;
            color: #666;
            line-height: 1.8;
            text-align: justify;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 300; /* Mỏng hơn */
    text-transform: uppercase; /* Viết in hoa */
     /* Giãn chữ nhẹ */
    color: #400000; /* Màu chữ theo yêu cầu */
        }
        .item.no-image {
			
            justify-content: center;
            align-items: center;
        }
        .item.no-image .item-content {
            width: 90%;
			
        }
        h1 {
            color: #400000;
			    text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>  Thời Trang Clothing shop– Nơi Khẳng Định Phong Cách Của Bạn </h1>
        <br>
        <?php foreach ($vechungtoi as $index => $v): ?>
            <div class="item <?php echo empty($v['hinhanh']) ? 'no-image' : ''; ?>" style="flex-direction: <?php echo $index % 2 == 0 ? 'row' : 'row-reverse'; ?>;">
                <?php if (!empty($v['hinhanh'])): ?>
                    <img src="./hinhanh/vechungtoi/<?php echo $v["hinhanh"]; ?>" alt="<?php echo htmlspecialchars($v['tengioithieu']); ?>">
                <?php endif; ?>
                <div class="item-content">
                    <h2><?php echo htmlspecialchars($v['tengioithieu']); ?></h2>
                    <p><?php echo htmlspecialchars($v['mota']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
