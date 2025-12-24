<?php
require_once("./backend/sanpham/db_sanpham.php");
require_once("./frontend/donhang/db_donhang.php");

$sanpham = laysanpham();
$tongSoLuongTonKho = 0;
$tongVonTonKho = 0;
$tongGiaTriTonKho = 0;
if (isset($_POST['loc'])) {
    $tuKhoa = trim($_POST['timkiem']);
    if (!empty($tuKhoa)) {
        $sanpham = laySanPhamTheoDieuKien($tuKhoa); // Gọi hàm lọc theo điều kiện
    }
}

?>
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

?>
<h1> Quản lý tồn kho </h1>
<!-- Bảng tổng kết tồn kho đưa lên đầu trang -->
<div class="summary">
    <table class="summary-table">
        <tr><th>Tổng số lượng tồn kho</th></tr>
        <tr><td><?php echo $tongSoLuongTonKho; ?></td></tr>
    </table>

    <table class="summary-table">
        <tr><th>Tổng vốn tồn kho</th></tr>
        <tr><td><?php echo number_format($tongVonTonKho, 0, ',', '.') . " VNĐ"; ?></td></tr>
    </table>

    <table class="summary-table">
        <tr><th>Tổng giá trị tồn kho</th></tr>
        <tr><td><?php echo number_format($tongGiaTriTonKho, 0, ',', '.') . " VNĐ"; ?></td></tr>
    </table>
</div>

<div class="container">
    <!-- BỘ LỌC BÊN TRÁI -->
    <div class="filter-panel">
        <h3>Lọc sản phẩm</h3>
        <form method="post">
            <input type="text" name="timkiem" placeholder="Nhập tên/mã sản phẩm">
            <button type="submit" name="loc">Lọc</button>
        </form>
        <!-- Thêm 3 nút tổng số lượng tồn kho, tổng vốn tồn kho, tổng giá trị tồn kho -->
    </div>

    <!-- DANH SÁCH SẢN PHẨM BÊN PHẢI -->
    <div class="product-list">
        <table id="cuon" width="1000" border="2">
            <tr>
                <th>STT</th>
                <th>Mã sản phẩm</th>
                <th>Tên sản phẩm</th>
                <th>Hình ảnh</th>
                <th>Chi tiết</th>
            </tr>
            <?php
            $stt = 1;
            foreach ($sanpham as $k => $v1) {
                $chitietsanpham = layChiTietSanPham($v1['masp']);
            ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td align="center"><?php echo $v1["masp"] ?></td>
                    <td align="center"><?php echo $v1["tensp"] ?></td>
                    <td align="center"><img src="./hinhanh/sanpham/<?php echo $v1["hinhanh"]; ?>" width="100"></td>
                    <td>
                        <table class="chitiet">
                            <tr>
                                <th>Màu sắc</th>
                                <th>Size</th>
                                <th>Giá nhập</th>
                                <th>Giá xuất</th>
                                <th>Khuyến mại</th>
                                <th>Số lượng đã nhập</th>
                                <th>Vốn tồn kho</th>
                                <th>Số lượng tồn</th>
                                <th>Số lượng đã bán</th>
                                <th>Giá trị tồn kho</th>
                            </tr>
                            <?php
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

                                // Cập nhật tổng tồn kho
                                $tongSoLuongTonKho += $soluongtonkho;
                                $tongVonTonKho += $vontonkho;
                                $tongGiaTriTonKho += $giatritonkho;
                            ?>
                                <tr>
                                    <td align="center"><?php echo $ct["mausac"] ?> </td>
                                    <td align="center"><?php echo $ct["size"] ?> </td>
                                    <td align="center"><?php echo number_format($gianhap, 0, ',', '.'); ?> VNĐ</td>
                                    <td align="center"><?php echo number_format($giaxuat, 0, ',', '.'); ?> VNĐ</td>
                                    <td align="center"><?php echo number_format($khuyenmai, 0, ',', '.'); ?> VNĐ</td>
                                    <td align="center"><?php echo $soluongnhap; ?> </td>
                                    <td align="center"><?php echo number_format($vontonkho, 0, ',', '.'); ?> VNĐ</td>
                                    <td align="center"><?php echo $soluongtonkho; ?> </td>
                                    <td align="center"><?php echo $soluongdaban; ?> </td>
                                    <td align="center"><?php echo number_format($giatritonkho, 0, ',', '.'); ?> VNĐ</td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<style>
.summary-button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    background-color: #600000;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
}

.summary-button:hover {
    background-color: #400000;
}
</style>

<style>
/* Định dạng chung */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 20px;
}

h1 {
    font-size: 28px;
    font-weight: bold;
    color: #4a2c2a;
    text-transform: uppercase;
    text-align: center;
    margin-bottom: 20px;
}

.container {
    display: flex;
    gap: 20px;
    max-width: 30ư00px;
    margin: 0 auto;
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
}

.filter-panel button:hover {
    background-color: #fff;
    color: #400000;
    border: 1px solid #400000;

}

/* Danh sách sản phẩm bên phải */
.product-list {
    flex-grow: 1;
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

/* Bảng sản phẩm */
#cuon {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

#cuon th {
    background-color: 400000;
    color: white;
    padding: 12px;
    text-align: center;
}

#cuon td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
    background-color: #fff;
}

#cuon tr:hover {
    background-color: #f5f5f5;
}

#cuon img {
    border-radius: 5px;
    transition: transform 0.2s;
}

#cuon img:hover {
    transform: scale(1.1);
}

/* Bảng chi tiết sản phẩm */
.chitiet {
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
}

.chitiet th {
    background-color: 400000;
    color: white;
    padding: 8px;
}

.chitiet td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
}

/* Căn chỉnh tổng kết tồn kho */
.summary {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    gap: 10px;
}

.summary-table {
    width: 30%;
    border-collapse: collapse;
    text-align: center;
    font-weight: bold;
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.summary-table th {
    background-color: #600000;
    color: white;
    padding: 10px;
}

.summary-table td {
    padding: 10px;
    border: 1px solid #ddd;
}
.tr{
	    background-color: #400000;

	}
</style>