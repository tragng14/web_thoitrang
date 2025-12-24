<?php 
require_once("./backend/loaisanpham/db_loaisanpham.php");
require_once("./backend/nhacungcap/db_nhacungcap.php");
require_once("./backend/sanpham/db_sanpham.php");

$loaisanpham = layloaisanpham();
$nhacungcap = laynhacungcap();

$soLuongBang = isset($_POST["soLuongBang"]) ? (int)$_POST["soLuongBang"] : 1;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["btn_themmau"])) {
        $soLuongBang = isset($_POST["soLuongBang"]) ? (int)$_POST["soLuongBang"] + 1 : 1;
    } elseif (isset($_POST["btn_submit"])) {
        // Lấy dữ liệu sản phẩm
        $manhacc = $_POST["manhacc"];
        $maloaisp = $_POST["maloaisp"];
        $masp = $_POST["masp"];
        $phanloai = $_POST["phanloai"];
        $tensp = $_POST["tensp"];
        $motasp = isset($_POST["motasp"]) ? $_POST["motasp"] : "";
        $hinhanh = isset($_FILES["hinhanh"]["name"]) ? $_FILES["hinhanh"]["name"] : "";

        // Xử lý upload hình ảnh
        if (!empty($_FILES["hinhanh"]["tmp_name"])) {
            move_uploaded_file($_FILES["hinhanh"]["tmp_name"], "./hinhanh/sanpham/" . $hinhanh);
        }

        // Thêm sản phẩm vào bảng sanpham trước
        $kq_sanpham = insanpham($manhacc, $maloaisp, $masp, $phanloai, $tensp, $hinhanh, 0, 0, 0, $motasp, date("Y-m-d"));

        if ($kq_sanpham) {
            // Chỉ thêm vào chitietsanpham nếu thêm sản phẩm thành công
            if (!empty($_POST["mausac"])) {
                foreach ($_POST["mausac"] as $index => $mau) {
                    if (!empty($mau) && isset($_POST["size"][$index])) {
                        foreach ($_POST["size"][$index] as $i => $size) {
                            // Lấy dữ liệu nhập vào
                            $soluong = isset($_POST["soluong"][$index][$i]) ? (int)$_POST["soluong"][$index][$i] : 0;
                            $gianhap = isset($_POST["gianhap"][$index][$i]) ? (int)$_POST["gianhap"][$index][$i] : 0;
                            $giaxuat = isset($_POST["giaxuat"][$index][$i]) ? (int)$_POST["giaxuat"][$index][$i] : 0;
                            $khuyenmai = isset($_POST["khuyenmai"][$index][$i]) ? (int)$_POST["khuyenmai"][$index][$i] : 0;
                            $ngaynhap = isset($_POST["ngaynhap"][$index][$i]) ? $_POST["ngaynhap"][$index][$i] : "";

                            // Chỉ lưu nếu dữ liệu hợp lệ
                            if (!empty($size) && $soluong > 0 && $gianhap > 0 && $giaxuat > 0) {
                                $kq_chitiet = themChitietSanpham($masp, $mau, $size, $soluong, $gianhap, $giaxuat, $khuyenmai, $ngaynhap);
                                
                                if ($kq_chitiet !== "Thêm sản phẩm mới thành công!" && $kq_chitiet !== "Cập nhật sản phẩm thành công!") {
                                   
                                }
                            }
                        }
                    }
                }
            }
            
            // Chuyển hướng sau khi thêm thành công
            header("location:admin.php?action=sanpham");
            exit();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="soLuongBang" value="<?php echo $soLuongBang; ?>" />
        <table>
            <tr><th colspan="2">Thêm mới sản phẩm</th></tr>
            <tr>
                <td>Mã nhà cung cấp</td>
                <td>
                    <select name="manhacc">
                        <?php foreach ($nhacungcap as $v) { ?>
                        <option value="<?php echo $v["manhacc"]; ?>" <?php echo (isset($_POST["manhacc"]) && $_POST["manhacc"] == $v["manhacc"]) ? "selected" : ""; ?>><?php echo $v["manhacc"]; ?></option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Mã loại sản phẩm</td>
                <td>
                    <select name="maloaisp">
                        <?php foreach ($loaisanpham as $v) { ?>
                        <option value="<?php echo $v["maloaisp"]; ?>" <?php echo (isset($_POST["maloaisp"]) && $_POST["maloaisp"] == $v["maloaisp"]) ? "selected" : ""; ?>><?php echo $v["maloaisp"]; ?></option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Phân loại</td>
                <td>
                    <select name="phanloai">
                        <option value="Nam" <?php echo (isset($_POST["phanloai"]) && $_POST["phanloai"] == "Nam") ? "selected" : ""; ?>>Nam</option>
                        <option value="Nữ" <?php echo (isset($_POST["phanloai"]) && $_POST["phanloai"] == "Nữ") ? "selected" : ""; ?>>Nữ</option>
                    </select>
                </td>
            </tr>
            <tr>
    <td>Mã sản phẩm</td>
    <td><input type="text" name="masp" value="<?php echo isset($_POST["masp"]) ? $_POST["masp"] : ""; ?>" required /></td>
</tr>
<tr>
    <td>Tên sản phẩm</td>
    <td><input type="text" name="tensp" value="<?php echo isset($_POST["tensp"]) ? $_POST["tensp"] : ""; ?>" required /></td>
</tr>
<tr>
    <td>Hình ảnh</td>
    <td><input type="file" name="hinhanh" /></td>
</tr>
<tr>
    <td>Mô tả</td>
    <td>
        <textarea cols="30" rows="8" name="motasp"><?php echo isset($_POST["motasp"]) ? $_POST["motasp"] : ""; ?></textarea>
    </td>
</tr>
<?php for ($i = 0; $i < $soLuongBang; $i++) { ?>
<tr>
    <td colspan="2">
        <table border="1" cellspacing="0" cellpadding="8" style="width: 100%; text-align: center;">
            <tr>
                <th>Màu sắc</th>
                <th>Size</th>
                <th>Số lượng</th>
                <th>Giá nhập</th>
                <th>Giá xuất</th>
                <th>Khuyến mãi</th>
                <th>Ngày nhập</th>
            </tr>
            <tr>
                <td rowspan="5">
                    <input type="text" name="mausac[]" value="<?php echo isset($_POST["mausac"][$i]) ? $_POST["mausac"][$i] : ""; ?>" required style="width: 90%;" />
                </td>
                <?php for ($j = 0; $j < 5; $j++) { ?>
                <td>
                    <select name="size[<?php echo $i; ?>][]">
                        <option value="">Chọn size</option>
                        <option value="S" <?php echo (isset($_POST["size"][$i][$j]) && $_POST["size"][$i][$j] == "S") ? "selected" : ""; ?>>S</option>
                        <option value="M" <?php echo (isset($_POST["size"][$i][$j]) && $_POST["size"][$i][$j] == "M") ? "selected" : ""; ?>>M</option>
                        <option value="L" <?php echo (isset($_POST["size"][$i][$j]) && $_POST["size"][$i][$j] == "L") ? "selected" : ""; ?>>L</option>
                        <option value="XL" <?php echo (isset($_POST["size"][$i][$j]) && $_POST["size"][$i][$j] == "XL") ? "selected" : ""; ?>>XL</option>
                        <option value="XXL" <?php echo (isset($_POST["size"][$i][$j]) && $_POST["size"][$i][$j] == "XXL") ? "selected" : ""; ?>>XXL</option>
                        <option value="Freesize" <?php echo (isset($_POST["size"][$i][$j]) && $_POST["size"][$i][$j] == "Freesize") ? "selected" : ""; ?>>Freesize</option>
                    </select>
                </td>
                <td><input type="number" name="soluong[<?php echo $i; ?>][]" value="<?php echo isset($_POST["soluong"][$i][$j]) ? $_POST["soluong"][$i][$j] : ""; ?>" /></td>
                <td><input type="number" name="gianhap[<?php echo $i; ?>][]" value="<?php echo isset($_POST["gianhap"][$i][$j]) ? $_POST["gianhap"][$i][$j] : ""; ?>" /></td>
                <td><input type="number" name="giaxuat[<?php echo $i; ?>][]" value="<?php echo isset($_POST["giaxuat"][$i][$j]) ? $_POST["giaxuat"][$i][$j] : ""; ?>" /></td>
                <td><input type="number" name="khuyenmai[<?php echo $i; ?>][]" value="<?php echo isset($_POST["khuyenmai"][$i][$j]) ? $_POST["khuyenmai"][$i][$j] : ""; ?>" /></td>
                <td><input type="date" name="ngaynhap[<?php echo $i; ?>][]" value="<?php echo isset($_POST["ngaynhap"][$i][$j]) ? $_POST["ngaynhap"][$i][$j] : ""; ?>" /></td>
            </tr>
            <?php } ?>
        </table> 
    </td>
</tr>
<?php } ?>

            <tr><td colspan="2"><button type="submit" name="btn_themmau">Thêm màu mới</button></td></tr>
            <tr><td colspan="2"><input type="submit" name="btn_submit" value="Thêm mới" /></td></tr>
        </table>
    </form>
</body>
</html>
