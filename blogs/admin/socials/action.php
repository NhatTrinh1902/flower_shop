<?php
include '../../config.php';

function redirectTosocialsPage()
{
    header("Location: " . BASE_URL . "admin?page=socials");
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
    $url   = mysqli_real_escape_string($conn, $_POST['url']);
    $image = uploadImage();
}

switch ($action) {
    case 'create':
        $sql = "INSERT INTO socials (name, url, image) VALUES ('$name', '$url', '$image')";
        mysqli_query($conn, $sql);
        break;

    case 'update':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            if ($image) {
                $sql = "UPDATE socials SET name = '$name', url = '$url', image = '$image' WHERE id = $id";
            } else {
                $sql = "UPDATE socials SET name = '$name', url = '$url' WHERE id = $id";
            }
            mysqli_query($conn, $sql);
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $sql = "DELETE FROM socials WHERE id = $id";
            mysqli_query($conn, $sql);
        }
        break;
}

redirectTosocialsPage();
