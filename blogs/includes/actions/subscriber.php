<?php
include '../../config.php';

function redirectBack()
{
    if (!empty($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }
    exit;
}

function sanitize($conn, $key)
{
    return mysqli_real_escape_string($conn, $_POST[$key] ?? '');
}

$action = $_GET['action'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && in_array($action, ['create', 'update'])) {
    $email = sanitize($conn, 'email');
}

switch ($action) {
    case 'create':
        mysqli_query($conn, "INSERT INTO subscribers (email) VALUES ('$email')");
        break;

        // Bạn có thể thêm case update/delete nếu muốn
}

redirectBack();
