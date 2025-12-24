<?php
require_once("./backend/baocao/db_baocao.php");
require_once("./backend/sanpham/db_sanpham.php");
require_once("./frontend/donhang/db_donhang.php");

$ngayBatDau = isset($_POST["ngayBatDau"]) ? $_POST["ngayBatDau"] : date('Y-m-01');
$ngayKetThuc = isset($_POST["ngayKetThuc"]) ? $_POST["ngayKetThuc"] : date('Y-m-d');

$donhang = layDonHangDaXacNhan($ngayBatDau, $ngayKetThuc);
$baoCao = layBaoCao($ngayBatDau, $ngayKetThuc);
$sanpham = laysanpham();
$sanphamBanChay = laySanPhamBanChay($ngayBatDau, $ngayKetThuc, 10);
$tongDoanhThu = $baoCao['tongDoanhThu'];
$tongLoiNhuan = $baoCao['tongLoiNhuan'];

	// Gán số lượng bán vào danh sách sản phẩm
foreach ($sanpham as &$sp) {
    $sp['soluongBan'] = 0;
    foreach ($sanphamBanChay as $spBanChay) {
        if ($sp['tensp'] === $spBanChay['tensp']) {
            $sp['soluongBan'] = $spBanChay['soluongdaban'];
            break;
        }
    }
}
unset($sp);

// Sắp xếp sản phẩm theo số lượng bán giảm dần
usort($sanpham, function($a, $b) {
    return $b['soluongBan'] - $a['soluongBan'];
});

$searchTerm = isset($_POST["searchTerm"]) ? trim($_POST["searchTerm"]) : "";


// Gọi hàm tìm kiếm
$sanpham = timKiem($sanpham, $searchTerm);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo kinh doanh</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {
            display: flex;
        }
        .sidebar {
            width: 25%;
            padding: 20px;
            background: #f4f4f4;
        }
        .sidebar button {
            display: block;
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            background: #400000;
			border-radius:5px;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 17px;
        }
        .sidebar button:hover {
background-color: #fff;
    color: #400000;
    border: 1px solid #400000;
        }
        .content {
            width: 100%;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #ddd;
        }
        img {
            max-width: 100px;
        }
		h1 {
			font-size: 30px;
			font-weight: bold;
			color: #400000; /* Màu cam nổi bật */
			text-transform: uppercase;
			text-align: center;
			margin-bottom: 20px;
			text-align:center;
		}
	
		h2 {
			font-size: 24px;
			font-weight: bolder;
			color: #400000; /* Màu xanh dương */
			margin-top: 20px;
			padding-bottom: 5px;
			text-align:center;
			border-bottom: 1px solid #400000; /* Gạch chân tạo điểm nhấn */
		}
		h3 {
			font-size: 22px;
			
			color: #400000; /* Màu xanh dương */
			margin-top: 20px;
			padding-bottom: 5px;
			border-bottom: 2px solid #C0C0C0; /* Gạch chân tạo điểm nhấn */
	}
		label{
			text-align:center;
			}

    </style>
    <script>
        function scrollToSection(id) {
            document.getElementById(id).scrollIntoView({ behavior: "smooth" });
        }
    </script>
</head>
<body>
    <h1>Báo cáo thống kê </h1>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Lọc dữ liệu</h2>
            <br>
            <form method="post">
                <label>Ngày bắt đầu:</label>
                <input type="date" name="ngayBatDau" value="<?php echo $ngayBatDau; ?>" required>
                <label>Ngày kết thúc:</label>
                <input type="date" name="ngayKetThuc" value="<?php echo $ngayKetThuc; ?>" required>
                <input type="submit" value="Lọc">
                <br>
                <br>
                <br>
                <label>Tìm kiếm sản phẩm:</label>
                <input type="text" name="searchTerm" value="<?php echo htmlspecialchars($searchTerm); ?>" placeholder="Nhập tên hoặc mã sản phẩm">
                <input type="submit" value="Lọc">
            </form>
<BR>
            <h2>THỐNG KÊ</h2>
            <br>
            <button onclick="scrollToSection('doanhthu')">Tổng doanh thu và lợi nhuận</button>
            <button onclick="scrollToSection('donhang')">Đơn hàng đã bán</button>
            <button onclick="scrollToSection('sanpham')">Sản phẩm</button>
            <button onclick="window.location.href='./admin.php?action=tonkho'">Xem SẢN PHẨM Tồn Kho</button>
	
        </div>

        <!-- Nội dung chính -->
        <div class="content">
            <h3 id="doanhthu">Tổng doanh thu và lợi nhuận</h3>
            <table>
                <tr><th>Doanh thu</th><th>Lợi nhuận</th></tr>
                <tr>
                    <td><?php echo number_format($tongDoanhThu, 0, ',', '.') . " VNĐ"; ?></td>
                    <td><?php echo number_format($tongLoiNhuan, 0, ',', '.') . " VNĐ"; ?></td>
                </tr>
            </table>

            <h3 id="donhang">ĐƠN HÀNG ĐÃ BÁN</h3>
            <table>
                <tr>
                    <th>STT</th>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                </tr>
                <?php 
                $stt = 1;
                foreach ($donhang as $dh) { ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo htmlspecialchars($dh['donhang_id']); ?></td>
                    <td><?php echo htmlspecialchars($dh['username']); ?></td>
                    <td><?php echo htmlspecialchars($dh['ngaydat']); ?></td>
                    <td><?php echo htmlspecialchars($dh['sanpham_chitiet']); ?></td>
                    <td><?php echo number_format($dh['tongtien'], 0, ',', '.') . " VNĐ"; ?></td>
                    <td><?php echo htmlspecialchars($dh['trangthaidonhang']); ?></td>
                </tr>
                <?php } ?>
            </table>

            <h3 id="sanpham">Sản phẩm</h3>
            <table>
                <tr>
                    <th>STT</th>
                    <th>Mã sản phẩm</th>
                    <th>Tên sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Đã bán</th>
                    <th>Bán chạy</th>
                </tr>
                <?php
                $stt = 1;
                foreach ($sanpham as $v1) {
                    $soluongBanChay = 0;
                    foreach ($sanphamBanChay as $sp) {
                        if ($v1["tensp"] === $sp['tensp']) {
                            $soluongBanChay = $sp['soluongdaban'];
                            break;
                        }
                    }
                ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo $v1["masp"]; ?></td>
                    <td><?php echo $v1["tensp"]; ?></td>
                    <td><img src="./hinhanh/sanpham/<?php echo $v1["hinhanh"]; ?>" width="100"></td>
                    <td><?php echo number_format($soluongBanChay, 0, ',', '.'); ?></td>
                    <td>
                        <?php if ($soluongBanChay > 0) echo "<span style='color: red; font-weight: bold;'>HOT</span>"; ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>
