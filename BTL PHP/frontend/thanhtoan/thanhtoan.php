<?php
require_once("./frontend/giohang/db_giohang.php");
require_once("./backend/sanpham/db_sanpham.php");
require_once("./frontend/donhang/db_donhang.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']['txt_username'])) {
    die("Vui lòng đăng nhập.");
}

$username = $_SESSION['user']['txt_username'];
$tenkhachhang = $_SESSION['user']['txt_fullname'];
$email = $_SESSION['user']['txt_email'];
$sodienthoai = $_SESSION['user']['txt_dienthoai'];
$diachi = $_SESSION['user']['txt_diachi'];
$ghichu = ''; // Mặc định để trống

$giohang = laygiohang($username);
$tongtien = 0;
$sanpham = array();

foreach ($giohang as $item) {	
    $giaSauKhuyenMai = max(0, $item['gia'] - $item['khuyenmai']);
    
    $sanpham[] = array(
    'tensanpham' => $item['tensp'],
    'soluong' => $item['soluong'],
    'gia' => $giaSauKhuyenMai,
    'thanhtien' => $item['soluong'] * $giaSauKhuyenMai,
    'mausac' => isset($item['mausac']) ? $item['mausac'] : 'Không có',
    'size' => isset($item['size']) ? $item['size'] : 'Không có',
    'hinhanh' => isset($item['hinhanh']) ? $item['hinhanh'] : 'no-image.jpg'
);


    $tongtien += $item['soluong'] * $giaSauKhuyenMai;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_thanhtoan'])) {
    $tenkhachhang = trim($_POST['tenkhachhang']);
    $email = trim($_POST['email']);
    $sodienthoai = trim($_POST['sodienthoai']);
    $diachi = trim($_POST['diachi']);
    $hinhthucthanhtoan = isset($_POST['hinhthucthanhtoan']) ? trim($_POST['hinhthucthanhtoan']) : 'Thanh toán khi nhận hàng';
    $hinhthucgiaohang = isset($_POST['hinhthucgiaohang']) ? trim($_POST['hinhthucgiaohang']) : 'Giao hàng tận nơi';
    $phivanchuyen = isset($_POST['phivanchuyen']) ? (int)$_POST['phivanchuyen'] : 0;
    $tongtien = isset($_POST['tongtien']) ? (int)$_POST['tongtien'] : 0;
    $trangthaithanhtoan = isset($_POST['trangthaithanhtoan']) ? trim($_POST['trangthaithanhtoan']) : 'Chưa thanh toán';
    $ghichu = isset($_POST['ghichu']) ? trim($_POST['ghichu']) : null;

    if (empty($tenkhachhang) || empty($email) || empty($sodienthoai) || empty($diachi)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin bắt buộc.'); window.history.back();</script>";
        exit;
    }
 // Kiểm tra dữ liệu đầu vào
    if (empty($tenkhachhang) || empty($email) || empty($sodienthoai) || empty($diachi)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin bắt buộc.'); window.history.back();</script>";
        exit;
    }
	session_write_close();

    // Lưu thông tin đơn hàng vào bảng `donhang`
$donhang_id = luuDonHang($tenkhachhang, $email, $sodienthoai, $diachi, $ghichu, $username, $hinhthucthanhtoan, $trangthaithanhtoan, $hinhthucgiaohang, $phivanchuyen, $tongtien);    
if ($donhang_id) {
    // Lưu các chi tiết đơn hàng vào bảng `chitietdonhang`
    foreach ($sanpham as $item) {
        $tensp = $item['tensanpham']; 
        $gia = $item['gia'];
        $soluong = $item['soluong'];
        $thanhtien = $item['thanhtien'];
        $mausac = isset($item['mausac']) ? $item['mausac'] : null;
        $size = isset($item['size']) ? $item['size'] : null;
        $hinhanh = isset($item['hinhanh']) ? $item['hinhanh'] : null;

        // Gọi hàm lưu chi tiết đơn hàng
        if (!luuChiTietDonHang($donhang_id, $tensp, $gia, $soluong, $thanhtien, $mausac, $size, $hinhanh)) {
            echo "<script>alert('Lỗi khi lưu chi tiết đơn hàng!'); window.history.back();</script>";
            exit;
        }
    }

    // ✅ Hiển thị thông báo đặt đơn thành công và chuyển hướng
    echo "<script>alert('Đặt đơn thành công! Mã đơn hàng: $donhang_id'); window.location.href='user.php?action=donhang';</script>";
    exit;
} else {
    // ❌ Nếu lỗi, hiển thị thông báo
    echo "<script>alert('Lỗi khi lưu đơn hàng! Vui lòng thử lại.'); window.history.back();</script>";
    exit;
}
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
    <link rel="stylesheet" href="styles.css">
    
</head>
<body>

<script>
function kiemTraHinhThucThanhToan() {
    const hinhThuc = document.getElementById('hinhthucthanhtoan').value;
    const xacNhanQR = document.getElementById('xacNhanQR');
    const trangThaiThanhToan = document.getElementById('trangthaithanhtoan');
    
    if (hinhThuc === 'Thanh toán bằng QR') {
        xacNhanQR.style.display = 'block';
        trangThaiThanhToan.value = 'Chưa thanh toán'; // Mặc định khi chưa xác nhận
    } else {
        xacNhanQR.style.display = 'none';
        trangThaiThanhToan.value = 'Chưa thanh toán'; // Mặc định cho nhận hàng
    }
}

function xacNhanThanhToan(xacNhan) {
    const trangThaiThanhToan = document.getElementById('trangthaithanhtoan');
    if (xacNhan) {
        trangThaiThanhToan.value = 'Đã thanh toán';
        alert("Thanh toán QR đã được xác nhận!");
    } else {
        trangThaiThanhToan.value = 'Chưa thanh toán';
        alert("Hủy thanh toán QR!");
    }
}

// Hàm cập nhật phí vận chuyển và tổng tiền
function capNhatPhiVanChuyen() {
    const hinhThucGiaoHang = document.getElementById('hinhthucgiaohang').value;
    const phiVanChuyenElement = document.getElementById('phivanchuyen');
    const tongTienElement = document.getElementById('tongtien');
    const phiVanChuyenHidden = document.getElementById('phivanchuyen_hidden');
    const tongTienHidden = document.getElementById('tongtien_hidden');
    
    let phiVanChuyen = 0;
    const tongTienGoc = <?php echo $tongtien; ?>;

    if (hinhThucGiaoHang === 'Giao hàng tận nơi') {
        phiVanChuyen = 20000;
    }

    // Cập nhật hiển thị
    phiVanChuyenElement.innerText = phiVanChuyen.toLocaleString('vi-VN');
    const tongTienMoi = tongTienGoc + phiVanChuyen;
    tongTienElement.innerText = tongTienMoi.toLocaleString('vi-VN') + " VND";
    
    // Cập nhật input ẩn
    phiVanChuyenHidden.value = phiVanChuyen;
    tongTienHidden.value = tongTienMoi;
}
</script>

<form method="POST" action="">
    <!-- Thông tin khách hàng -->
    <div class="form-column">
        <h2>Thông tin khách hàng</h2>
        <label for="tenkhachhang">Tên khách hàng:</label>
        <input type="text" id="tenkhachhang" name="tenkhachhang" value="<?php echo htmlspecialchars($tenkhachhang); ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

        <label for="sodienthoai">Số điện thoại:</label>
        <input type="text" id="sodienthoai" name="sodienthoai" value="<?php echo htmlspecialchars($sodienthoai); ?>">

        <label for="diachi">Địa chỉ giao hàng:</label>
        <textarea id="diachi" name="diachi"><?php echo htmlspecialchars($diachi); ?></textarea>

        <label for="ghichu">Ghi chú:</label>
        <textarea id="ghichu" name="ghichu"><?php echo htmlspecialchars($ghichu); ?></textarea>
    </div>
    
      <!-- Thông tin đơn hàng -->
<div class="form-column">
    <h2>Thông tin sản phẩm</h2>
    <div class="product-list"> <!-- Thêm div bọc danh sách sản phẩm -->
        <?php foreach ($giohang as $item): ?>
            <?php 
            $giaSauKhuyenMai = max(0, $item['gia'] - $item['khuyenmai']); 
            ?>
            <div class="product-item">
                <img src="./hinhanh/sanpham/<?php echo htmlspecialchars($item['hinhanh']); ?>" alt="Hình ảnh sản phẩm">
                <div class="product-info-row">
                    <p><strong><?php echo htmlspecialchars($item['tensp']); ?></strong></p>
                    <p>Màu sắc: <?php echo htmlspecialchars($item['mausac']); ?></p>
                    <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>
                    <p>Giá: <?php echo number_format($giaSauKhuyenMai, 0, ',', '.'); ?> VND</p>
                    <p>Số lượng: <?php echo $item['soluong']; ?></p>
                    <p><strong>Thành tiền: <?php echo number_format($giaSauKhuyenMai * $item['soluong'], 0, ',', '.'); ?> VND</strong></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>


    
    <div class="total-info">
        <center><h3><strong>Tổng thành tiền: <?php echo number_format($tongtien, 0, ',', '.'); ?> VND</h3></strong></center>
    </div>
</div>



    <!-- Thông tin thanh toán -->
    <div class="form-column">
        <h2>Thông tin thanh toán</h2>
                <label for="hinhthucthanhtoan">Hình thức thanh toán:</label>
<select id="hinhthucthanhtoan" name="hinhthucthanhtoan" onchange="kiemTraHinhThucThanhToan()">
    <option value="Thanh toán khi nhận hàng">Thanh toán khi nhận hàng</option>
    <option value="Thanh toán bằng QR">Thanh toán bằng QR</option>
</select>
<!-- Màn hình xác nhận thanh toán QR -->
<div id="xacNhanQR" style="display:none; margin-top:15px;">
    <p>Bạn có chắc chắn muốn thanh toán bằng QR không?</p>
    <button type="button" onclick="xacNhanThanhToan(true)">Xác nhận</button>
    <button type="button" onclick="xacNhanThanhToan(false)">Hủy</button>
</div>

<!-- Input ẩn để lưu trạng thái thanh toán -->
<input type="hidden" id="trangthaithanhtoan" name="trangthaithanhtoan" value="Chưa thanh toán">


        <label for="hinhthucgiaohang">Hình thức giao hàng:</label>
        <select id="hinhthucgiaohang" name="hinhthucgiaohang" onchange="capNhatPhiVanChuyen()">
            <option value="Giao hàng tận nơi">Giao hàng tận nơi</option>
            <option value="Nhận tại cửa hàng">Nhận tại cửa hàng</option>
        </select>

        <p><strong>Phí vận chuyển:</strong> <span id="phivanchuyen">20,000</span> VND</p>
        <input type="hidden" id="phivanchuyen_hidden" name="phivanchuyen" value="20000">

        <h2><strong>Tổng tiền thanh toán:</strong> <span id="tongtien"><?php echo number_format($tongtien + 20000, 0, ',', '.'); ?></span> VND</h2>
        <input type="hidden" id="tongtien_hidden" name="tongtien" value="<?php echo $tongtien + 20000; ?>">

       <br>


        <form method="POST" action="" onsubmit="return disableSubmitButton()">
   <center> <button type="submit" name="btn_thanhtoan" id="btn_thanhtoan">Đặt hàng</button></center>
</form>
<script>
    function disableSubmitButton() {
        document.getElementById('btn_thanhtoan').disabled = true;
        return true;
    }
</script>

    </div>
</form>


</body>
</html>
<style>



/* Cột trái (Thông tin khách hàng) */
.form-column {
    width: 98%;
    max-width: 1170px;
    background: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
}





.product-list {
    display: flex;
    flex-wrap: wrap; /* Đảm bảo các sản phẩm xuống hàng khi không đủ chỗ */
    gap: 20px; /* Khoảng cách giữa các sản phẩm */
    justify-content: space-between; /* Dàn đều sản phẩm trên hàng ngang */
}

.product-item {
    width: calc(33.333% - 20px); /* Mỗi sản phẩm chiếm 1/3 hàng */
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Đảm bảo ảnh không bị quá to */
.product-item img {
    max-width:300px; /* Hoặc đặt max-width cụ thể */
    height: 300px;
    border-radius: 5px;
}


</style>
