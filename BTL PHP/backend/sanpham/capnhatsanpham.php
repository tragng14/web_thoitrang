<?php 
require_once("./backend/loaisanpham/db_loaisanpham.php");
require_once("./backend/nhacungcap/db_nhacungcap.php");
require_once("./backend/sanpham/db_sanpham.php");

$masp = isset($_GET["id"]) ? $_GET["id"] : "";
$sanpham = laymasanpham($masp);
$chitiet = layChiTietSanPham($masp);
$loaisanpham = layloaisanpham();
$nhacungcap = laynhacungcap();

if (isset($_GET['id']) && !empty($_GET['id'])) {
	
    $masp = $_GET['id']; // Sử dụng đúng tên tham số trong URL
   
} else {
    echo "Mã sản phẩm không hợp lệ!";
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btn_submit"])) {
    $manhacc = $_POST["manhacc"];
    $maloaisp = $_POST["maloaisp"];
    $phanloai = $_POST["phanloai"];
    $tensp = $_POST["tensp"];
    $hinhanh = !empty($_FILES["hinhanh"]["name"]) ? $_FILES["hinhanh"]["name"] : $sanpham["hinhanh"];

    if (!empty($_FILES["hinhanh"]["tmp_name"])) {
        move_uploaded_file($_FILES["hinhanh"]["tmp_name"], "./hinhanh/sanpham/" . $hinhanh);
    }

    $gianhap = isset($_POST["gianhap"]) ? $_POST["gianhap"] : 0;
    $giaxuat = isset($_POST["giaxuat"]) ? $_POST["giaxuat"] : 0;
    $khuyenmai = isset($_POST["khuyenmai"]) ? $_POST["khuyenmai"] : 0;
    $motasp = isset($_POST["motasp"]) ? $_POST["motasp"] : "";
    $ngaynhap = isset($_POST["ngaynhap"]) ? $_POST["ngaynhap"] : date("Y-m-d");

    // 🔴 Cập nhật bảng sanpham
    capnhatsanpham($manhacc, $maloaisp, $masp, $phanloai, $tensp, $hinhanh, $gianhap, $giaxuat, $khuyenmai, $motasp, $ngaynhap);

    // 🔴 Cập nhật bảng chitietsanpham
    if (!empty($_POST["mausac"])) {
        foreach ($_POST["mausac"] as $index => $mau) {
            if (!empty($mau) && isset($_POST["size"][$index])) {
                foreach ($_POST["size"][$index] as $i => $size) {
                    $soluong = isset($_POST["soluong"][$index][$i]) ? $_POST["soluong"][$index][$i] : 0;
                    $gianhap = isset($_POST["gianhap"][$index][$i]) ? $_POST["gianhap"][$index][$i] : 0;
                    $giaxuat = isset($_POST["giaxuat"][$index][$i]) ? $_POST["giaxuat"][$index][$i] : 0;
                    $khuyenmai = isset($_POST["khuyenmai"][$index][$i]) ? $_POST["khuyenmai"][$index][$i] : 0;
                    $ngaynhap = isset($_POST["ngaynhap"][$index][$i]) ? $_POST["ngaynhap"][$index][$i] : date("Y-m-d");

                    // 🔹 Cập nhật từng dòng trong chitietsanpham
                    capnhatChitietSanpham($masp, $mau, $size, $soluong, $gianhap, $giaxuat, $khuyenmai,  $ngaynhap);
                }
            }
        }
    }

    header("location:admin.php?action=sanpham");
    exit();
}


?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật sản phẩm</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <th colspan="2">Cập nhật sản phẩm</th>
            </tr>
            
            <tr>
                <td>Mã nhà cung cấp</td>
                <td>
                    <select name="manhacc">
    <?php foreach ($nhacungcap as $v) { ?>
        <option value="<?= $v["manhacc"] ?>" <?= ($v["manhacc"] == $sanpham["manhacc"]) ? 'selected' : '' ?>>
            <?= $v["manhacc"] ?>
        </option>
    <?php } ?>
