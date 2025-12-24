<?php 
require_once("./backend/sanpham/db_sanpham.php");
require_once("./frontend/giohang/db_giohang.php");
require_once("./backend/loaisanpham/db_loaisanpham.php");

// Hàm lấy danh mục sản phẩm từ bảng loaisanpham
$tenloaisp = laydanhsachloaisanpham(); // Gọi hàm để lấy danh mục sản phẩm
// Lấy danh mục hàng (Nam, Nữ) từ bảng sản phẩm
$danhmuc_hang = layDanhMucHang(); 


foreach ($sanpham as $sp) {
    $giaThucTe = $sp['giaxuat'] - $sp['khuyenmai'];
}
$min_price = 0;
$max_price = PHP_INT_MAX;

if (!empty($_GET['price_range'])) {
    list($min_price, $max_price) = explode('-', $_GET['price_range']);
    $min_price = (int)$min_price;
    $max_price = (int)$max_price;
}

// Gọi hàm lọc sản phẩm theo khoảng giá
$sanpham = locSanPhamTheoGia($min_price, $max_price);

if (isset($sanpham["message"])) {
    echo "<p class='no-product'>" . htmlspecialchars($sanpham["message"]) . "</p>";
} elseif (isset($sanpham["error"])) {
    echo "<p class='error'>" . htmlspecialchars($sanpham["error"]) . "</p>";
} else {
    foreach ($sanpham as $v1) {
        // Hiển thị sản phẩm như bình thường
    }
}


if (!empty($filtered_products)) {
    $sanpham_moi = array();
    foreach ($sanpham as $sp) {
        $giaThucTe = $sp['giaxuat'] - $sp['khuyenmai'];
        if ($giaThucTe >= $min_price && $giaThucTe <= $max_price) {
            $sanpham_moi[] = $sp;
        }
    }
    $sanpham = $sanpham_moi;
}
if (isset($_GET['action']) && $_GET['action'] == "sanpham") {
    $search_name = isset($_GET['search_name']) ? $_GET['search_name'] : '';
    $maloaisp = isset($_GET['id']) ? $_GET['id'] : null;
    $phanloai = isset($_GET['phanloai']) ? $_GET['phanloai'] : null;

    if (!empty($search_name)) {
        $sanpham = timkiemspuser($search_name, $phanloai, $maloaisp);
    } elseif (!empty($maloaisp)) {
        $sanpham = laysanphamtheomaloai($maloaisp);
    } elseif (!empty($phanloai)) {
        $sanpham = laysanphamtheophanloai($phanloai);
    } else {
        $sanpham = laysanpham();
    }

    // Nếu có lọc giá thì áp dụng tiếp vào danh sách đã lọc trước đó
    if (!empty($_GET['price_range'])) {
        list($min_price, $max_price) = explode('-', $_GET['price_range']);
        $min_price = (int)$min_price;
        $max_price = (int)$max_price;
        
        $sanpham = array_filter($sanpham, function ($sp) use ($min_price, $max_price) {
            $giaThucTe = $sp['giaxuat'] - $sp['khuyenmai'];
            return ($giaThucTe >= $min_price && $giaThucTe <= $max_price);
        });
    }
}

?>

<!-- HTML -->
<div class="search-container">
<form method="GET" action="user.php">
    <input type="hidden" name="action" value="sanpham">
    <input type="text" name="search_name" placeholder="Tìm kiếm sản phẩm">
</form>
</div>
<!-- Menu bên trái hiển thị danh mục sản phẩm -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link đến file CSS -->
</head>
<body>
    <div class="container">
<aside class="sidebar">
<h2>Lọc theo giá</h2>
<form method="GET" action="user.php">
    <input type="hidden" name="action" value="sanpham">

    <select name="price_range" id="price_range" onchange="this.form.submit()">
<option value="">-- Chọn mức giá --</option>
<option value="0-100000" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == "0-100000") ? 'selected' : ''; ?>>Dưới 100,000 VND</option>
<option value="100000-300000" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == "100000-300000") ? 'selected' : ''; ?>>100,000 - 300,000 VND</option>
<option value="300000-500000" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == "300000-500000") ? 'selected' : ''; ?>>300,000 - 500,000 VND</option>
<option value="500000-1000000" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == "500000-1000000") ? 'selected' : ''; ?>>500,000 - 1,000,000 VND</option>
<option value="1000000-9999999" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == "1000000-9999999") ? 'selected' : ''; ?>>Trên 1,000,000 VND</option>
    </select>
