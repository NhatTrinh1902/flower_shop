<?php
// Bắt đầu session
session_start();
include 'config.php'; // Đảm bảo bạn đã cấu hình kết nối cơ sở dữ liệu trong config.php

// Kiểm tra giỏ hàng có sản phẩm không
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Kiểm tra nếu form được gửi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. TÍNH TOÁN LẠI TỔNG TIỀN
    $subtotal = 0;
    $cart = $_SESSION['cart'] ?? [];
    foreach ($cart as $product) {
        $price = is_numeric($product['price'] ?? 0) ? (float)$product['price'] : 0;
        $quantity = is_numeric($product['quantity'] ?? 0) ? (int)$product['quantity'] : 0;
        $subtotal += $price * $quantity;
    }

    $shipping_fee = 20000;
    $final_shipping_fee = ($subtotal >= 299000) ? 0 : $shipping_fee;
    $voucher_discount = 0;
    $total = $subtotal + $final_shipping_fee - $voucher_discount;

    // 2. LẤY DỮ LIỆU TỪ FORM VÀ LỌC
    $user_id = $_SESSION['user_id'] ?? NULL; 
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $province = mysqli_real_escape_string($conn, $_POST['province'] ?? '');
    $district = mysqli_real_escape_string($conn, $_POST['district'] ?? '');
    $ward = mysqli_real_escape_string($conn, $_POST['ward'] ?? '');
    $address_detail = mysqli_real_escape_string($conn, $_POST['address_detail'] ?? '');
    $notes = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');
    $shipping_method = mysqli_real_escape_string($conn, $_POST['shipping_method'] ?? 'standard');
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method'] ?? 'cod');

    // 3. THỰC HIỆN GIAO DỊCH VÀ LƯU ĐƠN HÀNG
    mysqli_begin_transaction($conn);

    try {
        // 3a. LƯU THÔNG TIN CHUNG VÀO BẢNG orders
        $order_status = ($payment_method == 'cod') ? 'đang xử lí' : 'chờ thanh toán';
        $user_id_type = ($user_id === NULL) ? 's' : 'i';
        $bind_types = $user_id_type . "ddddssssssssssss"; 
        
        // Truy vấn SQL
        $query_order = "INSERT INTO orders 
                        (user_id, total, subtotal, shipping_fee, voucher_discount, name, phone, email, 
                        address_detail, ward, district, province, shipping_method, payment_method, notes, status, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = mysqli_prepare($conn, $query_order);
        //mysqli_stmt_bind_param($stmt, $bind_types, 
        $user_id_type = ($user_id === NULL) ? 's' : 'i';
        // Dòng 59: 1 (user_id) + 4 (dddd) + 11 (sssssssssss) = 16 ký tự.
        // Các cột string là: name, phone, email, address_detail, ward, district, province, shipping_method, payment_method, notes, status (tổng cộng 11)
        $bind_types = $user_id_type . "ddddsssssssssss"; // 16 ký tự

        // Dòng 60
        // Kiểm tra lại danh sách biến, phải đảm bảo đủ 16 biến theo đúng thứ tự
            mysqli_stmt_bind_param($stmt, $bind_types, 
    $user_id, $total, $subtotal, $final_shipping_fee, $voucher_discount, 
    $name, $phone, $email, $address_detail, $ward, $district, $province, 
    $shipping_method, $payment_method, $notes, $order_status
);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Lỗi khi lưu đơn hàng (thực thi): " . mysqli_error($conn));
        }

        $order_id = mysqli_insert_id($conn); 
        mysqli_stmt_close($stmt);

        // 3b. LƯU THÔNG TIN CHI TIẾT VÀO BẢNG order_items
        $query_item = "INSERT INTO order_items (order_id, product_id, price, qty) VALUES (?, ?, ?, ?)";
        $stmt_item = mysqli_prepare($conn, $query_item);

        foreach ($cart as $product_id => $product) {
            $product_id_db = intval($product_id); 
            $price_db = is_numeric($product['price']) ? (float)$product['price'] : 0;
            $quantity_db = is_numeric($product['quantity']) ? (int)$product['quantity'] : 0; 
            
            // Binding
            mysqli_stmt_bind_param($stmt_item, "iidi", $order_id, $product_id_db, $price_db, $quantity_db);
            if (!mysqli_stmt_execute($stmt_item)) {
                throw new Exception("Lỗi khi lưu chi tiết đơn hàng cho sản phẩm ID " . $product_id_db . ": " . mysqli_error($conn));
            }
        }

        mysqli_stmt_close($stmt_item);

        // 3c. HOÀN TẤT GIAO DỊCH VÀ XÓA GIỎ HÀNG
        mysqli_commit($conn);
        unset($_SESSION['cart']);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        error_log("Checkout Error: " . $e->getMessage());
        die("Lỗi xử lý thanh toán: " . $e->getMessage() . ". Vui lòng thử lại.");
    }

    // 4. HIỂN THỊ TRANG XÁC NHẬN
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Đặt hàng thành công</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f8f9fa;
            }
            .container {
                margin-top: 50px;
            }
            .order-summary {
                background-color: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            .order-summary h3 {
                color: #28a745;
            }
            .order-details table {
                width: 100%;
                margin-top: 20px;
            }
            .order-details th {
                background-color: #f7f7f7;
            }
        </style>
    </head>
    <body>

    <div class="container">
        <div class="order-summary">
            <h3>Cảm ơn bạn đã đặt hàng!</h3>
            <p>Mã đơn hàng của bạn là: <strong>#<?php echo $order_id; ?></strong></p>
            <h4>Thông tin giao hàng:</h4>
            <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($phone); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($address_detail . ', ' . $ward . ', ' . $district . ', ' . $province); ?></p>
            <p><strong>Phương thức vận chuyển:</strong> <?php echo htmlspecialchars($shipping_method); ?></p>
            <p><strong>Hình thức thanh toán:</strong> <?php echo htmlspecialchars($payment_method); ?></p>
            <p><strong>Ghi chú:</strong> <?php echo htmlspecialchars($notes); ?></p>

            <div class="order-details">
                <h4>Chi tiết đơn hàng:</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo $product['quantity']; ?></td>
                            <td><?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</td>
                            <td><?php echo number_format($product['quantity'] * $product['price'], 0, ',', '.'); ?> VNĐ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="total">
                <h4>Tổng thanh toán: <?php echo number_format($total, 0, ',', '.'); ?> VNĐ</h4>
            </div>

            <a href="index.php" class="btn btn-primary mt-4">Quay về trang chủ</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>

    <?php
    exit;
}
?>
