<?php
function luuDonHang($tenkhachhang, $email, $sodienthoai, $diachi, $ghichu, $username, $hinhthucthanhtoan, $trangthaithanhtoan, $hinhthucgiaohang, $phivanchuyen, $tongtien) {
    $db = connect();

    // Thêm đơn hàng mới với trạng thái mặc định 'Chờ xác nhận'
    $sql = "INSERT INTO donhang (
                username, tenkhachhang, email, sodienthoai, diachi, ghichu,
                hinhthucthanhtoan, trangthaithanhtoan, hinhthucgiaohang,
                phivanchuyen, tongtien, trangthaidonhang, ngaydat
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Chờ xác nhận', NOW()
            )";

    $stmt = $db->prepare($sql);
    $stmt->execute(array(
        $username, $tenkhachhang, $email, $sodienthoai, $diachi, $ghichu,
        $hinhthucthanhtoan, $trangthaithanhtoan, $hinhthucgiaohang,
        $phivanchuyen, $tongtien
    ));

    // Lấy ID của đơn hàng vừa tạo
    $lastInsertId = $db->lastInsertId();

    // Cập nhật số lượng đã bán (nếu có)
foreach ($sanpham as $sp) {
    capNhatSoLuongDaBan($sp['tensanpham'], $sp['mausac'], $sp['size']);
}
    // Xóa giỏ hàng sau khi lưu đơn hàng
    xoaGioHang($username);

    return $lastInsertId;
}

function luuChiTietDonHang($donhang_id, $tensanpham, $gia, $soluong, $thanhtien, $mausac, $size, $hinhanh) {
    $db = connect();
    $sql = "INSERT INTO chitietdonhang (donhang_id, tensanpham, gia, soluong, thanhtien, mausac, size, hinhanh)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    $result = $stmt->execute(array($donhang_id, $tensanpham, $gia, $soluong, $thanhtien, $mausac, $size, $hinhanh));

    if (!$result) {
        $error = $stmt->errorInfo();
        echo "Lỗi SQL: " . $error[2]; // Hiển thị lỗi SQL
        exit();
    }

    return $result;
}


function laydonhang() {
    $db = connect();
$sql = "SELECT dh.id AS donhang_id, dh.tenkhachhang,dh.username, dh.email, dh.sodienthoai, dh.diachi, 
               GROUP_CONCAT(cts.tensanpham SEPARATOR ' - ') AS danh_sach_san_pham,
               GROUP_CONCAT(cts.soluong SEPARATOR ' - ') AS danh_sach_so_luong,
               GROUP_CONCAT(FORMAT(cts.thanhtien, 0) SEPARATOR ' - ') AS danh_sach_thanh_tien,
               dh.tongtien, dh.ghichu, dh.ngaydat, dh.trangthaidonhang, 
               dh.hinhthucthanhtoan, dh.trangthaithanhtoan, dh.hinhthucgiaohang, dh.phivanchuyen
        FROM donhang dh
        JOIN chitietdonhang cts ON dh.id = cts.donhang_id
        GROUP BY dh.id
        ORDER BY dh.id";


    $stmt = $db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Hàm cập nhật số lượng đã bán vào bảng `tonkho`
function capNhatSoLuongDaBan($tensanpham, $mausac, $size) {
    try {
        $db = connect(); // Kết nối CSDL
        
        // Lấy tổng số lượng đã bán theo từng màu sắc và size
        $tongSoLuongDaBan = laySoLuongDaBan($tensanpham, $mausac, $size);
        
        // Cập nhật bảng `tonkho`
        $sql = "UPDATE tonkho 
                SET soluongdaban = :tongSoLuong 
                WHERE tensanpham = :tensanpham 
                AND mausac = :mausac 
                AND size = :size";
                
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':tongSoLuong', $tongSoLuongDaBan, PDO::PARAM_INT);
        $stmt->bindParam(':tensanpham', $tensanpham, PDO::PARAM_STR);
        $stmt->bindParam(':mausac', $mausac, PDO::PARAM_STR);
        $stmt->bindParam(':size', $size, PDO::PARAM_STR);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Lỗi khi cập nhật số lượng đã bán: " . $e->getMessage());
        return false;
    }
}

function laydonhangtheousername($username) {
    $db = connect();

    // Lấy danh sách đơn hàng theo username
    $sql = "SELECT * FROM donhang WHERE username = :username";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->execute();
    $donhangs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($donhangs as &$donhang) {
        // Lấy chi tiết đơn hàng cho từng đơn
        $sql_chitiet = "SELECT * FROM chitietdonhang WHERE donhang_id = :donhang_id";
        $stmt_chitiet = $db->prepare($sql_chitiet);
        $stmt_chitiet->bindParam(":donhang_id", $donhang['id'], PDO::PARAM_INT);
        $stmt_chitiet->execute();
        $donhang['chitiet'] = $stmt_chitiet->fetchAll(PDO::FETCH_ASSOC);
    }

    return $donhangs;
}


function taoMaDonHang() {
    $db = connect();
    $sql = "SELECT MAX(id) AS max_id FROM donhang";
    $stmt = $db->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return isset($result['max_id']) ? $result['max_id'] + 1 : 1;
}


