	<?php
function ingiohang($tensp, $hinhanh, $mausac, $size, $gia, $khuyenmai, $soluong, $thanhtien, $tongtienhang, $phivanchuyen, $tongthanhtoan, $ngaytao, $username) {
    $db = connect();
    if (!$db) {
        return false;
    }

    try {
        // Kiểm tra sản phẩm có tồn tại chưa
        $check = "SELECT soluong FROM giohang WHERE tensp = ? AND mausac = ? AND size = ? AND username = ?";
        $stm = $db->prepare($check);
        $stm->execute(array($tensp, $mausac, $size, $username));
        $existingProduct = $stm->fetch(PDO::FETCH_ASSOC);

        if ($existingProduct) {
            // Nếu sản phẩm đã có, cập nhật số lượng và tổng tiền
            $soluongMoi = $existingProduct['soluong'] + $soluong;
            $thanhtienMoi = $soluongMoi * ($gia - $khuyenmai);

            $sql = "UPDATE giohang 
                    SET soluong = ?, thanhtien = ?, tongtienhang = ?, tongthanhtoan = ?
                    WHERE tensp = ? AND mausac = ? AND size = ? AND username = ?";
            $stm = $db->prepare($sql);
            $stm->execute(array($soluongMoi, $thanhtienMoi, $thanhtienMoi, $thanhtienMoi, $tensp, $mausac, $size, $username));
        } else {
            // Nếu chưa có, thêm mới vào giỏ hàng
            $sql = "INSERT INTO giohang (tensp, hinhanh, mausac, size, gia, khuyenmai, soluong, thanhtien, tongtienhang, phivanchuyen, tongthanhtoan, ngaytao, username)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stm = $db->prepare($sql);
            $stm->execute(array($tensp, $hinhanh, $mausac, $size, $gia, $khuyenmai, $soluong, $thanhtien, $tongtienhang, $phivanchuyen, $tongthanhtoan, $ngaytao, $username));
        }

        return true;
    } catch (PDOException $e) {
        die("Lỗi truy vấn: " . $e->getMessage());
    }
}


// Lấy thông tin giỏ hàng của người dùng, bao gồm màu sắc và size
function laygiohang($username) { 
    try {
        $db = connect(); // Kết nối cơ sở dữ liệu
        $sql = "SELECT gh.tensp, gh.hinhanh, 
                       COALESCE(ctsp.giaxuat, 0) AS gia, 
                       COALESCE(ctsp.khuyenmai, 0) AS khuyenmai, 
                       gh.soluong, gh.mausac, gh.size 
                FROM giohang gh
                LEFT JOIN sanpham sp ON gh.tensp = sp.tensp 
                LEFT JOIN chitietsanpham ctsp ON sp.masp = ctsp.masp 
                                              AND gh.mausac = ctsp.mausac 
                                              AND gh.size = ctsp.size
                WHERE gh.username = :username";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Lỗi truy xuất giỏ hàng: " . $e->getMessage());
        return array();
    }
}




// Lấy thông tin sản phẩm trong giỏ hàng theo tên sản phẩm và username
function laythongtingiohang($tensp, $mausac, $size, $username) {
    $db = connect();
    if (!$db) return false;

    try {
        $sql = "SELECT * FROM giohang WHERE tensp = ? AND mausac = ? AND size = ? AND username = ?";
        $stm = $db->prepare($sql);
        $stm->execute();
        return $stm->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Lỗi truy vấn: " . $e->getMessage());
        return false;
    }
}


// Cập nhật số lượng sản phẩm trong giỏ hàng với màu sắc và size
function capnhatgiohang($tensp, $mausac, $size, $soluong, $username) {
    $db = connect();
    if (!$db) {
        die('kết nối thất bại.');
    }

    // Lấy giá xuất và khuyến mãi từ bảng chitietsanpham
    $sqlGia = "SELECT giaxuat, khuyenmai FROM chitietsanpham 
               WHERE masp = (SELECT masp FROM sanpham WHERE tensp = ?) 
               AND mausac = ? AND size = ?";
    $stmtGia = $db->prepare($sqlGia);
    $stmtGia->execute(array($tensp, $mausac, $size));

    $giaRow = $stmtGia->fetch(PDO::FETCH_ASSOC);
    if (!$giaRow) {
        die("Không tìm thấy giá xuất cho sản phẩm này.");
    }

    $giaxuat = intval($giaRow["giaxuat"]);
    $khuyenmai = intval($giaRow["khuyenmai"]);
    $thanhtien = max(0, $soluong * ($giaxuat - $khuyenmai));

    // Cập nhật giỏ hàng với số lượng và tổng tiền mới
    $sql = "UPDATE giohang 
            SET soluong = ?, 
                thanhtien = ? 
            WHERE tensp = ? AND mausac = ? AND size = ? AND username = ?";

    $stmt = $db->prepare($sql);
    $stmt->execute(array($soluong, $thanhtien, $tensp, $mausac, $size, $username));
}


// Xóa toàn bộ giỏ hàng của người dùng
function xoaGioHang($username) {
    $db = connect();
    $sql = "DELETE FROM giohang WHERE username = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute(array($username));
}


function xoagiohangtheotensp($tensp, $username) {
    $db = connect();
    $tensp = trim(htmlspecialchars($tensp, ENT_QUOTES, 'UTF-8'));
    $username = trim(htmlspecialchars($username, ENT_QUOTES, 'UTF-8'));

    try {
        echo "Tên sản phẩm (SQL): $tensp <br>";
        echo "Tên người dùng (SQL): $username <br>";

        $sql = "DELETE FROM giohang WHERE tensp = :tensp AND username = :username";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':tensp', $tensp, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();

        echo "Số dòng bị xóa: " . $stmt->rowCount() . "<br>";
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        die("Lỗi khi xóa sản phẩm: " . $e->getMessage());
    }
}






?>
