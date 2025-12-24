<?php

function insanpham($manhacc, $maloaisp, $masp, $phanloai, $tensp, $hinhanh, $gianhap, $giaxuat, $khuyenmai, $motasp, $ngaynhap) {
    $db = connect();
    $sql = "INSERT INTO sanpham (manhacc, maloaisp, masp, phanloai, tensp, hinhanh, gianhap, giaxuat, khuyenmai, motasp, ngaynhap) 
            VALUES (:manhacc, :maloaisp, :masp, :phanloai, :tensp, :hinhanh, :gianhap, :giaxuat, :khuyenmai, :motasp, :ngaynhap)";
    $stmt = $db->prepare($sql);

    $stmt->bindParam(':manhacc', $manhacc);
    $stmt->bindParam(':maloaisp', $maloaisp);
    $stmt->bindParam(':masp', $masp);
    $stmt->bindParam(':phanloai', $phanloai);
    $stmt->bindParam(':tensp', $tensp);
    $stmt->bindParam(':hinhanh', $hinhanh);
    $stmt->bindParam(':gianhap', $gianhap);
    $stmt->bindParam(':giaxuat', $giaxuat);
    $stmt->bindParam(':khuyenmai', $khuyenmai);
    $stmt->bindParam(':motasp', $motasp);
    
    if ($ngaynhap == '') {
        $stmt->bindValue(':ngaynhap', null, PDO::PARAM_NULL);
    } else {
        $stmt->bindParam(':ngaynhap', $ngaynhap);
    }

    if ($stmt->execute()) {
        return $masp; 
    } else {
        print_r($stmt->errorInfo()); 
        return false;
    }
}


function themChitietSanpham($masp, $mausac, $size, $soluong, $gianhap, $giaxuat, $khuyenmai, $ngaynhap) {
    $db = connect();

    $sql_check_sp = "SELECT masp FROM sanpham WHERE masp = :masp";
    $stmt_check_sp = $db->prepare($sql_check_sp);
    $stmt_check_sp->bindParam(':masp', $masp);
    $stmt_check_sp->execute();
    if (!$stmt_check_sp->fetch(PDO::FETCH_ASSOC)) {
        return "Lỗi sanpham không tồn tại!";
    }

    $sql_check = "SELECT soluong FROM chitietsanpham WHERE masp = :masp AND mausac = :mausac AND size = :size";
    $stmt_check = $db->prepare($sql_check);
    $stmt_check->bindParam(':masp', $masp);
    $stmt_check->bindParam(':mausac', $mausac);
    $stmt_check->bindParam(':size', $size);
    $stmt_check->execute();
    $result = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $soluong_moi = $result['soluong'] + $soluong; // Cá»™ng dá»“n sá»‘ lÆ°á»£ng
        $sql_update = "UPDATE chitietsanpham SET soluong = :soluong, gianhap = :gianhap, 
                       giaxuat = :giaxuat, khuyenmai = :khuyenmai, ngaynhap = :ngaynhap
                       WHERE masp = :masp AND mausac = :mausac AND size = :size";
        $stmt_update = $db->prepare($sql_update);
        $stmt_update->bindParam(':soluong', $soluong_moi);
        $stmt_update->bindParam(':gianhap', $gianhap);
        $stmt_update->bindParam(':giaxuat', $giaxuat);
        $stmt_update->bindParam(':khuyenmai', $khuyenmai);
        if ($ngaynhap == '') {
            $stmt_update->bindValue(':ngaynhap', null, PDO::PARAM_NULL);
        } else {
            $stmt_update->bindParam(':ngaynhap', $ngaynhap);
        }
        $stmt_update->bindParam(':masp', $masp);
        $stmt_update->bindParam(':mausac', $mausac);
        $stmt_update->bindParam(':size', $size);

        if ($stmt_update->execute()) {
            return "Cập nhật thành công!";
        } else {
            print_r($stmt_update->errorInfo());
            return "Lỗi cập nhật!";
        }
    } else {
        $sql_insert = "INSERT INTO chitietsanpham (masp, mausac, size, soluong, gianhap, giaxuat, khuyenmai, ngaynhap) 
                       VALUES (:masp, :mausac, :size, :soluong, :gianhap, :giaxuat, :khuyenmai, :ngaynhap)";
        $stmt_insert = $db->prepare($sql_insert);
        $stmt_insert->bindParam(':masp', $masp);
        $stmt_insert->bindParam(':mausac', $mausac);
        $stmt_insert->bindParam(':size', $size);
        $stmt_insert->bindParam(':soluong', $soluong);
        $stmt_insert->bindParam(':gianhap', $gianhap);
        $stmt_insert->bindParam(':giaxuat', $giaxuat);
        $stmt_insert->bindParam(':khuyenmai', $khuyenmai);
        if ($ngaynhap == '') {
            $stmt_insert->bindValue(':ngaynhap', null, PDO::PARAM_NULL);
        } else {
            $stmt_insert->bindParam(':ngaynhap', $ngaynhap);
        }

        if ($stmt_insert->execute()) {
            return "Thêm sản phẩm thành công!";
        } else {
            print_r($stmt_insert->errorInfo());
            return "Lỗi thêm sản phẩm!";
        }
    }
}

