    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Trang Chủ </title>
        <link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    </head>
    <body>
     
        <main>
    <!-- Slider Hình Ảnh Tự Động -->
    <section class="slider-container">
   		<div class="slider-container">
    <div class="slider">
        <?php
        $images = array(
            "./hinhanh/sanpham/d09340cb6a7a9663327d7a5f16839c6f.jpg",
            "./hinhanh/sanpham/nha-kho-liti-772652.jpg",
            "./hinhanh/sanpham/OIP.jfif"
        );
        foreach ($images as $img) {
            echo '<div class="slide"><img src="' . $img . '" alt="Slider Image"></div>';
        }
        ?>
    </div>
</div>

    </section>
    
    <style>
    * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .slider-container {
            width: 100%;
            max-width: 1200px;
            height: 600px;
            overflow: hidden;
            position: relative;
            margin: auto;
        }
        .slider {
            display: flex;
            width: 300%; /* 3 ảnh */
            height: 100%;
            animation: slide 100s infinite;
        }
        .slide {
            width: 100%;
            
        }
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @keyframes slide {
    0% { transform: translateX(0); }
    33.33% { transform: translateX(-100%); }
    66.66% { transform: translateX(-200%); }
    99.99% { transform: translateX(-200%); } /* Giữ ảnh cuối cùng một chút */
    100% { transform: translateX(0); } /* Quay lại ảnh đầu */
}

    
    </style>
    <section>
        <h1>Danh Mục Sản Phẩm</h1>
        <div class="category-container">
            <?php 
            require_once("./backend/loaisanpham/db_loaisanpham.php"); 
            
            // Lấy danh sách danh mục sản phẩm
            $tenloaisp = laydanhsachloaisanpham(); 
            
            if (!empty($tenloaisp) && is_array($tenloaisp)) {
                foreach ($tenloaisp as $category) {
                    if (!isset($category['maloaisp']) || !isset($category['tenloaisp'])) {
                        continue; // Bỏ qua nếu thiếu dữ liệu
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
    </section>
    <style>
    .banner-images {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .banner-images img {
        width: calc(33.333% - 10px); /* 3 hình trên hàng ngang */
        max-width: 380px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    
    .banner-images img:hover {
        transform: scale(1.05);
    }
    
    /* Responsive cho màn hình nhỏ */
    @media (max-width: 768px) {
        .banner-images img {
            width: calc(50% - 10px); /* 2 hình trên 1 hàng ở tablet */
        }
    }
    
    @media (max-width: 480px) {
        .banner-images img {
            width: 100%; /* Mỗi hình chiếm full chiều ngang trên mobile */
        }
    }
    
    </style>
    </section>
            <!-- Phần sản phẩm -->
            <section id="sanpham">
                <h1>Sản Phẩm Nổi Bật</h1>
                
    
                <div class="products">
                    <?php
                    // Lấy dữ liệu sản phẩm
                   require_once("./backend/sanpham/db_sanpham.php");
                    hienThi6SanPham();
                    ?>
                    
                </div>
                <form method="post">
    <a href="http://localhost/BTL%20PHP/user.php?action=sanpham" >Xem thêm sản phẩm </a>
    </form>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sanpham'])) {
        header('Location: user.php?action=sanpham');
        exit();
    }
    ?>
    
                
            </section>	
    
         
    <section>
    <br>
    <!-- Danh mục hàng (Nam, Nữ) -->
    <h1>Danh Mục Hàng</h1>
    
        <?php 
        require_once("./backend/sanpham/db_sanpham.php"); 
        
        $danhmuc_hang = layDanhMucHang(); 
        
        if (!empty($danhmuc_hang) && is_array($danhmuc_hang)) {
            foreach ($danhmuc_hang as $hang) { 
                if (!isset($hang['phanloai'])) {
                    continue;
                }
    
                // Lấy 4 sản phẩm ngẫu nhiên thuộc danh mục này
                $sanpham_theo_hang = laySanPhamNgauNhienTheoPhanLoai($hang['phanloai'], 4);
        ?>
        
        <div class="category-section">
            
            </form>
            
            <div class="product-preview">
                <?php foreach ($sanpham_theo_hang as $sp) { ?>
                    <div class="product-item">
                        <img src="./hinhanh/sanpham/<?php echo htmlspecialchars($sp['hinhanh']); ?>" 
                             alt="<?php echo htmlspecialchars($sp['tensp']); ?>" />
                    </div>
                <?php } ?>
            </div>
            <form action="user.php" method="GET">
    <input type="hidden" name="action" value="sanpham">
<input type="hidden" name="phanloai" value="<?php echo htmlspecialchars($hang['phanloai']); ?>" />
    <button type="submit" class="category-link">
        <?php echo htmlspecialchars($hang['phanloai']); ?>
    </button>
</form>

        </div>
        <?php 
            }
        } else {
            echo "<p>Không có danh mục hàng</p>";
        }
        ?>
    </div>
    
    <style>
    .category-section {
        margin-bottom: 40px;
    }
    
    .product-preview {
        display: flex;
        flex-wrap: wrap; /* Đảm bảo hiển thị tốt trên các kích thước màn hình khác nhau */
        gap: 20px;
        justify-content: center; /* Căn giữa sản phẩm */
        margin-top: 15px;
    }
    
    .product-item {
        flex: 1 1 calc(25% - 20px); /* Định kích thước tối ưu cho từng sản phẩm */
        max-width: 250px; /* Giới hạn kích thước */
        text-align: center;
    }
    
    .product-item img {
        width: 200px; /* Tăng kích thước ảnh */
        height: 250px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 4px 4px 8px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease-in-out;
    }
    
    .product-item img:hover {
        transform: scale(1.45); /* Hiệu ứng phóng to khi di chuột */
    }
    .category-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); /* Ô lớn hơn */
        gap: 15px;
        justify-content: center;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .category-link {
        background-color: #400000;
        color: white;
        border: none;
        padding: 15px 20px; /* Tăng kích thước */
        font-size: 17px; /* Chữ to hơn */
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
        text-align: center;
        width: 100%;
    }
    
    .category-link:hover {
        background-color: #fff;
        color: #400000;
        border: 1px solid #400000;
    }
    </style>
    
    
              
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loaisanpham'])) {
        header('Location: user.php?action=sanpham');
        exit();
    }
    ?>
    
    </section>
    
            
      <section>      
            <!-- Phần khuyến mãi -->
            <section id="khuyenmai">
                <h1>Khuyến Mãi</h1>
                <div class="promotions">
                    <?php
                    // Lấy dữ liệu khuyến mãi
                    require_once("./backend/khuyenmai/db_khuyenmai.php");
                    $khuyenmai = laykhuyenmai();
                    foreach ($khuyenmai as $km) {
                echo '<div class="khuyenmai-item">';
                echo '<img src="./hinhanh/khuyenmai/' . htmlspecialchars($km["hinhanh"]) . '" width="800">';
                echo '<h3>' . htmlspecialchars($km['ten_khuyen_mai']) . '</h3>';
                echo '<a href="user.php?action=chitietkhuyenmai&id=' . $km['id'] . '">Xem khuyến mãi</a>';
                echo '</div>';
            }
    
                    ?>
                </div>
            </section>
            
            
            <section>
        <h1>Tin Tức</h1>
        <div class="tintuc-list">
            <?php
            // Lấy dữ liệu tin tức
            require_once("./backend/tintuc/db_tintuc.php");
            $tintuc = laytintuc();
            foreach ($tintuc as $tt) :
            ?>
                <div class="tintuc-item">
                    <img src="./hinhanh/sanpham/<?php echo $tt["hinhanh"]; ?>" width="800" alt="Ảnh tin tức">
                    <h3><?= htmlspecialchars($tt['tieude']) ?></h3>
                    <a href="user.php?action=chitiettintuc&id=<?php echo $tt['id']; ?>">Xem tin tức</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    
     
    
                    
               
        
    </body>
    </html>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        text-align: center;
        background-color: #f9f9f9;
    }
    
    main {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    h2 {
        color: #FFFFFF;
        font-size: 48px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }
    h1 {
        color: #400000;
        font-size: 34px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }
    
    h3 {
        color: #007500;
        font-size: 20px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }
    
    section {
        margin-bottom: 40px;
        padding: 20px;
        background-color: #FFFFFF;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    /* Danh mục sản phẩm, sản phẩm và khuyến mãi */
    .categories, .products, .promotions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        justify-content: center;
        
    }
    
    .category, .product, .khuyenmai-item {
        background-color: #ffffff;
        border: 1px solid #cccccc;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .category h3, .product h3, .khuyenmai-item h3 {
        font-size: 18px;
        color: #007500;
        margin-bottom: 10px;
    }
    
    .product img, .khuyenmai-item img {
        width: 100%;
        height: auto;
        border-radius: 4px;
        margin-bottom: 10px;
        
    }
    
    footer {
        text-align: center;
        background-color: #004d40;
        color: #ffffff;
        padding: 10px;
        margin-top: 40px;
    }
    
    /* Phần khuyến mãi */
    .khuyenmai-item {
        background-color: #ffffff;
        border: 1px solid #cccccc;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        text-align: center;
        overflow: hidden;
        
    }
    
    /* Phần Về Chúng Tôi */
    #vechungtoi {
        margin-top: 40px;
        padding: 20px;
        background-color: #FFFFFF;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    #vechungtoi h2 {
        color: #007500;
        font-size: 24px;
        margin-bottom: 20px;
        text-transform: uppercase;
        text-align: center;
    }
    
    .vechungtoi-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        justify-content: center;
        margin-top: 20px;
    }
    
    .vechungtoi-item {
        background-color: #ffffff;
        border: 1px solid #cccccc;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        text-align: center;
    }
    
    .vechungtoi-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }
    
    .vechungtoi-item img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    
    .vechungtoi-item h3 {
        font-size: 18px;
        font-weight: bold;
        color: #400000;
        margin-bottom: 10px;
    }
    
    .vechungtoi-item p {
        font-size: 14px;
        color: #400000;
        margin-top: 10px;
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .vechungtoi-list {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }
    
    @media (max-width: 480px) {
        .vechungtoi-list {
            grid-template-columns: 1fr;
        }
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .tintuc-list {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }
    
    @media (max-width: 480px) {
        .tintuc-list {
            grid-template-columns: 1fr;
        }
    }
    
    
    
    /* Responsive cho màn hình nhỏ hơn */
    @media (max-width: 1024px) {
        .category-container {
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); /* Vẫn đảm bảo ô lớn */
        }
    }
    
    @media (max-width: 768px) {
        .category-container {
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); /* Điều chỉnh xuống 4-5 cột */
        }
    }
    
    @media (max-width: 480px) {
        .category-container {
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); /* Điều chỉnh xuống 3-4 cột */
        }
    }
    
    /* Phần khuyến mãi */
    #khuyenmai {
        justify-content: center; /* Căn giữa sản phẩm */
        margin-top: 10px;
        max-width: 1180px;
        text-align: center;
        padding: 40px 20px;
        background-color: #ffffff; /* Màu nền nhẹ nhàng */
        border-radius: 10px;
         margin: 0 auto;
    }
    
    .promotions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }
    
    .khuyenmai-item {
        background-color: #ffffff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        width: 300px;
        text-align: center;
    }
    
    .khuyenmai-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }
    
    .khuyenmai-item img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .khuyenmai-item h3 {
        font-size: 18px;
        font-weight: bold;
        color: #400000;
        margin-top: 10px;
        text-transform: uppercase;
    }
    
    .khuyenmai-item a {
        display: inline-block;
        padding: 8px 12px;
        background-color: #400000;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        transition: background 0.3s;
    }
    
    .khuyenmai-item a:hover {
        background-color: #fff;
        color: #400000;
        border: 1px solid #400000;
    }
    
    /* Phần tin tức */
    .tintuc-list {
        
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        padding: 40px 20px;
    }
    
    .tintuc-item {
        width: 300px;
        background-color: #ffffff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        text-align: center;
    }
    
    .tintuc-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }
    
    .tintuc-item img {
        width: 100%;
        max-height: 180px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .tintuc-item h3 {
        font-size: 18px;
        font-weight: bold;
        color: #400000;
        margin-top: 10px;
        text-transform: uppercase;
    }
    
    .tintuc-item a {
        display: inline-block;
        padding: 8px 12px;
        background-color: #400000;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        transition: background 0.3s;
    }
    
    .tintuc-item a:hover {
        background-color: #fff;
        color: #400000;
        border: 1px solid #400000
    }
    
    </style>