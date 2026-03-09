<?php
include '../../config.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    mysqli_query($conn, "DELETE FROM abouts");
    mysqli_query($conn, "INSERT INTO abouts (content) VALUES ('$content')");
    header("Location: " . BASE_URL . "admin?page=abouts");
}
