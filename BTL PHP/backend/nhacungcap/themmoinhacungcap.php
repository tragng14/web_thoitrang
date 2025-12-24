<?php
require_once("./backend/nhacungcap/db_nhacungcap.php");

// Lấy danh sách nhà cung cấp từ cơ sở dữ liệu
$nhacungcap = laynhacungcap();

// Các biến nhận giá trị từ form
$manhacc = isset($_POST["manhacc"]) ? $_POST["manhacc"] : "";
$tennhacc = isset($_POST["tennhacc"]) ? $_POST["tennhacc"] : "";
$dienthoai = isset($_POST["dienthoai"]) ? $_POST["dienthoai"] : "";
$email = isset($_POST["email"]) ? $_POST["email"] : "";
$diachi = isset($_POST["diachi"]) ? $_POST["diachi"] : "";
$ghichu = isset($_POST["ghichu"]) ? $_POST["ghichu"] : "";

// Kiểm tra nếu form được gửi và manhacc có giá trị
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Thêm nhà cung cấp mới vào cơ sở dữ liệu
        innhacungcap($manhacc, $tennhacc, $dienthoai, $email, $diachi, $ghichu);
        // Sau khi thêm thành công, chuyển hướng về trang nhacungcap
        header("Location: admin.php?action=nhacungcap");
        exit();  // Đảm bảo rằng script sẽ dừng tại đây và không xuất ra bất kỳ HTML nào nữa
    }

?>

<!-- Form Thêm Mới Nhà Cung Cấp -->
<form action="" method="post">
    <table>
        <tr>
            <th colspan="2">THÊM MỚI NHÀ CUNG CẤP</th>
        </tr>
<tr> 
	<td>Mã nhà cung cấp</td>
	<td>
	<input type="text" name="manhacc" placeholder="Nhập mã nhà cung cấp" value="<?php echo $manhacc; ?>"/>
    </td>
</tr>
<tr> 
	<td>Tên nhà cung cấp</td>
	<td>
	<input type="text" name="tennhacc" placeholder="Nhập tên nhà cung cấp" value="<?php echo $tennhacc; ?>"/>
    </td>
</tr>
<tr> 
	<td>Điện thoại</td>
	<td>
	<input type="number" name="dienthoai" placeholder="Nhập số điện thoại" value="<?php echo $dienthoai; ?>"/>
    </td>
</tr>
<tr> 
	<td>Email</td>
	<td>
	<input type="email" name="email" placeholder="Nhập email" value="<?php echo $email; ?>"/>
    </td>
</tr>
<tr> 
    <td>Địa chỉ</td>
    <td>
        <textarea name="diachi" cols="40" rows="3" placeholder="Nhập địa chỉ"><?php echo $diachi; ?></textarea>
    </td>
</tr>
<tr> 
    <td>Ghi chú</td>
    <td>
        <textarea name="ghichu" cols="40" rows="3" placeholder="Nhập ghi chú"><?php echo $ghichu; ?></textarea>
    </td>
</tr>
        <tr>
            <td colspan="2" style="text-align:center">
                <input name="btn_submit" type="submit" value="Thêm mới" />
            </td>
        </tr>
    </table>
</form>