</select>

                </td>
            </tr>
            <tr>
                <td>Mã loại sản phẩm</td>
                <td>
                    <select name="maloaisp">
    <?php foreach ($loaisanpham as $v) { ?>
        <option value="<?= $v["maloaisp"] ?>" <?= ($v["maloaisp"] == $sanpham["maloaisp"]) ? 'selected' : '' ?>>
            <?= $v["maloaisp"] ?>
        </option>
    <?php } ?>
</select>

                </td>
            </tr>
<tr>
    <td>Phân loại</td>
    <td>
        <select name="phanloai">
            <option value="Nam" <?= ($sanpham['phanloai'] == 'Nam') ? 'selected' : '' ?>>Nam</option>
            <option value="Nữ" <?= ($sanpham['phanloai'] == 'Nữ') ? 'selected' : '' ?>>Nữ</option>
        </select>
    </td>
</tr>
            <tr>
                <td>Mã sản phẩm</td>
                <td><input type="text" name="masp" value="<?= htmlspecialchars($sanpham['masp']) ?>" readonly required /></td>
            </tr>
            <tr>
                <td>Tên sản phẩm</td>
                <td><input type="text" name="tensp" value="<?= htmlspecialchars($sanpham['tensp']) ?>" required /></td>
            </tr>
            <tr>
                <td>Hình ảnh</td>
                <td><input type="file" name="hinhanh" /></td>
            </tr>
<tr>
                <td>Mô tả</td>
                <td>
                    <textarea cols="30" rows="8" name="motasp"value="<?= htmlspecialchars($sanpham['motasp']) ?>" /> </textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2"><strong>Chi tiết sản phẩm</strong></td>
            </tr>
                <td colspan="2">
        <table border="1" cellspacing="0" cellpadding="8" style="width: 100%; text-align: center;">
<tr>
                <th>Màu sắc</th>
                <th>Kích cỡ sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá nhập</th>
                <th>Giá xuất</th>
                <th>Khuyến mãi</th>
                <th>Ngày nhập</th>
            </tr>
            <?php foreach ($chitiet as $i => $ct) { ?>
                <tr>
                    <td><input type="text" name="mausac[]" value="<?= htmlspecialchars($ct['mausac']) ?>" required></td>
                    <td>
                        <select name="size[<?= $i ?>][]">
                            <option value="S" <?= ($ct['size'] == 'S') ? 'selected' : '' ?>>S</option>
                            <option value="M" <?= ($ct['size'] == 'M') ? 'selected' : '' ?>>M</option>
                            <option value="L" <?= ($ct['size'] == 'L') ? 'selected' : '' ?>>L</option>
                            <option value="XL" <?= ($ct['size'] == 'XL') ? 'selected' : '' ?>>XL</option>
                            <option value="XXL" <?= ($ct['size'] == 'XXL') ? 'selected' : '' ?>>XXL</option>
                        </select>
                    </td>
                    <td><input type="number" name="soluong[<?= $i ?>][]" value="<?= htmlspecialchars($ct['soluong']) ?>" required></td>
                    
                     <td><input type="number" name="gianhap[<?php echo $i; ?>][]" value="<?= htmlspecialchars($ct['gianhap']) ?>" ></td>
                <td><input type="number" name="giaxuat[<?php echo $i; ?>][]" value="<?= htmlspecialchars($ct['giaxuat']) ?>" ></td>
                <td><input type="number" name="khuyenmai[<?php echo $i; ?>][]" value="<?= htmlspecialchars($ct['khuyenmai']) ?>" ></td>
                <td><input type="date" name="ngaynhap[<?php echo $i; ?>][]" value="<?= htmlspecialchars($ct['ngaynhap']) ?>" ></td>
                </tr>
            <?php } ?>
</table>
            <tr>
                <td colspan="2"><input name="btn_submit" type="submit" value="Cập nhật" /></td>
            </tr>
        </table>
    </form>
</body>
</html>


