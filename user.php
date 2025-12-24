<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>TRẦN THU TRANG </title>
<link href="css/CSS.css?v=<?php echo time(); ?>" rel="stylesheet" />
</head>

<body>
<?php
session_start();
require_once ("./backend/DBTH.php");
require_once("./backend/sanpham/db_sanpham.php");
if(isset($_GET['action']) && $_GET['action'] == 'dangxuat') {
    session_destroy(); // Hủy session
    header("Location: ./backend/dangnhap.php");
    exit();
}

// Giả định thông tin tài khoản người dùng lưu trong session
$quantri = isset($_SESSION['txt_username']) ? $_SESSION['txt_username'] : '';
// Xử lý tìm kiếm sản phẩm
if (isset($_POST['search_name'])) {
    $search_name = trim($_POST['search_name']);
}


$search_name = isset($_GET['search_name']) ? trim($_GET['search_name']) : '';

if (!empty($search_name)) {
    $sanpham = timkiemSanpham($search_name);
} else {
    $sanpham = laysanpham();
}




?>

<div class="main">
    <div class="header">
        <div class="header_col1">
            <img src="hinhanh/logo4.jpg" width="80px" />
            <style>
			.header_col1 img {
    width: 80px; /* Giảm chiều rộng logo */
    height: auto; /* Giữ tỷ lệ khung hình */
}

			</style>
        </div>
        
       <div class="header_menu">
    <ul class="nav-menu">
        <li><a href="user.php?action=trangchu">Trang chủ</a></li>
        <li><a href="user.php?action=sanpham">Sản phẩm</a></li>
        
        <li><a href="user.php?action=vechungtoi">Về chúng tôi</a></li>
        <li><a href="user.php?action=khuyenmai">Khuyến mãi</a></li>
        <li><a href="user.php?action=tintuc">Tin tức</a></li>
        <li><a href="user.php?action=gopy">Góp ý</a></li>
    </ul>
<form action="user.php" method="GET" class="search-form">
    <input type="hidden" name="action" value="sanpham">
    <input type="text" name="search_name" placeholder="Tìm kiếm sản phẩm..." 
        value="<?php echo htmlspecialchars($search_name); ?>" 
        onkeydown="if(event.key === 'Enter'){this.form.submit();}">
</form>

    
        </div>
<div class="account-dropdown">
    <input name="account-dropdown-btn" type="button" value="Tài khoản" class="account-dropdown-btn" />
    <div class="account-dropdown-content">
        <a href="?action=taikhoan">Thông tin tài khoản</a>
        <a href="user.php?action=giohang">Giỏ hàng</a>
        <a href="user.php?action=donhang">Đơn hàng của bạn</a>
        <a href="./backend/dangnhap.php">Đăng nhập</a>
        <a href="?action=dangxuat" class="btn-logout">Đăng xuất</a>
    </div>
</div>
    </div>
</div>

<style>
.header_menu {
    display: flex;
    justify-content: space-between;
    align-items: center;
	 border-bottom: 1px solid #ddd;
    padding: 10px 15px; /* Thêm padding cho cả thanh menu để rộng thoáng hơn */
}

.nav-menu {
    list-style-type: none;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 15px; /* Khoảng cách giữa các mục */
	   background-color: #400000;
    color: white;
}

.nav-menu li {
    display: inline;
    border-radius: 5px;
}

.nav-menu li a {
    text-decoration: none;
    font-weight: bold;
    padding: 8px 12px;
    transition: all 0.3s ease;
	background-color: #400000;
    color: white;
	
}

.nav-menu li a:hover {
 	background-color: white;
    color: #400000;
    border-radius: 5px;
}

.search-form {
    display: flex;
    align-items: center;
    margin-left: 20px; /* Thêm khoảng cách giữa menu và ô tìm kiếm */
}

.search-form input[type="text"] {
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 220px;
}

.search-form {
    display: flex;
    align-items: center;
}

.search-form input[type="text"] {
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 220px;
}

</style>



    <div class="content">
          <?php 
   
      
        if(isset($_GET["action"])){
            $action=$_GET["action"];
            switch($action){
				case "taikhoan":
    			require_once("./frontend/taikhoan/taikhoan.php");
   				 break;
				

				case "trangchu":
					require_once("./frontend/trangchu/trangchu.php");
                    break;	
                case "sanpham":
                    require_once("./frontend/sanpham/sanphamuser.php");
                    break;
				case "chitietsanpham":
                    require_once("./frontend/sanpham/chitietsanpham.php");
                    break;
				case "giohang":
                    require_once("./frontend/giohang/giohang.php");
                    break;
				case "donhang":
                    require_once("./frontend/donhang/donhang.php");
                    break;
				case "chitietdonhang":
                    require_once("./frontend/donhang/chitietdonhang.php");
                    break;
				case "thanhtoan":
                    require_once("./frontend/thanhtoan/thanhtoan.php");
                    break;
				case "vechungtoi":
					require_once("./frontend/vechungtoi/vechungtoi.php");
                    break;
					
				case "khuyenmai":
					require_once("./frontend/khuyenmai/khuyenmai.php");
                    break;
				case "chitietkhuyenmai":
					require_once("./frontend/khuyenmai/chitietkhuyenmai.php");
                    break;
					
               case "timkiem":
					require_once("./frontend/sanpham/chitietsanpham.php");
					break;  

				case "gopy":
    			require_once("./frontend/gopy/gopy.php");
   				 break;
				 
				 case "tintuc":
                  require_once("./frontend/tintuc/tintuc.php");
                 break;
                 case "chitiettintuc":
				require_once("./frontend/tintuc/chitiettintuc.php");
                 break;

            }
        }
        ?>     
  
  <div class="footer">
        Copyright@ Trần Thu Trang
    </div>

</body>
</html>
