<?php
include '../../config.php';
session_start();
function redirectToslidersPage()
{
    header("Location: " . BASE_URL . "admin?page=sliders");
    exit;
}

function uploadImage()
{
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = time() . '.' . $ext;
        $imagePath = $uploadDir . $filename;
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
        return 'images/' . $filename;
    }
    return null;
}

$action = $_GET['action'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && in_array($action, ['create', 'update'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $author = $_SESSION['user']['name'];
    $category_id   = mysqli_real_escape_string($conn, $_POST['category_id']);
    $image = uploadImage();
}

switch ($action) {
    case 'create':
        $sql = "INSERT INTO sliders (name, author,category_id, image) VALUES ('$name', '$author','$category_id', '$image')";
        mysqli_query($conn, $sql);
        break;

    case 'update':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            if ($image) {
                $sql = "UPDATE sliders SET name = '$name', author = '$author', category_id = '$category_id', image = '$image' WHERE id = $id";
            } else {
                $sql = "UPDATE sliders SET name = '$name', author = '$author',category_id = '$category_id' WHERE id = $id";
            }
            mysqli_query($conn, $sql);
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $sql = "DELETE FROM sliders WHERE id = $id";
            mysqli_query($conn, $sql);
        }
        break;
}

redirectToslidersPage();
