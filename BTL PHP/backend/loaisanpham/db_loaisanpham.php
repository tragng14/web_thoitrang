<?php
function inloaisanpham($maloaisp,$tenloaisp,$motaloaisp){
	$db=connect();
	$check="SELECT COUNT(*) FROM loaisanpham WHERE maloaisp='$maloaisp'";
	$stm=$db->prepare($check);
	$stm->execute();
	$count=$stm->fetchColumn();
	//var_dump
	if($count>0){
		echo "Đã tồn tại mã loại sản phẩm";
	} else{
		//bước 2 insert vào bảng sanpham
		$sql="INSERT INTO loaisanpham (maloaisp,tenloaisp,motaloaisp)";
		$sql.="VALUES('$maloaisp','$tenloaisp','$motaloaisp')";
		try{
			$stm=$db->prepare($sql);
			$stm->execute();
			echo "Bạn đã thêm mới thành công";
		}
		catch(PDOException $e){
			echo " bạn thêm mới không thành công".$e->getMessage();
		}
	}
}


//phương thức hiển thị dữ liệu
function layloaisanpham(){
	$db=connect();
	$sql="SELECT * FROM loaisanpham";
	$stm=$db->prepare($sql);
	$stm->execute();
	$loaisanpham=$stm->fetchAll();
	return $loaisanpham;
	}

//phương thức xóa
function xoaloaisanpham($maloaisp){
	$db=connect();
	$sql="DELETE FROM loaisanpham WHERE maloaisp='$maloaisp'";
	$db->exec($sql);
	}


// phương thức lấy tên loại sản phẩm theo maloaisp
function laytenloaisanpham($maloaisp){
	$db=connect();
	$sql="SELECT * FROM loaisanpham WHERE maloaisp='$maloaisp'";
	$stm=$db->prepare($sql);
	$stm->execute();
	$tenloaisanpham=$stm->fetch();
	return $tenloaisanpham;
	}
	
// phương thức cập nhật loại sản phẩm	
function capnhatloaisanpham($maloaisp,$tenloaisp,$motaloaisp){
	$db=connect();
	$sql="UPDATE loaisanpham SET  tenloaisp='$tenloaisp',";
	$sql.="motaloaisp='$motaloaisp' WHERE maloaisp='$maloaisp'";
	$db->exec($sql);
	}	
	
function timkiemloaisanpham($search_name) {
    $db=connect();  // Gọi hàm connect() để kết nối cơ sở dữ liệu

    // Kiểm tra nếu kết nối không thành công
    if ($db === null) {
        // Nếu kết nối không thành công, trả về mảng rỗng hoặc thông báo lỗi
        echo "Không thể kết nối tới cơ sở dữ liệu.";
        return ;
    }

    // Truy vấn tìm kiếm sản phẩm theo tên
    $sql = "SELECT * FROM loaisanpham WHERE tenloaisp LIKE :search_name";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':search_name', '%' . $search_name . '%', PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC); // Trả về kết quả tìm kiếm
}
$conn = connect(); 

// Hàm lấy sản phẩm theo tên loại
function laysanphamtheomaloai($maloaisp) {
    global $conn;
$sql = "SELECT sp.masp, sp.tensp, sp.hinhanh, 
               MIN(ctsp.giaxuat) AS giaxuat, 
               MIN(ctsp.khuyenmai) AS khuyenmai 
        FROM sanpham sp 
        JOIN chitietsanpham ctsp ON sp.masp = ctsp.masp
        WHERE sp.maloaisp = :maloaisp
        GROUP BY sp.masp, sp.tensp, sp.hinhanh";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':maloaisp', $maloaisp, PDO::PARAM_STR); // Đúng biến
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function laydanhmucsanpham() {
    global $conn;
    $sql = "SELECT DISTINCT tenloaisp FROM loaisanpham"; // Lấy danh sách tên loại sản phẩm
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // Trả về mảng các tên loại sản phẩm
}

function tenloaisp() {
    global $conn;
    $sql = "SELECT DISTINCT tenloaisp FROM loaisanpham"; // Chỉ lấy các tên loại sản phẩm duy nhất
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $loaisp = $stmt->fetchAll(PDO::FETCH_ASSOC); // Trả về danh sách tên loại sản phẩm duy nhất
    return $loaisp;
}

function laydanhsachloaisanpham() {
   $db=connect(); // Giả sử bạn đã kết nối PDO trước đó

    $sql = "SELECT maloaisp, tenloaisp FROM loaisanpham";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
