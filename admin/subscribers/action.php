<?php
include '../../config.php';

function redirectTosubscribersPage()
{
    header("Location: " . BASE_URL . "admin?page=subscribers");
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

    case 'update':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            mysqli_query($conn, "UPDATE subscribers SET email = '$email' WHERE id = $id");
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            mysqli_query($conn, "DELETE FROM subscribers WHERE id = $id");
        }
        break;
}

redirectTosubscribersPage();