function layChiTietSanPham($masp) {
    $db = connect();
    $sql = "SELECT id, mausac, size, soluong, gianhap, giaxuat, khuyenmai, ngaynhap, motasp 
            FROM chitietsanpham WHERE masp = :masp";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':masp', $masp);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function laysanpham() {
    $db = connect();
    $sql = "
        SELECT 
            sp.masp, 
            sp.tensp, 
            sp.hinhanh, 
            sp.phanloai,
            sp.motasp,
            MIN(ctsp.giaxuat) AS giaxuat, 
            MIN(ctsp.khuyenmai) AS khuyenmai
        FROM 
            sanpham sp
        INNER JOIN 
            chitietsanpham ctsp ON sp.masp = ctsp.masp
        GROUP BY 
            sp.masp, sp.tensp, sp.hinhanh, sp.phanloai, sp.motasp
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $sanphams = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($sanphams as &$sp) {
        $sql_ct = "SELECT mausac, size, soluong FROM chitietsanpham WHERE masp = :masp";
        $stmt_ct = $db->prepare($sql_ct);
        $stmt_ct->bindParam(":masp", $sp['masp']);
        $stmt_ct->execute();
        $sp['chitiet'] = $stmt_ct->fetchAll(PDO::FETCH_ASSOC);
    }

    return $sanphams;
}

	

function laymasanpham($masp) {
    $db = connect();
    
    $sql = "SELECT * FROM sanpham WHERE masp = :masp";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':masp', $masp, PDO::PARAM_STR);
    $stmt->execute();
    $sanpham = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$sanpham) {
        echo "Không có thông tin: $masp";
        return null;
    }

    $sql_ct = "SELECT * FROM chitietsanpham WHERE masp = :masp";
    $stmt_ct = $db->prepare($sql_ct);
    $stmt_ct->bindParam(':masp', $masp, PDO::PARAM_STR);
    $stmt_ct->execute();
    $sanpham['chitiet'] = $stmt_ct->fetchAll(PDO::FETCH_ASSOC);

    return $sanpham;
}


function xoasanpham($masp) {
    $db = connect();
    
		
    $sql_chitiet = "DELETE FROM chitietsanpham WHERE masp = :masp";
    $stmt_chitiet = $db->prepare($sql_chitiet);
    $stmt_chitiet->bindParam(':masp', $masp);
    $stmt_chitiet->execute();

    $sql = "DELETE FROM sanpham WHERE masp = :masp";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':masp', $masp);
    
    if (!$stmt->execute()) {
        print_r($stmt->errorInfo()); 
    } else {
        echo "Xóa sản phẩm thành công!";
    }

    return true;
}

function capnhatsanpham($manhacc, $maloaisp, $masp, $phanloai, $tensp, $hinhanh, $gianhap, $giaxuat, $khuyenmai, $motasp, $ngaynhap) {
    $db = connect();
    $sql = "UPDATE sanpham SET manhacc=:manhacc, maloaisp=:maloaisp, phanloai=:phanloai, 
            tensp=:tensp, hinhanh=:hinhanh, gianhap=:gianhap, giaxuat=:giaxuat, 
            khuyenmai=:khuyenmai, motasp=:motasp, ngaynhap=:ngaynhap WHERE masp=:masp";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':manhacc', $manhacc);
    $stmt->bindParam(':maloaisp', $maloaisp);
    $stmt->bindParam(':masp', $masp);
    $stmt->bindParam(':phanloai', $phanloai);
    $stmt->bindParam(':tensp', $tensp);
    $stmt->bindParam(':hinhanh', $hinhanh);
    $stmt->bindParam(':gianhap', $gianhap);
    $stmt->bindParam(':giaxuat', $giaxuat);
    $stmt->bindParam(':khuyenmai', $khuyenmai);
    $stmt->bindParam(':motasp', $motasp);
    $stmt->bindParam(':ngaynhap', $ngaynhap);
    return $stmt->execute();
}