// Kiểm tra mã đơn hàng đã tồn tại chưa
function kiemTraMaDonHangTonTai($id) {
    $db = connect();
    $sqlCheck = "SELECT id FROM donhang WHERE id = :id";
    $stmtCheck = $db->prepare($sqlCheck);
    $stmtCheck->bindParam(':id', $id, PDO::PARAM_INT);
    $stmtCheck->execute();
    
    return $stmtCheck->rowCount() > 0; // Trả về true nếu tồn tại, false nếu không
}

function layDonHangTheoID($id_donhang) {
    $db = connect();

    // Lấy thông tin đơn hàng
    $stmt = $db->prepare("SELECT * FROM donhang WHERE id = :id");
    $stmt->bindParam(':id', $id_donhang, PDO::PARAM_INT);
    $stmt->execute();
    $donhang = $stmt->fetch(PDO::FETCH_ASSOC); // Lưu kết quả vào biến

    if (!$donhang) {
        return null; // Nếu không có đơn hàng, trả về null
    }

    // Lấy chi tiết sản phẩm của đơn hàng
    $stmt_ct = $db->prepare("
        SELECT tensanpham, mausac, size, soluong, gia, thanhtien, hinhanh
        FROM chitietdonhang 
        WHERE donhang_id = :id
    ");
    $stmt_ct->bindParam(':id', $id_donhang, PDO::PARAM_INT);
    $stmt_ct->execute();
    $donhang['chitiet'] = $stmt_ct->fetchAll(PDO::FETCH_ASSOC); // Gán danh sách sản phẩm vào key 'chitiet'

    return $donhang; // Trả về đơn hàng kèm danh sách sản phẩm
}



function capNhatTrangThaiDonHang($username, $trangthaidonhang) {
    try {
        $db = connect();
$sql = "UPDATE donhang SET trangthaidonhang = :trangthaidonhang 
        WHERE username = :username AND trangthaidonhang NOT IN ('Hủy đơn', 'Đã xác nhận đơn hàng')";
        $stmt = $db->prepare($sql);
        
        // Đảm bảo kiểu dữ liệu đúng
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':trangthaidonhang', $trangthaidonhang, PDO::PARAM_STR); 
        
        if ($stmt->execute()) {
            return $stmt->rowCount(); // Trả về số dòng bị ảnh hưởng
        } else {
            return false;
        }
    } catch (PDOException $e) {
        error_log("Lỗi cập nhật trạng thái đơn hàng: " . $e->getMessage());
        return false;
    }
}

function capnhatdonhang($id, $trangthaidonhang) {
    $db = connect();
    $sql = "UPDATE donhang SET trangthaidonhang = :trangthaidonhang WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':trangthaidonhang', $trangthaidonhang, PDO::PARAM_STR);
    return $stmt->execute();
}

function timkiemdonhang($search_name) { 
    $db = connect();
    
    $sql = "
        SELECT 
            dh.id AS donhang_id, dh.tenkhachhang, dh.username, dh.email, dh.sodienthoai, dh.diachi, 
            dh.phivanchuyen, dh.tongtien, dh.ghichu, dh.ngaydat, dh.trangthaidonhang, 
            dh.hinhthucthanhtoan, dh.trangthaithanhtoan, dh.hinhthucgiaohang
        FROM donhang dh
        WHERE dh.sodienthoai LIKE :search_name
    ";
    
    $stmt = $db->prepare($sql);
    $search_name = "%$search_name%";
    $stmt->bindParam(':search_name', $search_name);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);	
}



// Lấy chi tiết đơn hàng theo mã đơn hàng và username
function laychitietdonhangtheoid($id_donhang, $username) {
    // Kết nối đến CSDL
    $db = connect();

    // Truy vấn lấy thông tin đơn hàng chính
    $sql = "SELECT * FROM donhang WHERE id = :id AND username = :username";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(":id", $id_donhang, PDO::PARAM_INT);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->execute();
    $donhang = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($donhang) {
        // Truy vấn lấy danh sách sản phẩm trong đơn hàng
        $sql_chitiet = "SELECT * FROM chitietdonhang WHERE donhang_id = :donhang_id";
        $stmt_chitiet = $db->prepare($sql_chitiet);
        $stmt_chitiet->bindParam(":donhang_id", $id_donhang, PDO::PARAM_INT);
        $stmt_chitiet->execute();
        $donhang['chitiet'] = $stmt_chitiet->fetchAll(PDO::FETCH_ASSOC); // Lưu vào mảng 'chitiet'
    }

    return $donhang; // Trả về đơn hàng kèm danh sách sản phẩm chi tiết
}
function laySoLuongDaBan($tensanpham, $mausac, $size) {
    try {
        $db = connect(); // Kết nối CSDL

        $sql = "SELECT SUM(ct.soluong) AS tongSoLuong
                FROM chitietdonhang ct
                JOIN donhang dh ON ct.donhang_id = dh.id
                WHERE ct.tensanpham = :tensanpham
                AND ct.mausac = :mausac
                AND ct.size = :size
                AND dh.trangthaidonhang IN ('Đã xác nhận đơn hàng', 'Hoàn thành đơn')";

        $stmt = $db->prepare($sql);
        $stmt->bindParam(':tensanpham', $tensanpham, PDO::PARAM_STR);
        $stmt->bindParam(':mausac', $mausac, PDO::PARAM_STR);
        $stmt->bindParam(':size', $size, PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return isset($result['tongSoLuong']) ? (int)$result['tongSoLuong'] : 0;
    } catch (PDOException $e) {
        error_log("Lỗi truy vấn số lượng đã bán: " . $e->getMessage());
        return 0;
    }
}


?>
