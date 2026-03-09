<?php
session_start();
include '../../config.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $body = mysqli_real_escape_string($conn, $_POST['body']);
}
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'phuan3366@gmail.com';
    $mail->Password   = 'bvrsufihwdkoejbh';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->setFrom('blogwebsite@gmail.com', 'blog website');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = 'Đây là email test';
    $mail->send();
    $_SESSION['email'] = 'Send mail successfully';
    header("Location: " . BASE_URL . "admin?page=mail");
} catch (Exception $e) {
    echo "❌ Gửi thất bại: {$mail->ErrorInfo}";
}
