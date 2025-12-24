<?php
session_start(); // Khởi động session
session_unset(); // Xóa tất cả các biến session
session_destroy(); // Hủy session

// Chuyển hướng về trang đăng nhập
header("location:admin.php?action=dangnhap");  // Thay "login.php" bằng đường dẫn của trang đăng nhập của bạn
exit();
?>