</form>
<br>
<h2>Danh mục hàng</h2>
<BR>
<div class="category-container">
    <?php 
    if (!empty($danhmuc_hang)) {
        foreach ($danhmuc_hang as $hang) { 
            if (!isset($hang['phanloai'])) {
                continue;
            }
    ?>
    <form action="user.php" method="GET">
        <input type="hidden" name="action" value="sanpham">
        <input type="hidden" name="phanloai" value="<?php echo htmlspecialchars($hang['phanloai']); ?>" />
        <button type="submit" class="category-link">
            <?php echo htmlspecialchars($hang['phanloai']); ?>
        </button>
    </form>
    <?php 
        }
    }
    ?>
</div>
    
    <h2>Danh mục sản phẩm</h2>
    <br>
    <div class="category-container">
        <?php 
        // Kiểm tra danh mục sản phẩm có dữ liệu hay không
        if (!empty($tenloaisp) && is_array($tenloaisp)) {
            foreach ($tenloaisp as $category) {
                if (!isset($category['maloaisp']) || !isset($category['tenloaisp'])) {
                    continue; // Bỏ qua nếu dữ liệu không hợp lệ
                }
        ?>
        <form action="user.php" method="GET">
            <input type="hidden" name="action" value="sanpham">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($category['maloaisp']); ?>" />
            <button type="submit" class="category-link">
                <?php echo htmlspecialchars($category['tenloaisp']); ?>
            </button>
        </form>
        <?php 
            }
        } else {
            echo "<p>Không có danh mục sản phẩm</p>";
        }
        ?>
    </div>
</aside>
<main class="content">
            <div class="search-container">
                
            </div>
            <div class="danhsachsanpham">
            
                <?php foreach ($sanpham as $v1) { 
			
$giaxuat = !empty($v1["giaxuat"]) ? $v1["giaxuat"] : 0;
$khuyenmai = !empty($v1["khuyenmai"]) ? $v1["khuyenmai"] : 0;
$giaSauKhuyenMai = $giaxuat - $khuyenmai;
                ?>
                    <div class="sanpham">
                        <img src="./hinhanh/sanpham/<?php echo htmlspecialchars($v1["hinhanh"]); ?>" alt="<?php echo htmlspecialchars($v1["tensp"]); ?>" />
                        <div class="info">
                            <h3><?php echo htmlspecialchars($v1["tensp"]); ?></h3>
                            
                            <?php if ($v1["khuyenmai"] > 0) { ?>
                                <p class="price-old"><?php echo number_format($v1["giaxuat"], 0, ',', '.'); ?> VND</p>
                                <p class="price-after"><?php echo number_format($giaSauKhuyenMai, 0, ',', '.'); ?> VND</p>
                            <?php } else { ?>
                                <p class="price-after"><?php echo number_format($v1["giaxuat"], 0, ',', '.'); ?> VND</p>
                            <?php } ?>
                            
<a href="user.php?action=chitietsanpham&id=<?php echo urlencode($v1['masp']); ?>" 
   style="display: inline-block; 
          padding: 5px 10px; 
         border: 1px solid #400000;
          
           
          border-radius: 5px; 
          cursor: pointer;
          transition: background-color 0.3s;">
    Xem chi tiết
</a>

<style>

a:hover {
background-color: #400000;
    color: #fff;
    border: 1px solid #400000;
}
</style>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </main>
    </div>

</body>
</html>
<style>
.container {
    display: flex;
    width: 100%;
}

.sidebar {
    width: 30%; /* Chiếm 1/3 trang */
    padding: 15px;
    background-color: #f4f4f4;
    box-sizing: border-box;
}

.content {
   /* Chiếm 2/3 trang */
    padding: 15px;
    box-sizing: border-box;
}

.category-container {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

.category-container form {
    margin-bottom: 5px;
}

.category-link {
    display: block;
    width: 100%;
    padding: 10px;
    text-align: left;
    background-color: #600;
    color: white;
    border: none;
    cursor: pointer;
    margin-bottom: 5px;
}

.category-link:hover {
    background-color: #900;
}


</style>