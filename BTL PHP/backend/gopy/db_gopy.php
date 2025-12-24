<?php
function ingopy($txt_fullname, $txt_username, $txt_dienthoai, $txt_email, $txt_diachi, $gopy, $phanhoi) {
    $db = connect();
    $sql = "INSERT INTO gopy (txt_fullname, txt_username, txt_dienthoai, txt_email, txt_diachi, gopy, phanhoi) 
            VALUES (:txt_fullname, :txt_username, :txt_dienthoai, :txt_email, :txt_diachi, :gopy, :phanhoi)";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':txt_fullname', $txt_fullname);
    $stmt->bindParam(':txt_username', $txt_username);
    $stmt->bindParam(':txt_dienthoai', $txt_dienthoai);
    $stmt->bindParam(':txt_email', $txt_email);
    $stmt->bindParam(':txt_diachi', $txt_diachi);
    $stmt->bindParam(':gopy', $gopy);
    $stmt->bindParam(':phanhoi', $phanhoi);
    $stmt->execute();
	
}


function laygopy(){
	$db=connect();
	$sql="SELECT * FROM gopy";
	$stm=$db->prepare($sql);
	$stm->execute();
	$gopy=$stm->fetchAll();
	return $gopy;
}





//phương thức xóa
function xoagopy($id){
    $db = connect();
    $sql = "DELETE FROM gopy WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}


// phương thức lấy tên nhà cung cấp theo manhacc
function laygopytheoten($txt_username) {
    $db = connect();
    $sql = "SELECT * FROM gopy WHERE txt_username = :txt_username";
    $stm = $db->prepare($sql);
    $stm->bindParam(':txt_username', $txt_username, PDO::PARAM_STR);
    $stm->execute();
    $gopy = $stm->fetchAll(PDO::FETCH_ASSOC);

    // Kiểm tra xem có dữ liệu không
    if ($gopy) {
        return $gopy;
    } else {
        return null; // Trả về null nếu không có dữ liệu
    }
}
function laygopytheouserstmt($username) {
    global $pdo; // PDO từ kết nối cơ sở dữ liệu
    $stmt = $pdo->prepare("SELECT * FROM gopy WHERE txt_username = :username ORDER BY ngaygui DESC");
    $stmt->execute();
    return $stmt; // Trả về PDOStatement
}

// phương thức cập nhật thông tin nhà cung cấp	
function capnhatgopy($txt_fullname, $txt_username, $txt_dienthoai, $txt_email, $txt_diachi, $gopy, $phanhoi){
	$db=connect();
	$sql="UPDATE gopy SET txt_fullname='$txt_fullname',txt_username='$txt_username',txt_dienthoai='$txt_dienthoai',txt_email='$txt_email',txt_diachi='$txt_diachi',gopy='$gopy',phanhoi='$phanhoi', WHERE id='$id'";
	$db->exec($sql);
	}	
	
function timkiemgopy($search_name) {
    // Kết nối cơ sở dữ liệu
    $db = connect();
    
    $sql = "SELECT * FROM gopy WHERE gopy LIKE :search_name";
    $stmt = $db->prepare($sql);

    $search_name = "%$search_name%";
    $stmt->bindParam(':search_name', $search_name);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


?>
