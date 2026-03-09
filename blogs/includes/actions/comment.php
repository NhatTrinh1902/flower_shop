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
    $name    = sanitize($conn, 'name');
    $message = sanitize($conn, 'message');
    $post_id = $_GET['post_id'];
}

switch ($action) {
    case 'create':
        $sql = "INSERT INTO comments (name, message, post_id) 
                VALUES ('$name','$message','$post_id')";
        mysqli_query($conn, $sql);
        break;
}

redirectBack();
