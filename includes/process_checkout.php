<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Lưu đơn hàng vào CSDL hoặc xử lý thanh toán ở đây

    // Sau khi thanh toán xong, xóa giỏ hàng
    unset($_SESSION['cart']);

    echo '<p>Cảm ơn bạn đã mua hàng! Đơn hàng của bạn sẽ được xử lý sớm nhất.</p>';
} else {
    echo '<p>Giỏ hàng trống hoặc thông tin thanh toán không hợp lệ.</p>';
}
?>
