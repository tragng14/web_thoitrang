<?php
require_once("./backend/gopy/db_gopy.php");

// Lấy toàn bộ góp ý từ cơ sở dữ liệu
$gopy = laygopy(); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ids = $_POST['id'];
    $usernames = $_POST['txt_username'];
    $gopies = $_POST['gopy'];
    $phanhois = $_POST['phanhoi'];

    for ($i = 0; $i < count($ids); $i++) {
        phanhoi($ids[$i], $usernames[$i], $gopies[$i], $phanhois[$i]);
    }

    echo "Bạn đã cập nhật thành công.";
    header("location:admin.php?action=gopy");
    exit();
}

function phanhoi($id, $txt_username, $gopy, $phanhoi) {
    $db = connect();
    $sql = "UPDATE gopy SET txt_username = :txt_username, gopy = :gopy, phanhoi = :phanhoi WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute(array(
        ':id' => $id,
        ':txt_username' => $txt_username,
        ':gopy' => $gopy,
        ':phanhoi' => $phanhoi
    ));
}

?>

<form action="" method="post">
    <table>
        <tr>
            <th>Tên đăng nhập</th>
            <th>Góp ý</th>
            <th>Phản hồi</th>
        </tr>
        <?php foreach ($gopy as $gy): ?>
        <tr>
            <td>
                <input type="hidden" name="id[]" value="<?php echo htmlspecialchars($gy['id']); ?>" />
                <input type="text" name="txt_username[]" value="<?php echo htmlspecialchars($gy['txt_username']); ?>" readonly />
            </td>
            <td>
                <input type="text" name="gopy[]" value="<?php echo htmlspecialchars($gy['gopy']); ?>" />
            </td>
            <td>
                <input type="text" name="phanhoi[]" value="<?php echo htmlspecialchars($gy['phanhoi']); ?>" />
            </td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" style="text-align:center">
                <input name="btn_submit" type="submit" value="Phản hồi" />
            </td>
        </tr>
    </table>
</form>
