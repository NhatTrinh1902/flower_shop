<?php
session_start();
include 'config.php'; // Kết nối cơ sở dữ liệu

// Mảng dữ liệu tỉnh, quận, phường (hoặc lấy từ cơ sở dữ liệu)
$provinces = [
    1 => 'Hà Nội',
    2 => 'Hồ Chí Minh',
    3 => 'Đà Nẵng',
    4 => 'Hải Phòng',
];

$districts = [
    1 => [
        1 => 'Ba Đình',
        2 => 'Hoàn Kiếm',
        3 => 'Tây Hồ',
    ],
    2 => [
        1 => 'Quận 1',
        2 => 'Quận 2',
        3 => 'Quận 3',
    ],
    3 => [
        1 => 'Hải Châu',
        2 => 'Cẩm Lệ',
    ],
    4 => [
        1 => 'Hồng Bàng',
        2 => 'Lê Chân',
    ],
];

$wards = [
    1 => [
        1 => ['Phúc Xá', 'Trúc Bạch'],
        2 => ['Phan Chu Trinh', 'Lý Thái Tổ'],
        3 => ['Quảng An', 'Thụy Khuê'],
    ],
    2 => [
        1 => ['Bến Nghé', 'Đa Kao'],
        2 => ['Thảo Điền', 'An Phú'],
    ],
    3 => [
        1 => ['Hòa Cường', 'Thanh Khê'],
        2 => ['Hòa Minh', 'Cẩm Lệ'],
    ],
    4 => [
        1 => ['Vạn Mỹ', 'Dư Hàng'],
        2 => ['Lê Lợi', 'Trần Nguyên Hãn'],
    ],
];

// Tính tổng tiền từ giỏ hàng
$total = 0;
$subtotal = 0;
$shipping_fee = 20000; // Phí vận chuyển
$voucher_discount = 0; // Mã giảm giá (mặc định là 0)

// Tính toán tạm tính (Subtotal)
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product) {
        $price = is_numeric($product['price'] ?? 0) ? (float)$product['price'] : 0;
        $quantity = is_numeric($product['quantity'] ?? 0) ? (int)$product['quantity'] : 0;
        $subtotal += $price * $quantity;
    }
}

// Kiểm tra Freeship (nếu Tạm tính >= 299,000 VNĐ)
$final_shipping_fee = $shipping_fee;
if ($subtotal >= 299000) {
    $final_shipping_fee = 0; // Áp dụng freeship
}

