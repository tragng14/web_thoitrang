<?php


function innhacungcap($manhacc, $tennhacc, $dienthoai, $email, $diachi, $ghichu) {
    $db = connect();

    // Kiểm tra nếu mã nhà cung cấp đã tồn tại
    $check = "SELECT COUNT(*) FROM nhacungcap WHERE manhacc='$manhacc'";
    $stm = $db->prepare($check);
    $stm->execute();
    $count = $stm->fetchColumn();
    
    if ($count > 0) {
        echo "Đã tồn tại mã nhà cung cấp này";
    } else {
        // Thêm nhà cung cấp và sản phẩm vào bảng nhacungcap
        $sql = "INSERT INTO nhacungcap (manhacc, tennhacc, dienthoai, email, diachi, ghichu) 
                VALUES ('$manhacc', '$tennhacc', '$dienthoai', '$email', '$diachi','$ghichu')";
        $stm = $db->prepare($sql);
        $stm->execute();
        echo "Bạn đã lưu thành công";
    }
}

// Phương thức lấy danh sách nhà cung cấp
function laynhacungcap() {
    $db = connect();
    $sql = "SELECT * FROM nhacungcap";
    $stm = $db->prepare($sql);
    $stm->execute();
    $nhacungcap = $stm->fetchAll();
    return $nhacungcap;
}


//phương thức xóa
function xoanhacungcap($manhacc){
	$db=connect();
	$sql="DELETE FROM nhacungcap WHERE manhacc='$manhacc'";
	$db->exec($sql);
	}


// phương thức lấy tên nhà cung cấp theo manhacc
function laymanhacungcap($manhacc){
	$db=connect();
	$sql="SELECT * FROM nhacungcap WHERE manhacc='$manhacc'";
	$stm=$db->prepare($sql);
	$stm->execute();
	$manhacungcap=$stm->fetch();
	return $manhacungcap;
	}
	
// phương thức cập nhật thông tin nhà cung cấp	
function capnhatmanhacungcap($manhacc,$tennhacc,$dienthoai,$email,$diachi,$ghichu){
	$db=connect();
	$sql="UPDATE nhacungcap SET tennhacc='$tennhacc',dienthoai='$dienthoai',email='$email',diachi='$diachi',ghichu='$ghichu' WHERE manhacc='$manhacc'";
	$db->exec($sql);
	}	
function timkiemnhacungcap($search_name) {
    // Kết nối cơ sở dữ liệu
    $db = connect();
    
    $sql = "SELECT * FROM nhacungcap WHERE dienthoai LIKE :search_name";
    $stmt = $db->prepare($sql);

    $search_name = "%$search_name%";
    $stmt->bindParam(':search_name', $search_name);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}	
?>
