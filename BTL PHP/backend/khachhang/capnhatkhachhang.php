<?php
require_once ("./backend/DBTH.php");

$id=$_GET ["id"];
$makhachhang=laymakhachhang($id);
$khachhang = laykhachhang();

$txt_fullname = isset($_POST["txt_fullname"]) ? $_POST["txt_fullname"]:$makhachhang["txt_fullname"] ;
$txt_username = isset($_POST["txt_username"]) ? $_POST["txt_username"]:$makhachhang["txt_username"] ;
$txt_password = isset($_POST["txt_password"]) ? $_POST["txt_password"]:$makhachhang["txt_password"] ;
$txt_dienthoai = isset($_POST["txt_dienthoai"]) ? $_POST["txt_dienthoai"]:$makhachhang["txt_dienthoai"] ;
$txt_email = isset($_POST["txt_email"]) ? $_POST["txt_email"]:$makhachhang["txt_email"] ;
$txt_diachi = isset($_POST["txt_diachi"]) ? $_POST["txt_diachi"] :$makhachhang["txt_diachi"] ;
$txt_gioitinh = isset($_POST["txt_gioitinh"]) ? $_POST["txt_gioitinh"]:$makhachhang["txt_gioitinh"] ;
$uploadfile = isset($_FILES["uploadfile"]) ? $_FILES["uploadfile"]["name"] :$makhachhang["uploadfile"] ;
$txt_level = isset($_POST["txt_level"]) ? $_POST["txt_level"]:$makhachhang["txt_level"] ;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kiểm tra nếu có upload file mới hay không
    if (isset($_FILES["uploadfile"]) && $_FILES["uploadfile"]["size"] > 0) {
        $file_tmp = $_FILES["uploadfile"]["tmp_name"];
        $uploadfile = $_FILES["uploadfile"]["name"];
        move_uploaded_file($file_tmp, "./hinhanh/khachhang/" . $uploadfile);
    } else {
        // Nếu không upload file mới, giữ nguyên file cũ
        $uploadfile = $makhachhang["uploadfile"];
    }

    // Gọi hàm cập nhật thông tin khách hàng
    capnhatkhachhang(
        $txt_fullname,
        $txt_username,
        $txt_password,
        $txt_dienthoai,
        $txt_email,
        $txt_diachi,
        $txt_gioitinh,
        $uploadfile, // ảnh mới hoặc ảnh cũ
        $txt_level
    );

    echo "Bạn cập nhật thành công";
    header("location:admin.php?action=khachhang");
    exit();
}

?>
<form action="" method="post" enctype="multipart/form-data">

<table>
<tr>
    <th colspan="2">Cập nhật thông tin tài khoản</th>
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
                <input name="btn_submit" type="submit" value="Cập nhật" />
            </td>
        </tr>
    </table>
</form>


<form action="" method="post" enctype="multipart/form-data">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    background-color: #ffffff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}

th {
    background-color: #f2f2f2;
    color: #333;
    text-transform: uppercase;
    font-weight: bold;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}

a {
    color: #3498db;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

button {
    background-color: #e74c3c;
    color: white;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 5px;
}

button:hover {
    background-color: #c0392b;
}
</style>
</form>


