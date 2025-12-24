<?php

function intintuc($id,$tieude,$hinhanh,$noidung_file) {
    $db = connect();

    // Kiểm tra nếu mã tin tức đã tồn tại
    $check = "SELECT COUNT(*) FROM tintuc WHERE id='$id'";
    $stm = $db->prepare($check);
    $stm->execute();
    $count = $stm->fetchColumn();
    if ($count > 0) {
        echo "Đã tồn tại mã tin tức này";
    } else {
        // Thêm tintuc và  vào bảng 
        $sql = "INSERT INTO tintuc (id,tieude,hinhanh,noidung_file )  
                VALUES ('$id','$tieude','$hinhanh','$noidung_file')";
        $stm = $db->prepare($sql);
        $stm->execute();
        echo "Bạn đã lưu thành công";
    }
}
// Phương thức lấy danh sách tin tức
function laytintuc() {
    $db = connect();
    $sql = "SELECT * FROM tintuc";
    $stm = $db->prepare($sql);
    $stm->execute();
    $tintuc = $stm->fetchAll();
    return $tintuc;
}


//phương thức xóa
function xoatintuc($id){
	$db=connect();
	$sql="DELETE FROM tintuc WHERE id='$id'";
	$db->exec($sql);
	}
// phương thức lấy tên tin tức 
function layidtintuc($id){
	$db=connect();
	$sql="SELECT * FROM tintuc WHERE id='$id'";
	$stm=$db->prepare($sql);
	$stm->execute();
	$idtintuc=$stm->fetch();
	return $idtintuc;
	}
	
// phương thức cập nhật tin tức
function capnhattintuc($id, $tieude, $noidung_file, $hinhanh) {
    $db = connect();
    $sql = "UPDATE tintuc SET tieude = ?, hinhanh = ?, noidung_file = ? WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute(array($tieude, $hinhanh, $noidung_file, $id));
}


function timkiemtintuc($search_name) {
    // Kết nối cơ sở dữ liệu
    $db = connect();
    
    $sql = "SELECT * FROM tintuc WHERE tieude LIKE :search_name";
    $stmt = $db->prepare($sql);

    $search_name = "%$search_name%";
    $stmt->bindParam(':search_name', $search_name);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
