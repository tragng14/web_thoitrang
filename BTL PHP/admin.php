<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>TRẦN THU TRANG</title>
<link href="css/CSSADMIN.css?v=<?php echo time(); ?>" rel="stylesheet" />
</head>

<body>
	<?php
session_start();
require_once ("./backend/DBTH.php");

if(isset($_GET['action']) && $_GET['action'] == 'dangxuat') {
    session_destroy(); // Hủy session
    header("Location: ./backend/dangnhap.php");
    exit();
}

// Giả định thông tin tài khoản người dùng lưu trong session
$quantri = isset($_SESSION['txt_username']) ? $_SESSION['txt_username'] : '';
?>

<div class="main">
<div class="header">
    <div class="header_col1">
        <img src="hinhanh/logo4.jpg" width="50px" />
    </div>

    <div class="header-menu">
        <div class="menu-item menu-dropdown">
            <button class="menu-btn">Quản Lý</button>
            <div class="menu-content">
                <a href="?action=sanpham">Quản lý sản phẩm</a>
                <a href="?action=loaisanpham">Quản lý loại sản phẩm</a>
                <a href="?action=khachhang">Quản lý tài khoản</a>
                <a href="?action=nhacungcap">Quản lý nhà cung cấp</a>
                <a href="?action=donhang">Quản lý đơn hàng</a>
                
                <a href="?action=tintuc">Quản lý tin tức</a>
                <a href="?action=khuyenmai">Quản lý chương trình khuyến mại</a>
                <a href="?action=gopy">Quản lý góp ý</a>
            </div>
        </div>
		<div class="menu-item"><a href="?action=tonkho">Quản lý tồn kho</a></div>
        <div class="menu-item"><a href="?action=baocao">Báo cáo / Thống kê</a></div>
        <div class="menu-item"><a href="?action=vechungtoi">Giới thiệu cửa hàng</a></div>

        <div class="menu-item menu-dropdown">
            <button class="menu-btn">Tài khoản</button>
            <div class="menu-content">
                <a href="?action=taikhoan">Thông tin tài khoản</a>
                <a href="?action=trangchu">Trang chủ</a>
                <a href="./backend/dangnhap.php">Đăng nhập</a>
                <a href="?action=dangxuat">Đăng xuất</a>
            </div>
        </div>
    </div>
</div>



    <div class="content">
     <?php 
        if(isset($_GET["action"])){
            $action=$_GET["action"];
            switch($action){
				case "taikhoan":
    			require_once("./backend/taikhoanadmin.php");
   				 break;
				 
				 case "trangchu":
    			require_once("./backend/trangchu/trangchu.php");
   				 break;
                case "loaisanpham":
                    require_once("./backend/loaisanpham/loaisanpham.php");
                    break;
                case "themmoiloaisanpham":
                    require_once("./backend/loaisanpham/themmoiloaisanpham.php");
                    break;
				case "capnhatloaisanpham":
                    require_once("./backend/loaisanpham/capnhatloaisanpham.php");
                    break;
					
                case "sanpham":
                    require_once("./backend/sanpham/sanpham.php");
                    break;
                case "themmoisanpham":
                    require_once("./backend/sanpham/themmoisanpham.php");
                    break;
                case "capnhatsanpham":
                    require_once("./backend/sanpham/capnhatsanpham.php");
                    break;
					
				case "khuyenmai":
                    require_once("./backend/khuyenmai/khuyenmai.php");
                    break;
				case "themmoikhuyenmai":
                    require_once("./backend/khuyenmai/themmoikhuyenmai.php");
                    break;
				case "capnhatkhuyenmai":
                    require_once("./backend/khuyenmai/capnhatkhuyenmai.php");
                    break;
					
                case "khachhang":
                    require_once("./backend/khachhang/khachhang.php");
                    break;    
                case "themmoikhachhang":
                    require_once("./backend/khachhang/themmoikhachhang.php");
                    break;
                case "capnhatkhachhang":
                    require_once("./backend/khachhang/capnhatkhachhang.php");
                    break;
					
				case "nhacungcap":
                    require_once("./backend/nhacungcap/nhacungcap.php");
                    break;    
                case "themmoinhacungcap":
                    require_once("./backend/nhacungcap/themmoinhacungcap.php");
                    break;
                case "capnhatnhacungcap":
                    require_once("./backend/nhacungcap/capnhatnhacungcap.php");
                    break;
					
                case "donhang":
                    require_once("./backend/donhang/donhang.php");
                    break;  
				case "themmoidonhang":
                    require_once("./backend/donhang/themmoidonhang.php");
                    break;
                case "capnhatdonhang":
                    require_once("./backend/donhang/capnhatdonhang.php");
                    break;  
					
				 case "tonkho":
                    require_once("./backend/tonkho/tonkho.php");
                    break; 
					
                case "baocao":
                    require_once("./backend/baocao/baocao.php");
                    break; 
					
				case "gopy":
                    require_once("./backend/gopy/gopy.php");
                    break; 
				case "capnhatgopy":
                    require_once("./backend/gopy/capnhatgopy.php");
                    break;   
				
				case "vechungtoi":
                    require_once("./backend/vechungtoi/vechungtoi.php");
                    break;    
                case "themmoivechungtoi":
                    require_once("./backend/vechungtoi/themmoivechungtoi.php");
                    break;
                case "capnhatvechungtoi":
                    require_once("./backend/vechungtoi/capnhatvechungtoi.php");
                    break;	
					
				case "tintuc":
                        require_once("./backend/tintuc/tintuc.php");
                        break;
                case "themmoitintuc":
                        require_once("./backend/tintuc/themmoitintuc.php");
                        break;
                 case "capnhattintuc":
                        require_once("./backend/tintuc/capnhattintuc.php");
                        break;	
				 
            }
        }
        ?>     
    </div>

    <div class="footer">
        Copyright@ Trần Thu Trang
    </div>
</div>

</body>
</html>
<style>
.header {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Logo bên trái, menu chiếm giữa */
    background-color: #400000;
    padding: 10px;
}

.header_col1 {
    flex-shrink: 0; /* Logo cố định, không co lại */
}

.header-menu {
    display: flex;
    justify-content: center; /* Căn giữa toàn bộ menu */
    flex-grow: 1; /* Chiếm toàn bộ không gian còn lại */
    gap: 30px; /* Khoảng cách giữa các menu */
}

.menu-item {
    position: relative;
    text-align: center;
}

.menu-btn {
    background-color: #400000;
    color: white;
    padding: 10px;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.menu-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background-color: #400000;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
    z-index: 999;
    min-width: 200px;
}

.menu-content a {
    color: black;
    padding: 10px;
    text-decoration: none;
    display: block;
}

.menu-dropdown:hover .menu-content {
    display: block;
}

.menu-item a {
    text-decoration: none;
    color: #FFF;
    font-weight: bold;
    padding: 10px 15px;
    display: inline-block;
}

.menu-item a:hover {
	    background-color: #FFFFFF;
    color: #400000;
    border-radius: 5px;
}
</style>