<?php
require_once("./backend/sanpham/db_sanpham.php");
require_once("./frontend/giohang/db_giohang.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
	
	
$username = isset($_SESSION['user']['txt_username']) ? $_SESSION['user']['txt_username'] : null;

// Lấy thông tin sản phẩm theo id hoặc tên
$id = isset($_GET['id']) ? $_GET['id'] : null;
$tensp = isset($_GET['tensp']) ? trim($_GET['tensp']) : (isset($_POST['tensp']) ? trim($_POST['tensp']) : null);

if ($id) {
    $v1 = laythongtinsanpham($id, 'masp');
} elseif ($tensp) {
    $v1 = laythongtinsanpham($tensp, 'tensp');
} else {
    die("Không có thông tin sản phẩm.");
}

if (!$v1) {
    die("Không tìm thấy sản phẩm.");
}

// Lấy danh sách màu sắc và size
$dsMauSac = isset($v1["dsMauSac"]) ? $v1["dsMauSac"] : array();
$dsSize = isset($v1["dsSize"]) ? $v1["dsSize"] : array();

// Xác định màu sắc và size mặc định
if (!isset($_SESSION['mausac']) || !in_array($_SESSION['mausac'], $dsMauSac)) {
    $_SESSION['mausac'] = !empty($dsMauSac) ? $dsMauSac[0] : null;
}
if (!isset($_SESSION['size']) || !in_array($_SESSION['size'], $dsSize)) {
    $_SESSION['size'] = !empty($dsSize) ? $dsSize[0] : null;
}

$mausacChon = $_SESSION['mausac'];
$sizeChon = $_SESSION['size'];

$gianhap = $giaxuat = $khuyenmai = 0;
if ($mausacChon && $sizeChon && isset($v1["chiTietGia"][$mausacChon][$sizeChon])) {
    $gianhap = $v1["chiTietGia"][$mausacChon][$sizeChon]["gianhap"];
    $giaxuat = $v1["chiTietGia"][$mausacChon][$sizeChon]["giaxuat"];
    $khuyenmai = $v1["chiTietGia"][$mausacChon][$sizeChon]["khuyenmai"];
}

// Xử lý chọn màu/size
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['chon_mausac'])) {
        $_SESSION['mausac'] = $_POST['chon_mausac'];
        $mausacChon = $_POST['chon_mausac'];
    }
    if (isset($_POST['chon_size'])) {
        $_SESSION['size'] = $_POST['chon_size'];
        $sizeChon = $_POST['chon_size'];
    }

    // Nếu bấm "Thêm vào giỏ hàng"
    if (isset($_POST['action_them'])) {

	if (!$username) {
    // Lưu lại trang hiện tại để quay lại sau khi đăng nhập
    $_SESSION['trang_truoc_do'] = $_SERVER['REQUEST_URI'];
    
    // Chuyển hướng đến trang đăng nhập
        echo "<script>alert('Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng!'); window.location.href='./backend/dangnhap.php';</script>";
    exit;
}

        if (!$mausacChon || !$sizeChon) {
            $loiChon = "Vui lòng chọn đầy đủ màu sắc và size trước khi thêm vào giỏ hàng.";
        } else {
            $sanphamTrongGio = laythongtingiohang($v1['tensp'], $mausacChon, $sizeChon, $username);

            if ($sanphamTrongGio) {
                $soluongMoi = $sanphamTrongGio['soluong'] + 1;
                capnhatgiohang($v1['tensp'], $mausacChon, $sizeChon, $soluongMoi, $username);
            } else {
                $thanhtien = max(0, $giaxuat - $khuyenmai);
                $tongthanhtoan = $thanhtien;

                $result = ingiohang(
                    $v1['tensp'], $v1['hinhanh'], $mausacChon, $sizeChon,
                    $giaxuat, $khuyenmai, 1, $thanhtien, $thanhtien, 0,
                    $tongthanhtoan, date("Y-m-d H:i:s"), $username
                );

                if ($result) {
                    echo "<script>alert('Sản phẩm đã được thêm vào giỏ hàng!'); window.location.href='user.php?action=giohang';</script>";
                    exit;
                } else {
                    $loiChon = "Không thể thêm sản phẩm vào giỏ hàng.";
                }
            }
        }
    }
}
?>

