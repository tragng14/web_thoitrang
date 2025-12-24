<?php
function connect(){
    $host = 'localhost';
    $dbname = 'banquanaothutrang';
    $username = 'root';
    $password = '';
    
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Xử lý lỗi tốt hơn
        return $conn;
    } catch (PDOException $e) {
        echo "Kết nối thất bại: " . $e->getMessage();
        exit();
    }
}


function inkhachhang($txt_fullname, $txt_username, $txt_password, $txt_dienthoai, $txt_email, $txt_diachi, $txt_gioitinh, $uploadfile, $txt_level) {
    $db = connect(); // Kết nối CSDL

    // Kiểm tra tên đăng nhập có tồn tại không
    $check = "SELECT COUNT(*) FROM dangkythanhvien WHERE txt_username = :txt_username";
    $stmt = $db->prepare($check);
    $stmt->bindParam(':txt_username', $txt_username);
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo "Tên đăng nhập đã tồn tại.";
        return false;
    } else {
        // Nếu tên đăng nhập chưa tồn tại, insert vào cơ sở dữ liệu
        $sql = "INSERT INTO dangkythanhvien (txt_fullname, txt_username, txt_password, txt_dienthoai, txt_email, txt_diachi, txt_gioitinh, uploadfile, txt_level)
                VALUES (:txt_fullname, :txt_username, :txt_password, :txt_dienthoai, :txt_email, :txt_diachi, :txt_gioitinh, :uploadfile, :txt_level)";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':txt_fullname', $txt_fullname);
        $stmt->bindParam(':txt_username', $txt_username);
        $stmt->bindParam(':txt_password', $txt_password);
        $stmt->bindParam(':txt_dienthoai', $txt_dienthoai);
        $stmt->bindParam(':txt_email', $txt_email);
        $stmt->bindParam(':txt_diachi', $txt_diachi);
        $stmt->bindParam(':txt_gioitinh', $txt_gioitinh);
        $stmt->bindParam(':uploadfile', $uploadfile);
        $stmt->bindParam(':txt_level', $txt_level);

        try {
            $stmt->execute();
            echo "Bạn đã đăng ký thành công.";
            return true;
        } catch (PDOException $e) {
            echo "Lỗi: " . $e->getMessage(); // Hiển thị lỗi chi tiết
            return false;
        }
    }
}
function inDangNhap($txt_username, $txt_password) {
    global $db;
    
    $sql = "INSERT INTO dangnhap (txt_username, txt_password) VALUES (:txt_username, :txt_password)";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':txt_username', $txt_username);
    $stmt->bindParam(':txt_password', $txt_password); // Dùng mật khẩu nguyên bản
    return $stmt->execute();
}


//Lấy toàn bộ dữ liệu từ bảng sanpham
function laykhachhang(){
	$db=connect();
	$sql="SELECT * FROM dangkythanhvien";
	$stm=$db->prepare($sql);
	$stm->execute();
	$khachhang=$stm->fetchAll();
	return $khachhang;
}
// xóa dữ liệu
function xoakhachhang($txt_username){
	$db=connect();
	$sql ="DELETE FROM dangkythanhvien WHERE txt_username='$txt_username'";
	$db->exec($sql);
}
//lấy dữ liệu theo mã sp
function laymakhachhang($txt_username){
	$db=connect();
	$sql="SELECT * FROM dangkythanhvien WHERE txt_username='$txt_username'";
	$stm=$db->prepare($sql);
	$stm->execute();
	$makhachhang=$stm->fetch();
	return $makhachhang;
}
// phương thức cập nhật loại sản phẩm

function capnhatkhachhang($txt_fullname, $txt_username, $txt_password, $txt_dienthoai, $txt_email, $txt_diachi, $txt_gioitinh, $uploadfile, $txt_level) {
    $db = connect(); // Kết nối cơ sở dữ liệu
    try {
        $sql = "UPDATE dangkythanhvien 
                SET txt_fullname = :txt_fullname, 
                    txt_password = :txt_password, 
                    txt_dienthoai = :txt_dienthoai, 
                    txt_email = :txt_email, 
                    txt_diachi = :txt_diachi, 
                    txt_gioitinh = :txt_gioitinh, 
                    uploadfile = :uploadfile, 
                    txt_level = :txt_level 
                WHERE txt_username = :txt_username";
        
        $stmt = $db->prepare($sql);
        
        $stmt->bindParam(':txt_fullname', $txt_fullname);
        $stmt->bindParam(':txt_password', $txt_password); // Mật khẩu mới
        $stmt->bindParam(':txt_dienthoai', $txt_dienthoai);
        $stmt->bindParam(':txt_email', $txt_email);
        $stmt->bindParam(':txt_diachi', $txt_diachi);
        $stmt->bindParam(':txt_gioitinh', $txt_gioitinh);
        $stmt->bindParam(':uploadfile', $uploadfile);
        $stmt->bindParam(':txt_level', $txt_level);
        $stmt->bindParam(':txt_username', $txt_username);

        $stmt->execute(); // Execute query
        return true; // Cập nhật thành công
    } catch (PDOException $e) {
        echo "Lỗi cập nhật: " . $e->getMessage(); // Hiển thị lỗi chi tiết
        return false; // Cập nhật thất bại
    }
}
function timkiemkhachhang($search_name) {
    // Kết nối cơ sở dữ liệu
    $db = connect();
    
    $sql = "SELECT * FROM dangkythanhvien WHERE txt_dienthoai LIKE :search_name";
    $stmt = $db->prepare($sql);

    $search_name = "%$search_name%";
    $stmt->bindParam(':search_name', $search_name);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}	
?>
