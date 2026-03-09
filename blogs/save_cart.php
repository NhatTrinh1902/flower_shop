<?php
session_start();

if ($_POST['action'] == 'save') {
    echo json_encode([
        'success' => true,
        'cart' => isset($_SESSION['cart']) ? $_SESSION['cart'] : []
    ]);
}
?>
