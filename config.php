<?php
// Bắt đầu Session một cách an toàn
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Định nghĩa hằng số BASE_URL để dễ dàng quản lý đường dẫn trong ứng dụng
define('BASE_URL', '/blogs/');

// Cấu hình kết nối Database
$host = "localhost";         // Địa chỉ máy chủ MySQL (localhost trong trường hợp này)
$user = "root";              // Tên người dùng MySQL (để mặc định là root)
$password = "";              // Mật khẩu của MySQL (mặc định là trống trên localhost)
$database = "blog";          // Tên cơ sở dữ liệu của bạn (ở đây là 'blog')

// Thiết lập kết nối MySQLi
$conn = mysqli_connect($host, $user, $password, $database);

// Kiểm tra lỗi kết nối
if (!$conn) {
    // Nếu kết nối thất bại, dừng chương trình và thông báo lỗi
    die("Kết nối thất bại MySQL: " . mysqli_connect_error());
}

// Thiết lập bộ ký tự cho kết nối (utf8 để hỗ trợ tiếng Việt và các ký tự đặc biệt)
if (!mysqli_set_charset($conn, 'utf8')) {
    die("Không thể thiết lập bộ ký tự UTF-8. Vui lòng kiểm tra lại cấu hình.");
}

// Kết thúc file config.php
?>
