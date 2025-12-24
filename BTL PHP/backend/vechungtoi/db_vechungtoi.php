<?php

function invechungtoi($id ,$tengioithieu,$hinhanh, $mota) {
    $db = connect();

    // Kiểm tra nếu mã nhà cung cấp đã tồn tại
    $check = "SELECT COUNT(*) FROM vechungtoi WHERE id='$id'";
    $stm = $db->prepare($check);
    $stm->execute();
    $count = $stm->fetchColumn();
    
    if ($count > 0) {
        echo "Đã tồn tại mã này";
    } else {
        // Thêm nhà cung cấp và sản phẩm vào bảng nhacungcap
        $sql = "INSERT INTO vechungtoi (id,tengioithieu,hinhanh, mota)  
                VALUES ('$id','$tengioithieu','$hinhanh', '$mota')";
        $stm = $db->prepare($sql);
        $stm->execute();
        echo "Bạn đã lưu thành công";
    }
}

// Phương thức lấy danh sách nhà cung cấp
function layvechungtoi() {
    $db = connect();
    $sql = "SELECT * FROM vechungtoi";
    $stm = $db->prepare($sql);
    $stm->execute();
    $vechungtoi = $stm->fetchAll();
    return $vechungtoi;
}


//phương thức xóa
function xoavechungtoi($id){
	$db=connect();
	$sql="DELETE FROM vechungtoi WHERE id='$id'";
	$db->exec($sql);
	}


// phương thức lấy tên nhà cung cấp theo manhacc
function layidvechungtoi($id){
	$db=connect();
	$sql="SELECT * FROM vechungtoi WHERE id='$id'";
	$stm=$db->prepare($sql);
	$stm->execute();
	$idvechungtoi=$stm->fetch();
	return $idvechungtoi;
	}
	
// phương thức cập nhật thông tin nhà cung cấp	
function capnhatvechungtoi($id,$tengioithieu, $hinhanh, $mota){
	$db=connect();
	$sql="UPDATE vechungtoi SET tengioithieu='$tengioithieu',hinhanh='$hinhanh',mota='$mota' WHERE id='$id'";
	$db->exec($sql);
	}	

?>



