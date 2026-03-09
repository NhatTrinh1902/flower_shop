<?php
session_start();
include 'config.php'; // Kết nối cơ sở dữ liệu

// KHỞI TẠO GIỎ HÀNG
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? '';


// ----------------------
// 1. THÊM SẢN PHẨM
// ----------------------
if ($action == 'add' && isset($_POST['id'])) {

    $id = (int)$_POST['id'];
    $query = mysqli_query($conn, "SELECT * FROM posts WHERE id = $id");

    if (!$query || mysqli_num_rows($query) == 0) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }

    $row = mysqli_fetch_assoc($query);

    // Nếu có rồi → tăng số lượng
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'image' => $row['image'],
            'quantity' => 1
        ];
    }

    // Tổng số lượng sản phẩm
    $totalQty = array_sum(array_column($_SESSION['cart'], 'quantity'));

    echo json_encode([
        'success' => true,
        'totalQty' => $totalQty
    ]);
    exit;
}



// ----------------------
// 2. LƯU GIỎ HÀNG VÀO LOCALSTORAGE
// ----------------------
if ($action == 'save') {
    echo json_encode([
        'success' => true,
        'cart' => $_SESSION['cart']
    ]);
    exit;
}



// ----------------------
// 3. CẬP NHẬT GIỎ HÀNG TỪ LOCALSTORAGE → SESSION
// ----------------------
if ($action == 'update' && isset($_POST['cart'])) {

    $_SESSION['cart'] = json_decode($_POST['cart'], true);

    $totalQty = array_sum(array_column($_SESSION['cart'], 'quantity'));

    echo json_encode([
        'success' => true,
        'totalQty' => $totalQty
    ]);
    exit;
}



echo json_encode(['success' => false, 'message' => 'Invalid request']);
exit;
