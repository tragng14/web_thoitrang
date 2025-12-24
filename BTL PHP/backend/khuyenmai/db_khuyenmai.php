<?php

function inkhuyenmai($id,$ten_khuyen_mai,$hinhanh, $mota, $ngay_bat_dau, $ngay_ket_thuc) {
    $db = connect();

    // Kiểm tra nếu mã nhà cung cấp đã tồn tại
    $check = "SELECT COUNT(*) FROM khuyenmai WHERE id='$id'";
    $stm = $db->prepare($check);
    $stm->execute();
    $count = $stm->fetchColumn();
    
    if ($count > 0) {
        echo "Đã tồn tại mã nhà cung cấp này";
    } else {
        // Thêm nhà cung cấp và sản phẩm vào bảng nhacungcap
        $sql = "INSERT INTO khuyenmai (id,ten_khuyen_mai,hinhanh, mota, ngay_bat_dau, ngay_ket_thuc)  
                VALUES ('$id','$ten_khuyen_mai','$hinhanh', '$mota', '$ngay_bat_dau','$ngay_ket_thuc')";
        $stm = $db->prepare($sql);
        $stm->execute();
        echo "Bạn đã lưu thành công";
    }
}

// Phương thức lấy danh sách nhà cung cấp
function laykhuyenmai() {
    $db = connect();
    $sql = "SELECT * FROM khuyenmai";
    $stm = $db->prepare($sql);
    $stm->execute();
    $khuyenmai = $stm->fetchAll();
    return $khuyenmai;
}


//phương thức xóa
function xoakhuyenmai($id){
	$db=connect();
	$sql="DELETE FROM khuyenmai WHERE id='$id'";
	$db->exec($sql);
	}


// phương thức lấy tên nhà cung cấp theo manhacc
function layidkhuyenmai($id){
	$db=connect();
	$sql="SELECT * FROM khuyenmai WHERE id='$id'";
	$stm=$db->prepare($sql);
	$stm->execute();
	$idkhuyenmai=$stm->fetch();
	return $idkhuyenmai;
	}
	
// phương thức cập nhật thông tin nhà cung cấp	
function capnhatkhuyenmai($id,$ten_khuyen_mai, $hinhanh, $mota, $ngay_bat_dau, $ngay_ket_thuc){
	$db=connect();
	$sql="UPDATE khuyenmai SET ten_khuyen_mai='$ten_khuyen_mai',hinhanh='$hinhanh',mota='$mota',ngay_bat_dau='$ngay_bat_dau',ngay_ket_thuc='$ngay_ket_thuc' WHERE id='$id'";
	$db->exec($sql);
	}	

function hienthi4khuyenmai() {
    // Kết nối đến cơ sở dữ liệu
    require_once("./backend/khuyenmai/db_khuyenmai.php");

    // Lấy 4 khuyến mãi gần nhất từ cơ sở dữ liệu
    $khuyenmai = laykhuyenmai();

    // Kiểm tra nếu có khuyến mãi để hiển thị
    if ($khuyenmai) {
        echo '<div class="khuyenmai-list">';

        // Hiển thị từng khuyến mãi
        foreach ($khuyenmai as $km) {
            echo '<div class="khuyenmai-item">';
            echo '<img src="./hinhanh/sanpham/' . htmlspecialchars($km["hinhanh"]) . '" width="800">';
            echo '<h3>' . htmlspecialchars($km['ten_khuyen_mai']) . '</h3>';
            echo '<a href="user.php?action=chitietkhuyenmai&id=' . $km['id'] . '">Xem khuyến mãi</a>';
            echo '</div>';
        }

        echo '</div>';
    } else {
        echo '<p>Không có khuyến mãi nào để hiển thị.</p>';
    }
}

function timkiemkhuyenmai($search_name) {
    // Kết nối cơ sở dữ liệu
    $db = connect();
    
    $sql = "SELECT * FROM khuyenmai WHERE ten_khuyen_mai LIKE :search_name";
    $stmt = $db->prepare($sql);

    $search_name = "%$search_name%";
    $stmt->bindParam(':search_name', $search_name);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}	

?>