<!-- Giao diện chi tiết sản phẩm -->
<div class="chitietsanpham">
    <div class="hinhanh">
        <img src="./hinhanh/sanpham/<?php echo $v1['hinhanh']; ?>" alt="<?php echo $v1['tensp']; ?>" />
    </div>
    <div class="thongtinsanpham">
        <h1><?php echo $v1['tensp']; ?></h1>
        <p class="maloaisp">Mã loại sản phẩm: <?php echo $v1['maloaisp']; ?></p>
        <p class="motasp"><?php echo $v1['motasp']; ?></p>

        <?php if (!empty($loiChon)) : ?>
            <p style="color:red;"><?php echo $loiChon; ?></p>
        <?php endif; ?>

        <!-- Hiển thị giá -->
        <div class="gia">
            <?php if ($khuyenmai > 0) {
                $giaSauKhuyenMai = $giaxuat - $khuyenmai;
                echo "<span class='giaxuat'>" . number_format($giaxuat, 0, ',', '.') . " VND</span>";
                echo "<span class='giasau'>" . number_format($giaSauKhuyenMai, 0, ',', '.') . " VND</span>";
            } else {
                echo "<span class='giasau'>" . number_format($giaxuat, 0, ',', '.') . " VND</span>";
            } ?>
        </div>

        <form method="POST">
            <input type="hidden" name="tensp" value="<?php echo $v1['tensp']; ?>">

           <!-- Chọn màu sắc -->
<p class="mausac">Màu sắc:</p>
<?php foreach ($dsMauSac as $mau) { ?>
    <button type="submit" name="chon_mausac" value="<?php echo $mau; ?>"
        style="border: 2px solid <?php echo ($mausacChon == $mau) ? '#400000' : 'black'; ?>;
               background: <?php echo ($mausacChon == $mau) ? '#400000' : 'white'; ?>;
               color: <?php echo ($mausacChon == $mau) ? 'white' : '#400000'; ?>;
               padding: 10px 20px;  /* Tăng padding để ô to hơn */
               font-size: 16px;     /* Tăng cỡ chữ */
               margin: 5px;
               cursor: pointer;
               border-radius: 5px;  /* Bo góc nhẹ */
               min-width: 80px;     /* Đảm bảo ô có kích thước tối thiểu */
               text-align: center;">
        <?php echo $mau; ?>
    </button>
<?php } ?>

<!-- Chọn size -->
<p class="size">Size:</p>
<?php foreach ($dsSize as $size) { ?>
    <button type="submit" name="chon_size" value="<?php echo $size; ?>"
        style="border: 2px solid <?php echo ($sizeChon == $size) ? '#400000' : 'black'; ?>;
               background: <?php echo ($sizeChon == $size) ? '#400000' : 'white'; ?>;
               color: <?php echo ($sizeChon == $size) ? 'white' : '#400000'; ?>;
               padding: 10px 20px;  /* Tăng padding */
               font-size: 16px;     /* Tăng cỡ chữ */
               margin: 5px;
               cursor: pointer;
               border-radius: 5px;
               min-width: 80px;
               text-align: center;">
        <?php echo $size; ?>
    </button>
<?php } ?>


            <br><br>
            <!-- Nút thêm vào giỏ hàng luôn hiển thị -->
            <input type="submit" name="action_them" value="Thêm vào giỏ hàng">
            <div>
       <center><a href="javascript:history.back()" class="button">Quay lại</a></center>

</div>

        </form>
    </div>
    
</div>
