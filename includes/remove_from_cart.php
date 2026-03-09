<?php
session_start();
include 'config.php';

$product_id = $_GET['id'] ?? null;

if ($product_id && isset($_SESSION['cart'][$product_id])) {
    $product_name = $_SESSION['cart'][$product_id]['name'];
    unset($_SESSION['cart'][$product_id]);
    $_SESSION['message'] = "Đã xóa '$product_name' khỏi giỏ hàng!";
}

header('Location: cart.php');
exit;
?>