function capnhatChitietSanpham($masp, $mausac, $size, $soluong, $gianhap, $giaxuat, $khuyenmai, $ngaynhap) {
    $db = connect();

    $sql = "UPDATE chitietsanpham 
            SET soluong=:soluong, gianhap=:gianhap, giaxuat=:giaxuat, khuyenmai=:khuyenmai, ngaynhap=:ngaynhap 
            WHERE masp=:masp AND mausac=:mausac AND size=:size";

    $stmt = $db->prepare($sql);
    $stmt->bindParam(':masp', $masp);
    $stmt->bindParam(':mausac', $mausac);
    $stmt->bindParam(':size', $size);
    $stmt->bindParam(':soluong', $soluong);
    $stmt->bindParam(':gianhap', $gianhap);
    $stmt->bindParam(':giaxuat', $giaxuat);
    $stmt->bindParam(':khuyenmai', $khuyenmai);
    $stmt->bindParam(':ngaynhap', $ngaynhap);

    return $stmt->execute();
}




function timkiemSanpham($search_name) {
    $db = connect();

    // Chuẩn hóa chuỗi tìm kiếm (trim bỏ khoảng trắng)
    $search_query = trim($search_name);

    // Đảm bảo không có lỗi injection
    $sql = "SELECT * FROM sanpham WHERE BINARY tensp LIKE :search_name";
    $stmt = $db->prepare($sql);

    // Thêm dấu % vào từ khóa tìm kiếm
    $search_param = "%$search_query%";
    $stmt->bindParam(':search_name', $search_param, PDO::PARAM_STR);

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function laythongtinsanpham($id_or_tensp, $column) {
    $db = connect();

    $sql = "SELECT sp.masp,sp.maloaisp, sp.tensp, sp.hinhanh, sp.phanloai, sp.motasp, 
                   ct.mausac, ct.size, ct.gianhap, ct.giaxuat, ct.khuyenmai, ct.soluong 
            FROM sanpham sp 
            JOIN chitietsanpham ct ON sp.masp = ct.masp
            WHERE sp." . $column . " = :value";

    $stmt = $db->prepare($sql);
    $stmt->bindValue(':value', $id_or_tensp, PDO::PARAM_STR);
    $stmt->execute();

    $sanpham = null;
    $chiTietGia = array(); 
    $dsMauSac = array();
    $dsSize = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (!$sanpham) {
            $sanpham = array(
                "masp" => $row["masp"],
				"maloaisp" => $row["maloaisp"],
                "tensp" => $row["tensp"],
                "hinhanh" => $row["hinhanh"],
                "phanloai" => $row["phanloai"],
                "motasp" => $row["motasp"],
            );
        }

        $mausac = trim($row["mausac"]);
        $size = trim($row["size"]);

        if (!in_array($mausac, $dsMauSac)) {
            $dsMauSac[] = $mausac;
        }
        if (!in_array($size, $dsSize)) {
            $dsSize[] = $size;
        }

        $chiTietGia[$mausac][$size] = array(
            "gianhap" => (float)$row["gianhap"],
            "giaxuat" => (float)$row["giaxuat"],
            "khuyenmai" => (float)$row["khuyenmai"],
            "soluong" => (int)$row["soluong"]
        );
    }

    if ($sanpham) {
        $sanpham["dsMauSac"] = $dsMauSac;
        $sanpham["dsSize"] = $dsSize;
        $sanpham["chiTietGia"] = $chiTietGia;
    }

    return $sanpham;
}

function laygiatheomausacvsize($tensp, $mausac, $size) {
    $db = connect();

    $sql_masp = "SELECT masp FROM sanpham WHERE tensp = ? LIMIT 1";
    $stmt_masp = $db->prepare($sql_masp);
    $stmt_masp->execute(array($tensp));
    $masp_row = $stmt_masp->fetch();

    if (!$masp_row) {
        return false; 
    }

    $masp = $masp_row['masp'];

    $sql = "SELECT gianhap, giaxuat, khuyenmai, soluong FROM chitietsanpham 
            WHERE masp = ? AND mausac = ? AND size = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute(array($masp, $mausac, $size));
    $result = $stmt->fetch();

    return $result ?: false;
}


function hienThi6SanPham() {
    $db = connect();

    $sql = "SELECT s.masp, s.tensp, s.hinhanh, c.giaxuat, c.khuyenmai 
            FROM sanpham s
            JOIN chitietsanpham c 
            ON c.id = (
                SELECT id FROM chitietsanpham 
                WHERE masp = s.masp 
                ORDER BY khuyenmai DESC, giaxuat DESC 
                LIMIT 1
            )
            ORDER BY s.masp DESC
            LIMIT 8";

    $stmt = $db->prepare($sql);
    $stmt->execute();
    $sanpham = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($sanpham) {
        foreach ($sanpham as $v1) {
            $giaSauKhuyenMai = $v1["giaxuat"] - $v1["khuyenmai"]; // TÃ­nh giÃ¡ sau khuyáº¿n mÃ£i
            ?>
        <div class="sanpham">
    <img src="./hinhanh/sanpham/<?php echo htmlspecialchars($v1["hinhanh"]); ?>" alt="<?php echo htmlspecialchars($v1["tensp"]); ?>" />
    <div class="info">
        <h3><?php echo htmlspecialchars($v1["tensp"]); ?></h3>

        <?php if ($v1["khuyenmai"] > 0) { ?>
            <p class="price-old"><?php echo number_format($v1["giaxuat"], 0, ',', '.'); ?> VND</p>
            <p class="price-after"><?php echo number_format($giaSauKhuyenMai, 0, ',', '.'); ?> VND</p>
        <?php } else { ?>
            <p class="price-after"><?php echo number_format($v1["giaxuat"], 0, ',', '.'); ?> VND</p>
        <?php } ?>


        <a href="user.php?action=chitietsanpham&id=<?php echo urlencode($v1['masp']); ?>" class="buy-now">Mua ngay</a>
        
    </div>
</div>

            <?php
        }
    } else {
        echo "<p>Không có sản phẩm</p>";
    }
}


