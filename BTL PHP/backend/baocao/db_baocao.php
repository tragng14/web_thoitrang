<?php
function layBaoCao($ngayBatDau, $ngayKetThuc) {
    $db = connect();
    $tongDoanhThu = 0;
    $tongGiaVon = 0;
    $tongLoiNhuan = 0;

    $donhang = layDonHangDaXacNhan($ngayBatDau, $ngayKetThuc);
    if (!$donhang) {
        return array('tongDoanhThu' => $tongDoanhThu, 'tongLoiNhuan' => $tongLoiNhuan);
    }

    foreach ($donhang as $dh) {
        $tongDoanhThu += $dh['tongtien'];
    }

    // Truy vấn số lượng đã bán và giá nhập
$sql = "
    SELECT 
        cthd.tensanpham, 
        cthd.mausac, 
        cthd.size, 
        SUM(cthd.soluong) AS soluongdaban, 
        (
            SELECT ctsp.gianhap 
            FROM chitietsanpham ctsp
            JOIN sanpham sp ON ctsp.masp = sp.masp
            WHERE sp.tensp = cthd.tensanpham
                AND ctsp.mausac = cthd.mausac
                AND ctsp.size = cthd.size
            ORDER BY ctsp.ngaynhap DESC 
            LIMIT 1
        ) AS gianhap
    FROM 
        chitietdonhang cthd
    JOIN 
        donhang dh 
    ON 
        cthd.donhang_id = dh.id 
    WHERE 
        dh.ngaydat BETWEEN :ngayBatDau AND :ngayKetThuc
        AND dh.trangthaidonhang IN ('Đã xác nhận đơn hàng', 'Hoàn thành đơn')
    GROUP BY 
        cthd.tensanpham, cthd.mausac, cthd.size
";

$stmt = $db->prepare($sql);
$stmt->bindParam(':ngayBatDau', $ngayBatDau);
$stmt->bindParam(':ngayKetThuc', $ngayKetThuc);
$stmt->execute();
$sanphamBan = $stmt->fetchAll(PDO::FETCH_ASSOC);


foreach ($sanphamBan as $sp) {
    $tongGiaVon += $sp['soluongdaban'] * $sp['gianhap'];
}

$tongLoiNhuan = $tongDoanhThu - $tongGiaVon;


return array('tongDoanhThu' => $tongDoanhThu, 'tongLoiNhuan' => $tongLoiNhuan);
}



// Hàm lấy đơn hàng trong khoảng thời gian
function layDonHangTrongKhoangThoiGian($ngayBatDau, $ngayKetThuc) {
    $db = connect();
    $sql = "SELECT * FROM donhang 
            WHERE ngaydat BETWEEN :ngayBatDau AND :ngayKetThuc 
            
            AND trangthaidonhang = 'Xác nhận đơn'";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':ngayBatDau', $ngayBatDau);
    $stmt->bindParam(':ngayKetThuc', $ngayKetThuc);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result; // Trả về danh sách đơn hàng (có thể rỗng nếu không có đơn hàng)
}

function layDonHangDaXacNhan($ngayBatDau = null, $ngayKetThuc = null) {
    $db = connect();

    // Câu lệnh SQL kết hợp dữ liệu từ bảng `donhang` và `chitietdonhang`
    $sql = "
        SELECT 
            donhang.id AS donhang_id,
            donhang.username,
            donhang.ngaydat,
            donhang.trangthaithanhtoan,
            donhang.trangthaidonhang,
            donhang.tongtien,
            donhang.phivanchuyen,
            GROUP_CONCAT(CONCAT(
                chitietdonhang.tensanpham, ' (x', chitietdonhang.soluong, ') - ', 
                FORMAT(chitietdonhang.thanhtien, 0, 'de_DE'), ' VNĐ'
            ) SEPARATOR '; ') AS sanpham_chitiet
        FROM 
            donhang
        JOIN 
            chitietdonhang 
        ON 
            donhang.id = chitietdonhang.donhang_id
        WHERE 
            donhang.trangthaidonhang IN ('Đã xác nhận đơn hàng', 'Hoàn thành đơn') 
    ";

    // Nếu có lọc khoảng thời gian, thêm điều kiện vào SQL
    if ($ngayBatDau && $ngayKetThuc) {
        $sql .= " AND donhang.ngaydat BETWEEN :ngayBatDau AND :ngayKetThuc";
    }

    $sql .= " GROUP BY donhang.id";

    $stmt = $db->prepare($sql);

    // Gán tham số nếu có lọc thời gian
    if ($ngayBatDau && $ngayKetThuc) {
        $stmt->bindParam(':ngayBatDau', $ngayBatDau);
        $stmt->bindParam(':ngayKetThuc', $ngayKetThuc);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function laySanPhamBanChay($ngayBatDau, $ngayKetThuc) {
    $db = connect();

    $sql = "SELECT sanpham.tensp, SUM(chitietdonhang.soluong) AS soluongdaban
            FROM chitietdonhang
            JOIN sanpham ON chitietdonhang.tensanpham = sanpham.tensp
            JOIN donhang ON chitietdonhang.donhang_id = donhang.id
            WHERE donhang.trangthaidonhang IN ('Đã xác nhận đơn hàng', 'Hoàn thành đơn')
            AND donhang.ngaydat BETWEEN :ngayBatDau AND :ngayKetThuc
            GROUP BY sanpham.tensp
            ORDER BY soluongdaban DESC
			LIMIT 10";

    $stmt = $db->prepare($sql);
    $stmt->bindParam(':ngayBatDau', $ngayBatDau, PDO::PARAM_STR);
    $stmt->bindParam(':ngayKetThuc', $ngayKetThuc, PDO::PARAM_STR);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function layTonKho() {
    $db = connect();

    $sql = "SELECT sanpham.tensp, chitietdonhang.mausac, chitietdonhang.size, 
                   SUM(chitietdonhang.soluong) AS soluongton
            FROM sanpham
            LEFT JOIN chitietdonhang ON sanpham.tensp = chitietdonhang.tensanpham
            GROUP BY sanpham.tensp, chitietdonhang.mausac, chitietdonhang.size";

    $stmt = $db	->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function timKiem($sanpham, $tuKhoa) {
    if ($tuKhoa === "") {
        return $sanpham;
    }
    return array_filter($sanpham, function($sp) use ($tuKhoa) {
        return stripos($sp['tensp'], $tuKhoa) !== false || stripos($sp['masp'], $tuKhoa) !== false;
    });
}

?>