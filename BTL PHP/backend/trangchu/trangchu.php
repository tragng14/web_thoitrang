<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
    <link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
</head>
<body>

<?php
require_once("./backend/sanpham/db_sanpham.php");
require_once("./frontend/donhang/db_donhang.php");

require_once ("./backend/DBTH.php");

if(isset($_GET['action']) && $_GET['action'] == 'dangxuat') {
    session_destroy(); // Hủy session
    header("Location: ./backend/dangnhap.php");
    exit();
}
// Bắt đầu session nếu chưa khởi tạo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user']['txt_username']) || empty($_SESSION['user']['txt_username'])) {
    echo "<div class='login-alert'>
            <p>Bạn cần <a href='./backend/dangnhap.php'>Đăng nhập</a> trước.</p>
          </div>
          <style>
              .login-alert {
                  background-color: #ffe6e6;
                  color: #d9534f;
                  border: 1px solid #d9534f;
                  padding: 15px;
                  border-radius: 5px;
                  text-align: center;
                  width: 50%;
                  margin: 20px auto;
                  font-size: 16px;
              }
              .login-alert a {
                  color: #d9534f;
                  font-weight: bold;
                  text-decoration: none;
                  margin-left: 5px;
              }
              .login-alert a:hover {
                  text-decoration: underline;
              }
          </style>";
    exit();
}
$username = $_SESSION['user']['txt_username']; // Đảm bảo gán giá trị cho username từ session
$sanpham = laysanpham();
$tongSoLuongTonKho = 0;
$tongVonTonKho = 0;
$tongGiaTriTonKho = 0;
require_once("./backend/baocao/db_baocao.php");

?>
<div class="content">
    <h2>Trang Admin quản lý hệ thống bán quần áo</h2>
            
<br>
<br>
    <?php 
	foreach ($sanpham as $v1) {
    $chitietsanpham = layChiTietSanPham($v1['masp']);
    foreach ($chitietsanpham as $ct) {
        $gianhap = (float)$ct["gianhap"];
        $giaxuat = (float)$ct["giaxuat"];
        $khuyenmai = (float)$ct["khuyenmai"];
        $giaxuatSauKhuyenMai = $khuyenmai > 0 ? $giaxuat - $khuyenmai : $giaxuat;

        $soluongnhap = $ct["soluong"];
        $soluongdaban = laySoLuongDaBan($v1["tensp"], $ct["mausac"], $ct["size"]);
        $soluongtonkho = $soluongnhap - $soluongdaban;
        $vontonkho = $soluongnhap * $gianhap;
        $giatritonkho = $giaxuatSauKhuyenMai * $soluongtonkho;

        // Cập nhật tổng tồn kho trước khi hiển thị
        $tongSoLuongTonKho += $soluongtonkho;
        $tongVonTonKho += $vontonkho;
        $tongGiaTriTonKho += $giatritonkho;
    }
}
$ngayBatDau = isset($_POST["ngayBatDau"]) ? $_POST["ngayBatDau"] : date('Y-m-01');
$ngayKetThuc = isset($_POST["ngayKetThuc"]) ? $_POST["ngayKetThuc"] : date('Y-m-d');

$baoCao = layBaoCao($ngayBatDau, $ngayKetThuc);

$tongDoanhThu = $baoCao['tongDoanhThu'];
$tongLoiNhuan = $baoCao['tongLoiNhuan'];


?>
<!-- Bảng tổng kết tồn kho đưa lên đầu trang -->
<div class="summary">
    <table class="summary-table">
        <tr><th>số lượng tồn kho</th></tr>
        <tr><td><?php echo $tongSoLuongTonKho; ?></td></tr>
    </table>

    <table class="summary-table">
        <tr><th> vốn tồn kho</th></tr>
        <tr><td><?php echo number_format($tongVonTonKho, 0, ',', '.') . " VNĐ"; ?></td></tr>
    </table>

    <table class="summary-table">
        <tr><th> giá trị tồn kho</th></tr>
        <tr><td><?php echo number_format($tongGiaTriTonKho, 0, ',', '.') . " VNĐ"; ?></td></tr>
    </table>
    <table class="summary-table">
                <tr><th>Doanh thu</th>
                <tr>
                    <td><?php echo number_format($tongDoanhThu, 0, ',', '.') . " VNĐ"; ?></td>

                </tr>
                <table class="summary-table">
                <tr><th>Lợi nhuận</th></tr>
                 <tr><td><?php echo number_format($tongLoiNhuan, 0, ',', '.') . " VNĐ"; ?></td>
                </tr>
            </table>
</div>
        
            
<br>
<br>

</div>


<style>
/* Định dạng chung */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 20px;
}

h1, h2 {
    text-align: center;
    color: #400000;
    margin-bottom: 20px;
    padding: 10px;
    background: #600000;
    color: white;
    border-radius: 8px;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
}

h2:hover {
    background-color: #fff;
    color: #400000;
    border: 1px solid #400000;
}

/* Container */
.container {
    display: flex;
    gap: 20px;
    max-width: 1200px;
    margin: 0 auto;
    flex-wrap: wrap;
    justify-content: center;
}

/* Bộ lọc bên trái */
.filter-panel {
    width: 280px;
    padding: 15px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.filter-panel h3 {
    margin-bottom: 10px;
    color: #600000;
}

.filter-panel input {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.filter-panel button {
    width: 100%;
    padding: 10px;
    background-color: #600000;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.filter-panel button:hover {
    background-color: #fff;
    color: #400000;
    border: 1px solid #400000;
}

/* Bảng tổng kết tồn kho */
.summary {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 20px;
    gap: 15px;
	font-size: 18px;

}

.summary-table {
    width: 30%;
    min-width: 350px;
    border-collapse: collapse;
    text-align: center;
    font-weight: bold;
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
	font-size: 20px;
}

.summary-table th {
    background-color: #400000;
    color: white;
    padding: 10px;
	font-size: 18px;
}

.summary-table td {
    padding: 10px;
    border: 1px solid #ddd;
}

/* Nút bấm điều hướng */
.btn-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.content a {
    display: inline-block;
    padding: 15px 30px;
    font-size: 18px;
    color: white;
    background: #400000;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
    font-weight: bold;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
}

.content a:hover {
    background-color: #fff;
    color: #400000;
    border: 1px solid #400000;
}

/* Responsive */
@media (max-width: 768px) {
    .btn-container {
        flex-direction: column;
    }
    .summary {
        flex-direction: column;
        align-items: center;
    }
    .summary-table {
        width: 90%;
    }
}
</style>