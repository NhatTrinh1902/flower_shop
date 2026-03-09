<?php
include '../../config.php';
session_start();
function redirectToUsersPage()
{
    header("Location: " . BASE_URL . "admin?page=users");
    exit;
}

function sanitize($conn, $key)
{
    return mysqli_real_escape_string($conn, $_POST[$key] ?? '');
}

$action = $_GET['action'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && in_array($action, ['create', 'update'])) {
    $name     = sanitize($conn, 'name');
    $email    = sanitize($conn, 'email');
    $password = sanitize($conn, 'password');
}

switch ($action) {
    case 'create':
        mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
        break;

    case 'update':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            mysqli_query($conn, "UPDATE users SET name = '$name', email = '$email', password = '$password' WHERE id = $id");
            $_SESSION['user'] = [
                'id'    => $id,
                'name'  => $name,
            ];
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            mysqli_query($conn, "DELETE FROM users WHERE id = $id");
        }
        break;
}

redirectToUsersPage();
