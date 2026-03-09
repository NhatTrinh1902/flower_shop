<?php
include '../../config.php';

function redirectToCategoriesPage()
{
    header("Location: " . BASE_URL . "admin?page=categories");
    exit;
}

function sanitize($conn, $key)
{
    return mysqli_real_escape_string($conn, $_POST[$key] ?? '');
}

$action = $_GET['action'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && in_array($action, ['create', 'update'])) {
    $name = sanitize($conn, 'name');
}

switch ($action) {
    case 'create':
        mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
        break;

    case 'update':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            mysqli_query($conn, "UPDATE categories SET name = '$name' WHERE id = $id");
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
        }
        break;
}

redirectToCategoriesPage();
