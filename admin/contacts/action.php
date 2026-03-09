<?php
include '../../config.php';

function redirectToContactsPage()
{
    header("Location: " . BASE_URL . "admin?page=contacts");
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

    case 'update':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $sql = "UPDATE contacts 
                    SET name = '$name', email = '$email', website = '$website', message = '$message' 
                    WHERE id = $id";
            mysqli_query($conn, $sql);
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $sql = "DELETE FROM contacts WHERE id = $id";
            mysqli_query($conn, $sql);
        }
        break;
}

redirectToContactsPage();
