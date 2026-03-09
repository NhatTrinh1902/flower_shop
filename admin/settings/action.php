<?php
include '../../config.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
   
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    mysqli_query($conn, "DELETE FROM settings");
    mysqli_query($conn, "INSERT INTO settings (email, phone, description, address, contact) VALUES ('$email', '$phone', '$description', '$address', '$contact')");
    header("Location: " . BASE_URL . "admin?page=settings");
}
