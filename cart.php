<?php
session_start();
include 'config.php'; // kết nối database

// Thêm sản phẩm vào giỏ hàng
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($_GET['action'] == 'add') {
        $result = mysqli_query($conn, "SELECT * FROM posts WHERE id = $id");
        if ($row = mysqli_fetch_assoc($result)) {
            $product = [
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'image' => $row['image'],
                'quantity' => 1
            ];

            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                $_SESSION['cart'][$id] = $product;
            }
        }
    }

    // Xóa sản phẩm khỏi giỏ hàng
    if ($_GET['action'] == 'remove' && isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }

    // Giảm số lượng
    if ($_GET['action'] == 'decrease' && isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']--;
        if ($_SESSION['cart'][$id]['quantity'] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }

    // Tăng số lượng
    if ($_GET['action'] == 'increase' && isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    }

    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Giỏ Hàng</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fdf6f0;
            padding: 20px;
            color: #333;
            margin: 0;
        }
        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            padding: 20px; 
        }
        h1 { 
            text-align: center; 
            margin-bottom: 30px; 
            color: #ff6f91; 
            font-weight: 700; 
            font-size: 2.5em; 
        }
        table {
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0;
            background: #fff8f0; 
            border-radius: 12px; 
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1); 
            margin-bottom: 20px;
        }
        th, td { 
            padding: 15px; 
            text-align: center; 
            vertical-align: middle; 
        }
        th {
            background: #ffc3a0; 
            color: #333; 
            font-weight: 600;
            text-transform: uppercase; 
            letter-spacing: .5px;
            border-bottom: 2px solid #ff9a8b;
        }
        td { 
            border-bottom: 1px solid #ffe4d9; 
        }
        tr:last-child td { 
            border-bottom: none; 
        }
        img { 
            max-width: 80px; 
            border-radius: 8px; 
            object-fit: cover;
        }
        .button {
            background: #ff7f7f; 
            color: #fff; 
            padding: 8px 16px;
            border-radius: 6px; 
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        .button:hover {
            background: #ff6f91;
        }
        .button-checkout { 
            background: #ff6f91; 
        }
        .button-checkout:hover {
            background: #ff5570;
        }
        td.quantity a {
    line-height: 1;
    font-size: 22px;
     
    color: #ff1493; /* Màu hồng đậm */
   
    text-decoration: none;
}

td.quantity a:hover {
    background: #ffb6c1; /* Hồng nhạt làm nổi nút */
}

  
        .total { 
            text-align: right; 
            font-size: 1.8em; 
            margin-top: 20px; 
            color: #ff6f91; 
            font-weight: 700;
        }
        .actions { 
            display: flex; 
            justify-content: flex-end; 
            gap: 15px; 
            margin-top: 20px; 
        }
        .empty-cart {
            text-align: center; 
            font-size: 1.2em; 
            margin: 50px 0;
            color: #ff6f91; 
            padding: 20px; 
            border: 2px dashed #ff9a8b;
            border-radius: 12px; 
            background: #fff8f0;
        }

        /* Responsive đơn giản cho điện thoại */
        @media (max-width: 600px) {
            td.quantity {
                gap: 6px;
            }
            td.quantity a {
                width: 28px;
                height: 28px;
                font-size: 20px;
            }
            td.quantity span {
                min-width: 22px;
                font-size: 16px;
            }
            .actions {
                flex-direction: column;
                align-items: stretch;
            }
            .actions .button {
                width: 100%;
                text-align: center;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                display: none;
            }
            tbody tr {
                margin-bottom: 20px;
                border: 1px solid #ffc3a0;
                border-radius: 12px;
                padding: 15px;
                background: #fff8f0;
            }
            tbody td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            tbody td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                padding-left: 15px;
                font-weight: 600;
                text-align: left;
                color: #ff6f91;
            }
        }
    </style>
</head>

<body>
<div class="container">
    <h1>Giỏ Hàng</h1>

    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <table>
            <thead>
                <tr>
                    <th>Hình</th>
                    <th style="text-align:left;">Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $item):
                    $price = (float)$item['price'];
                    $subtotal = $price * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td data-label="Hình"><img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                    <td data-label="Tên sản phẩm" style="text-align:left;"><?= htmlspecialchars($item['name']) ?></td>
                    <td data-label="Giá"><?= number_format($price) ?> VNĐ</td>
                    <td data-label="Số lượng" class="quantity">
                        <a href="cart.php?action=decrease&id=<?= $item['id'] ?>">-</a>
                        <span><?= $item['quantity'] ?></span>
                        <a href="cart.php?action=increase&id=<?= $item['id'] ?>">+</a>
                    </td>
                    <td data-label="Tổng"><?= number_format($subtotal) ?> VNĐ</td>
                    <td data-label="Xóa"><a class="button" href="cart.php?action=remove&id=<?= $item['id'] ?>">Xóa</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="total"><strong>Tổng tiền: <?= number_format($total) ?> VNĐ</strong></p>

        <div class="actions">
            <a href="index.php" class="button">Quay về trang chính</a>
            <a href="checkout.php" class="button button-checkout">Thanh toán</a>
        </div>

    <?php else: ?>
        <p class="empty-cart">Giỏ hàng trống!</p>
        <div class="actions">
            <a href="index.php" class="button">Quay về trang chính</a>
        </div>
    <?php endif; ?>
</div>

<!-- ⭐ SCRIPT CẬP NHẬT GIỎ HÀNG LÊN MENU TRANG HOME -->
<script>
function saveCartToLocal() {
    fetch('save_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=save'
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            localStorage.setItem('cart', JSON.stringify(data.cart));
        }
    });
}

// Tự động lưu giỏ hàng mỗi lần trang giỏ hàng load
saveCartToLocal();
</script>

</body>
</html>
