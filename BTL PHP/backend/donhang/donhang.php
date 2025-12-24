<?php
require_once("./frontend/donhang/db_donhang.php");

// Lấy danh sách đơn hàng từ cơ sở dữ liệu
$donhang = laydonhang();

$search_name = '';
if (isset($_POST['search_name'])) {
    $search_name = trim($_POST['search_name']);
}

// Kiểm tra tìm kiếm
if (!empty($search_name)) {
    $donhang = timkiemdonhang($search_name);
} else {
    $donhang = laydonhang();
}

// Hàm lấy chi tiết sản phẩm theo mã đơn hàng
function laychitietdonhang($id_donhang) {
    $db = connect();
    $sql_chitiet = "SELECT * FROM chitietdonhang WHERE donhang_id = :donhang_id";
    $stmt = $db->prepare($sql_chitiet);
    $stmt->bindParam(":donhang_id", $id_donhang, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<style>
#cuon {
    display: block;
    overflow-x: auto;
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
    margin-top: 20px;
    border-radius: 10px;
}
#cuon th, #cuon td {
    padding: 12px 15px;
    text-align: center;
    vertical-align: middle;
    border: 1px solid #ddd;
    transition: background-color 0.3s ease;
}
#cuon th {
    background-color: #400000;
    color: white;
    font-weight: bold;
}
#cuon td {
    background-color: #f9f9f9;
}
#cuon tr:hover {
    background-color: #f1f1f1;
}
.chitiet-table {
    border: 1px solid #ccc;
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
}
.chitiet-table th, .chitiet-table td {
    border: 1px solid #ccc;
    padding: 5px;
    font-size: 13px;
    text-align: center;
}
.chitiet-table th {
    background-color: #f0f0f0;
    font-weight: bold;
}
</style>

<form action="" method="post">
    <table>
        <tr>
            <th>QUẢN LÝ ĐƠN HÀNG</th>
        </tr>
        <tr>
            <td>
                <input type="text" name="search_name" placeholder="Tìm kiếm đơn hàng theo SDT..." value="<?php echo htmlspecialchars($search_name); ?>">
                <input type="submit" value="Tìm kiếm">
            </td>
        </tr>
    </table>
</form>

<table id="cuon" border="2">
    <tr>
        <th>Mã đơn hàng</th>
        <th>Họ và tên</th>
        <th>Tên đăng nhập</th>
        <th>Email</th>
        <th>Số điện thoại</th>
        <th>Địa chỉ</th>
        <th>Chi tiết sản phẩm</th>
        <th>Phí vận chuyển</th>
        <th>Tổng tiền</th>
        <th>Ghi chú</th>
        <th>Ngày đặt</th>
        <th>Trạng thái</th>
        <th>Hình thức thanh toán</th>
        <th>Trạng thái thanh toán</th>
        <th>Hình thức giao hàng</th>
        <th>Cập nhật</th>
    </tr>

    <?php foreach ($donhang as $dh): ?>
    <tr>
        <td><?php echo $dh['donhang_id']; ?></td>
        <td><?php echo htmlspecialchars($dh['tenkhachhang']); ?></td>
        <td><?php echo htmlspecialchars($dh['username']); ?></td>
        <td><?php echo htmlspecialchars($dh['email']); ?></td>
        <td><?php echo htmlspecialchars($dh['sodienthoai']); ?></td>
        <td><?php echo htmlspecialchars($dh['diachi']); ?></td>

        <td>
            <!-- Bảng chi tiết sản phẩm nhỏ -->
            <table class="chitiet-table">
                <tr>
                    <th>Tên SP</th>
                    <th>Màu sắc</th>
                    <th>Size</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
                <?php
                $chitiet = laychitietdonhang($dh['donhang_id']);
                if (!empty($chitiet)) {
                    foreach ($chitiet as $sp) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($sp['tensanpham']) . "</td>";
                        echo "<td>" . htmlspecialchars($sp['mausac']) . "</td>";
                        echo "<td>" . htmlspecialchars($sp['size']) . "</td>";
                        echo "<td>" . htmlspecialchars($sp['soluong']) . "</td>";
                        echo "<td>" . number_format($sp['thanhtien'], 0, ',', '.') . " VND</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Không có sản phẩm</td></tr>";
                }
                ?>
            </table>
        </td>

        <td><?php echo number_format($dh['phivanchuyen'], 0, ',', '.'); ?> VND</td>
        <td><?php echo number_format($dh['tongtien'], 0, ',', '.'); ?> VND</td>
        <td><?php echo htmlspecialchars($dh['ghichu']); ?></td>
        <td><?php echo $dh['ngaydat']; ?></td>
        <td><?php echo htmlspecialchars($dh['trangthaidonhang']); ?></td>
        <td><?php echo htmlspecialchars($dh['hinhthucthanhtoan']); ?></td>
        <td><?php echo htmlspecialchars($dh['trangthaithanhtoan']); ?></td>
        <td><?php echo htmlspecialchars($dh['hinhthucgiaohang']); ?></td>

        <td>
            <a href="./admin.php?action=capnhatdonhang&id=<?php echo $dh['donhang_id']; ?>">Cập nhật</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