// Tính Tổng cuối cùng
$total = $subtotal + $final_shipping_fee - $voucher_discount;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán Đơn Hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f8f8;
            font-family: 'Arial', sans-serif;
            margin: 0;
            font-size: 14px;
        }

        .checkout-page {
            max-width: 960px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .col-left-shipping, .col-right-order {
            padding-right: 15px;
        }

        .shipping-section h3 {
            font-size: 1.1em;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #ddd;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            font-size: 0.9em;
            color: #555;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            font-size: 0.9em;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
            box-sizing: border-box;
        }

        .radio-card {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 8px;
            background-color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            font-size: 0.9em;
        }

        .radio-card:hover {
            border-color: #333;
        }

        .radio-card input[type="radio"] {
            width: 14px;
            height: 14px;
            margin-left: auto;
        }

        .payment-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            background-color: #eee;
            border: 1px solid #ccc;
            border-radius: 3px;
            text-align: center;
            line-height: 20px;
            color: #333;
            font-size: 0.8em;
            font-weight: bold;
        }

        .order-section h3 {
            font-size: 1.1em;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #aaa;
        }

        .product-list {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 10px;
            margin-bottom: 15px;
        }

        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dotted #ccc;
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 4px;
            margin-right: 12px;
            object-fit: cover;
            border: 1px solid #ddd;
            flex-shrink: 0;
        }

        .product-info {
            flex-grow: 1;
            text-align: left;
            margin-right: 8px;
        }

        .product-info strong {
            display: block;
            font-size: 0.9em;
            color: #333;
        }

        .product-info small {
            color: #777;
        }

        .voucher-input {
            display: flex;
            margin-bottom: 15px;
        }

        .voucher-input input {
            flex-grow: 1;
            margin-right: 5px;
        }

        .voucher-input button {
            background-color: #333;
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9em;
            color: #555;
        }

        .total-summary {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 1.2em;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px solid #555;
        }

        .total-summary strong:last-child {
            color: #D35400;
        }

        .btn-checkout {
            width: 100%;
            padding: 12px;
            font-size: 1.1em;
            border: none;
            border-radius: 4px;
            background-color: #333;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }

        .btn-checkout:hover {
            background-color: #000;
        }

    </style>
</head>

<body>

<div class="checkout-page">
    <div class="row">
        
        <div class="col-md-7 mb-4 col-left-shipping">
            <div class="shipping-section">
                <h3>Thông tin đặt hàng</h3>
                
                <form method="POST" action="process_checkout.php" id="checkout-form">
                    
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="name">Họ và tên *</label>
                            <input type="text" name="name" required value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" id="name">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="phone">Số điện thoại *</label>
                            <input type="tel" name="phone" required id="phone">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" name="email" required value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>" id="email">
                    </div>

                    <div class="address-group">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="province">Tỉnh/Thành phố *</label>
                                <select name="province" required id="province" onchange="loadDistricts()">
                                    <option value="">Tỉnh/Thành phố</option>
                                    <?php foreach ($provinces as $province_id => $province_name): ?>
                                        <option value="<?php echo $province_id; ?>"><?php echo $province_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="district">Quận/Huyện *</label>
                                <select name="district" required id="district" onchange="loadWards()">
                                    <option value="">Quận/Huyện</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="ward">Phường/Xã *</label>
                                <select name="ward" required id="ward">
                                    <option value="">Phường/Xã</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address_detail">Địa chỉ chi tiết (Số nhà, đường, khu vực) *</label>
                        <textarea name="address_detail" rows="1" required placeholder="Số nhà, đường, khu vực..." id="address_detail"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="notes">Ghi chú (dự kiến giao giờ hành chính)</label>
                        <input type="text" name="notes" placeholder="Ghi chú về đơn hàng, thời gian giao hàng..." id="notes">
                    </div>
                    
                    <hr style="border-top: 1px solid #ddd; margin: 20px 0;">
                    
                    <div class="form-group">
                        <label>Phương thức vận chuyển *</label>
                        <div class="radio-card">
                            <span class="payment-icon">🚚</span> 
                            <label for="ship1">
                                <strong>Phí ship đồng giá 20.000 VNĐ </strong>
                            </label>
                            <input type="radio" name="shipping_method" id="ship1" value="standard" checked>
                        </div>
                        <div style="font-size: 0.85em; margin-left: 20px; color:#777;">
                            <?php if ($subtotal >= 299000): ?>
                                Bạn đã được **FREESHIP**!
                            <?php else: ?>
                                Freeship đơn từ 299K
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Hình thức thanh toán *</label>
                        
                        <div class="radio-card">
                            <span class="payment-icon">📦</span>
                            <label for="cod">
                                <strong>Thanh toán khi giao hàng (COD)</strong>
                            </label>
                            <input type="radio" name="payment_method" id="cod" value="cod" checked>
                        </div>
                        <div style="font-size: 0.85em; margin-left: 20px; color:#777; margin-bottom: 10px;">Khách hàng được kiểm tra hàng trước khi nhận hàng.</div>
                        
                        <div class="radio-card">
    <img src="images/vnpay.jpg" alt="VNPAY" class="payment-icon">
    <label for="vnpay">
        <strong>Ví điện tử VNPAY</strong>
    </label>
    <input type="radio" name="payment_method" id="vnpay" value="vnpay">
</div>

<div class="radio-card">
    <img src="images/momo.png" alt="MoMo" class="payment-icon">
    <label for="momo">
        <strong>Thanh toán MoMo</strong>
    </label>
    <input type="radio" name="payment_method" id="momo" value="momo">
</div>

                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-5 col-right-order">
            <div class="order-section">
                <h3>Đơn hàng của bạn (<?php echo count($_SESSION['cart'] ?? []); ?> sản phẩm)</h3>
                
                <div class="product-list">
                    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                        <?php foreach ($_SESSION['cart'] as $product): 
                            $item_subtotal = ($product['price'] ?? 0) * ($product['quantity'] ?? 0);
                            $image_path = $product['image'] ?? 'placeholder.png'; 
                        ?>
                            <div class="product-item">
                                <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name'] ?? 'Sản phẩm'); ?>" class="product-image">
                                  
                                <div class="product-info">
                                    <strong><?php echo htmlspecialchars($product['name'] ?? 'Sản phẩm'); ?></strong>
                                    <small>SL: <?php echo htmlspecialchars($product['quantity'] ?? 1); ?></small>
                                </div>
                                <span><?php echo number_format($item_subtotal, 0, ',', '.'); ?> VNĐ</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                         <p class="text-center" style="color:#777;">Giỏ hàng trống.</p>
                    <?php endif; ?>
                </div>

                <div class="voucher-input">
                    <input type="text" placeholder="Nhập mã giảm giá" id="voucher_code">
                    <button>ÁP DỤNG VOUCHER</button>
                </div>

                <div>
                    <div class="summary-item">
                        <span>Tạm tính:</span>
                        <span><?php echo number_format($subtotal, 0, ',', '.'); ?> VNĐ</span>
                    </div>
                    <div class="summary-item">
                        <span>Phí vận chuyển:</span>
                        <span>
                            <?php if ($final_shipping_fee == 0): ?>
                                <span style="color: green; font-weight: bold;">FREE</span>
                            <?php else: ?>
                                <?php echo number_format($final_shipping_fee, 0, ',', '.'); ?> VNĐ
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="summary-item">
                        <span>Voucher giảm giá:</span>
                        <span style="color: #D35400;">-<?php echo number_format($voucher_discount, 0, ',', '.'); ?> VNĐ</span>
                    </div>
                </div>
                
                <div class="total-summary">
                    <strong>TỔNG:</strong>
                    <strong><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</strong>
                </div>

                <button type="submit" form="checkout-form" class="btn-checkout">
                    HOÀN TẤT THANH TOÁN
                </button>
                
            </div>
        </div>
    </div>
</div>

<<script>
// Convert PHP array to JS
var districtsData = <?php echo json_encode($districts); ?>;
var wardsData = <?php echo json_encode($wards); ?>;

// Load Quận/Huyện theo Tỉnh
function loadDistricts() {
    var provinceId = document.getElementById('province').value;
    var districtSelect = document.getElementById('district');
    var wardSelect = document.getElementById('ward');

    // Reset quận & phường
    districtSelect.innerHTML = '<option value="">Chọn Quận/Huyện</option>';
    wardSelect.innerHTML = '<option value="">Chọn Phường/Xã</option>';

    if (provinceId && districtsData[provinceId]) {
        Object.entries(districtsData[provinceId]).forEach(([id, name]) => {
            var option = document.createElement('option');
            option.value = id;
            option.textContent = name;
            districtSelect.appendChild(option);
        });
    }
}

// Load Phường/Xã theo Quận
function loadWards() {
    var provinceId = document.getElementById('province').value;
    var districtId = document.getElementById('district').value;
    var wardSelect = document.getElementById('ward');

    wardSelect.innerHTML = '<option value="">Chọn Phường/Xã</option>';

    if (provinceId && districtId && wardsData[provinceId] && wardsData[provinceId][districtId]) {
        wardsData[provinceId][districtId].forEach(function(ward) {
            var option = document.createElement('option');
            option.value = ward;
            option.textContent = ward;
            wardSelect.appendChild(option);
        });
    }
}
</script>


</body>
</html>