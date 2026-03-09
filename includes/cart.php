<?php
session_start();
include 'config.php'; // kết nối database

// Thêm sản phẩm vào giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Lấy thông tin sản phẩm từ DB
    $result = mysqli_query($conn, "SELECT * FROM posts WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        $product = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'image' => $row['image'],
            'quantity' => 1
        ];

        // Nếu sản phẩm đã có trong giỏ hàng, tăng số lượng
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = $product;
        }
    }

    header("Location: cart.php");
    exit;
}

// Xóa sản phẩm khỏi giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit;
}

// Cập nhật số lượng
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Giỏ Hàng</h1>

<?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
    <form method="post">
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Hình</th>
                    <th>Tên sản phẩm</th>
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
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><img src="<?= $item['image'] ?>" alt="" width="80"></td>
                        <td><?= $item['name'] ?></td>
                        <td><?= number_format($item['price'],0,',','.') ?> VNĐ</td>
                        <td>
                            <input type="number" name="quantities[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1">
                        </td>
                        <td><?= number_format($subtotal,0,',','.') ?> VNĐ</td>
                        <td>
                            <a href="cart.php?action=remove&id=<?= $item['id'] ?>">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><strong>Tổng tiền: <?= number_format($total,0,',','.') ?> VNĐ</strong></p>
        <button type="submit" name="update_cart">Cập nhật giỏ hàng</button>
        <a href="checkout.php"><button type="button">Thanh toán</button></a>
    </form>
<?php else: ?>
    <p>Giỏ hàng trống!</p>
<?php endif; ?>

</body>
</html>
