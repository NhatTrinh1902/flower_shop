<?php
// Bắt buộc phải có vì nó chứa session_start()
require 'config.php'; 

// 1. Xóa tất cả các biến session
$_SESSION = [];

// 2. Hủy đăng ký tất cả các biến session đã đăng ký
session_unset(); 

// 3. Hủy bỏ session hiện tại
session_destroy(); 

// 4. Chuyển hướng người dùng về trang chủ
header("Location: index.php");
exit;