function layDanhMucHang() {
$db = connect();
    $sql = "SELECT DISTINCT phanloai FROM sanpham WHERE phanloai IS NOT NULL";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}
function laysanphamtheophanloai($phanloai) {
    $db = connect();
    if (!$db) {
        die("Lỗi kết nối");
    }

    $sql = "SELECT sp.masp, sp.tensp, sp.hinhanh, 
                   MIN(ctsp.giaxuat) AS giaxuat, 
                   MIN(ctsp.khuyenmai) AS khuyenmai 
            FROM sanpham sp 
            JOIN chitietsanpham ctsp ON sp.masp = ctsp.masp
            WHERE sp.phanloai = :phanloai
            GROUP BY sp.masp, sp.tensp, sp.hinhanh";

    $stmt = $db->prepare($sql);
    $stmt->bindParam(':phanloai', $phanloai, PDO::PARAM_STR);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function laySanPhamNgauNhienTheoPhanLoai($phanloai, $limit = 4) {
    $db = connect();
    $sql = "SELECT hinhanh, tensp FROM sanpham WHERE phanloai = :phanloai ORDER BY RAND() LIMIT :limit";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':phanloai', $phanloai, PDO::PARAM_STR);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function timkiemspuser($search_name, $phanloai = null, $maloaisp = null) {
    $db = connect();
    if (!$db) {
        die("Lỗi kết nối.");
    }
	

    $sql = "SELECT sp.masp, sp.tensp, sp.hinhanh, 
                   MIN(ctsp.giaxuat) AS giaxuat, 
                   MIN(ctsp.khuyenmai) AS khuyenmai 
            FROM sanpham sp 
            JOIN chitietsanpham ctsp ON sp.masp = ctsp.masp
            WHERE sp.tensp LIKE :search_name";

    if (!empty($phanloai)) {
        $sql .= " AND sp.phanloai = :phanloai";
    }

    if (!empty($maloaisp)) {
        $sql .= " AND sp.maloaisp = :maloaisp";
    }

    $sql .= " GROUP BY sp.masp, sp.tensp, sp.hinhanh";

    $stmt = $db->prepare($sql);
    $search_param = "%$search_name%";
    $stmt->bindParam(':search_name', $search_param, PDO::PARAM_STR);
    
    if (!empty($phanloai)) {
        $stmt->bindParam(':phanloai', $phanloai, PDO::PARAM_STR);
    }

    if (!empty($maloaisp)) {
        $stmt->bindParam(':maloaisp', $maloaisp, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}
function locSanPhamTheoGia($min, $max) {
    $db = connect();

    // Đảm bảo giá trị min/max hợp lệ
    if ($min < 0) $min = 0;
    if ($max <= 0) $max = PHP_INT_MAX;

    $query = "
        SELECT sp.masp, sp.tensp, sp.hinhanh, ctsp.giaxuat, ctsp.khuyenmai 
        FROM sanpham sp
        JOIN chitietsanpham ctsp ON sp.masp = ctsp.masp
        WHERE (ctsp.giaxuat - ctsp.khuyenmai) BETWEEN :min AND :max
        GROUP BY sp.masp
    ";

    try {
        $stmt = $db->prepare($query);
        $stmt->bindParam(':min', $min, PDO::PARAM_INT);
        $stmt->bindParam(':max', $max, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Nếu không có sản phẩm nào, thêm thông báo
        if (empty($data)) {
            return array("message" => "Không tìm thấy sản phẩm nào phù hợp với tiêu chí lọc.");
        }

        return $data;
    } catch (PDOException $e) {
        return array("error" => "Lỗi SQL: " . $e->getMessage());
    }
}

function laySanPhamTheoDieuKien($tuKhoa) {
    $db = connect();

    $sql = "SELECT * FROM sanpham WHERE masp LIKE ? OR tensp LIKE ?";
    $stmt = $db->prepare($sql);
    $tuKhoa = "%" . $tuKhoa . "%"; 
    $stmt->execute(array($tuKhoa, $tuKhoa)); 
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>