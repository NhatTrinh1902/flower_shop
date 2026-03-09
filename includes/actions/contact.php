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
    $email   = sanitize($conn, 'email');
    $website = sanitize($conn, 'website');
    $message = sanitize($conn, 'message');
}

switch ($action) {
    case 'create':
        $sql = "INSERT INTO contacts (name, email, website, message) 
                VALUES ('$name', '$email', '$website', '$message')";
        mysqli_query($conn, $sql);
        break;

}

redirectBack();
