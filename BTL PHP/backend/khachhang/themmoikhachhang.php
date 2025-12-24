<?php 
require_once("./backend/DBTH.php");
$khachhang = laykhachhang();

$txt_fullname= isset($_POST["txt_fullname"])?$_POST["txt_fullname"]:"";
$txt_username= isset($_POST["txt_username"])?$_POST["txt_username"]:"";
$txt_password= isset($_POST["txt_password"])?$_POST["txt_password"]:"";
$txt_dienthoai= isset($_POST["txt_dienthoai"])?$_POST["txt_dienthoai"]:"";
$txt_email= isset($_POST["txt_email"])?$_POST["txt_email"]:"";
$txt_diachi= isset($_POST["txt_diachi"])?$_POST["txt_diachi"]:"";
$txt_gioitinh= isset($_POST["txt_gioitinh"])?$_POST["txt_gioitinh"]:"";
$uploadfile=isset($_FILES["uploadfile"])?$_FILES["uploadfile"]["name"]:"";
$txt_level = isset($_POST["txt_level"]) ? $_POST["txt_level"] : "nguoidung";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["uploadfile"])) {
        $file_tmp = $_FILES["uploadfile"]["tmp_name"];
		move_uploaded_file($file_tmp, "./hinhanh/khachhang/" . $uploadfile);  
    } 
	inkhachhang( $txt_fullname, $txt_username, $txt_password, $txt_dienthoai, $txt_email, $txt_diachi, $txt_gioitinh, $uploadfile,$txt_level);
	header("location:admin.php?action=khachhang");
	exit();
}
?>
<form action="" method="post" enctype="multipart/form-data">

<table>
<tr>
    <th colspan="2">Thêm mới tài khoản</th>
</tr>
<tr>
            <td>Họ và tên</td>
            <td>
               <input type="text" name="txt_fullname" placeholder="Nhập họ và tên" value="<?php echo $txt_fullname; ?>"/>
            </td>
          </tr>
          <tr>
            <td>Tên đăng nhập</td>
            <td>
            	<input name="txt_username" type="text" placeholder="Nhập tên đăng nhập" value="<?php echo $txt_username; ?>"/>
            </td>
          </tr>
          <tr>
            <td>Mật khẩu</td>
            <td>
            	<input name="txt_password" type="password" placeholder="Nhập mật khẩu"value="<?php echo $txt_password; ?>" />
            </td>
          </tr>
          <tr>
          	<td>Điện thoại</td>
            <td>
            	<input type="number" name="txt_dienthoai" value="<?php echo $txt_dienthoai; ?>">
            </td>
          </tr>
          <tr>
            <td>Email</td>
            <td>
            	<input type="email" name="txt_email" value="<?php echo $txt_email; ?>">
            </td>
           </tr>
          <tr>
    <td>Địa chỉ</td>
    <td>
        <textarea name="txt_diachi" cols="40" rows="3"><?php echo $txt_diachi; ?></textarea>
    </td>
</tr>

          <tr>
    <td>Giới tính</td>
    <td>
        <input name="txt_gioitinh" type="radio" value="Nam" <?php echo ($txt_gioitinh == 'Nam') ? 'checked' : ''; ?> />Nam
        <input name="txt_gioitinh" type="radio" value="Nữ" <?php echo ($txt_gioitinh == 'Nữ') ? 'checked' : ''; ?> />Nữ
    </td>
</tr>
<tr>
    <td>Avatar</td>
    <td>
        <input name="uploadfile" type="file" />
        
    </td>
</tr>
<tr>
    <td>Phạm vi truy cập</td>
    <td>
        <select name="txt_level">
            <option value="nguoidung" <?php echo ($txt_level == 'nguoidung') ? 'selected' : ''; ?>>Người dùng</option>
            <option value="quantri" <?php echo ($txt_level == 'quantri') ? 'selected' : ''; ?>>Quản trị</option>
        </select>
    </td>
</tr>

        <tr>
            <td colspan="2" style="text-align:center">
                <input name="btn_submit" type="submit" value="Thêm mới" />
            </td>
        </tr>
    </table>
</form>

<form action="" method="post" enctype="multipart/form-data">
