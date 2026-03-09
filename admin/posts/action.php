<?php
include '../../config.php';
session_start();

function redirectToPostsPage()
{
    header("Location: " . BASE_URL . "admin?page=posts");
    exit;
}

// Upload ảnh và trả về đường dẫn tương đối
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
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $author      = $_SESSION['user']['name'] ?? 'Admin';
    $content     = mysqli_real_escape_string($conn, $_POST['content']);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $price       = (float)($_POST['price'] ?? 0);
    $image       = uploadImage();
}

switch ($action) {
    case 'create':
        $sql = "INSERT INTO posts (name, title, author, content, category_id, price, image) 
                VALUES ('$name', '$title', '$author', '$content', '$category_id', '$price', '$image')";
        mysqli_query($conn, $sql);
        break;

    case 'update':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            if ($image) {
                $sql = "UPDATE posts SET 
                        name='$name', title='$title', author='$author', content='$content', 
                        category_id='$category_id', price='$price', image='$image' 
                        WHERE id=$id";
            } else {
                $sql = "UPDATE posts SET 
                        name='$name', title='$title', author='$author', content='$content', 
                        category_id='$category_id', price='$price' 
                        WHERE id=$id";
            }
            mysqli_query($conn, $sql);
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            mysqli_query($conn, "DELETE FROM posts WHERE id=$id");
        }
        break;
}

redirectToPostsPage();
