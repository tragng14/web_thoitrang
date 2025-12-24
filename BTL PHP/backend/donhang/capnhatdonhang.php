<?php
require_once("./frontend/donhang/db_donhang.php");

$id = isset($_GET["id"]) ? $_GET["id"] : null;

if ($id === null) {
    echo "Không tìm thấy mã đơn hàng!";
    exit();
}

// Lấy thông tin đơn hàng
$iddonhang = laydonhangtheoid($id);

if (!$iddonhang) {
    echo "Đơn hàng không tồn tại!";
    exit();
}


// Giá trị mặc định cho form
$id = isset($_POST["id"]) ? $_POST["id"] : $iddonhang["id"];
$trangthaidonhang = isset($_POST["trangthaidonhang"]) ? $_POST["trangthaidonhang"] : $iddonhang["trangthaidonhang"];

// Xử lý cập nhật khi form được submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 $id = isset($_POST["id"]) ? $_POST["id"] : $iddonhang["id"];
$trangthaidonhang = isset($_POST["trangthaidonhang"]) ? $_POST["trangthaidonhang"] : $iddonhang["trangthaidonhang"];


    // Hàm cập nhật đơn hàng
    capnhatdonhang($id, $trangthaidonhang);

    echo "Bạn đã cập nhật thành công!";
    header("Location: admin.php?action=donhang");
    exit();
}


?>

<form action="" method="post" enctype="multipart/form-data">
<table>
    <tr>
        <th colspan="2">Cập nhật đơn hàng</th>
    </tr>
    <tr>
        <td>Mã đơn hàng</td>
        <td>
            <input type="text" name="id" value="<?php echo htmlspecialchars($id); ?>" readonly />
        </td>
    </tr>
<tr>
    <td>Trạng thái đơn hàng</td>
    <td>
        <select name="trangthaidonhang">
            <option value="Chờ xác nhận" <?php echo ($trangthaidonhang == 'Chờ xác nhận') ? 'selected' : ''; ?>>
                Chờ xác nhận
            </option>
            <option value="Đã xác nhận đơn hàng" <?php echo ($trangthaidonhang == ' Đã xác nhận đơn hàng ') ? 'selected' : ''; ?>>
                Đã xác nhận đơn hàng
            </option>
            <option value="Hủy đơn" <?php echo ($trangthaidonhang == 'Hủy đơn') ? 'selected' : ''; ?>>
                Hủy đơn
            </option>
        </select>
    </td>
</tr>

    <tr>
        <td colspan="2">
            <input name="btn_submit" type="submit" value="Cập nhật" />
        </td>
    </tr>
</table>
</form>
