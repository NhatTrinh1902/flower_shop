<?php
// Đảm bảo file config.php được include, nơi đã gọi session_start() và tạo biến $conn
require 'config.php';

// Kiểm tra nếu người dùng đã đăng nhập, chuyển hướng ngay
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$errors = []; // Mảng chứa thông báo lỗi cho người dùng
$email = '';  // Khởi tạo để giữ lại giá trị đã nhập nếu có lỗi

// XỬ LÝ ĐĂNG NHẬP KHI FORM ĐƯỢC SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Kiểm tra dữ liệu đầu vào cơ bản
    if (empty($email) || empty($password)) {
        $errors[] = "Vui lòng nhập đầy đủ email và mật khẩu.";
    } else {
        // 2. Chuẩn bị truy vấn: Lấy thông tin người dùng dựa trên email
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        
        if ($stmt === false) {
             // Xử lý lỗi hệ thống nếu prepare thất bại
             $errors[] = "Lỗi hệ thống CSDL. Vui lòng thử lại sau."; 
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close(); // Đóng statement

            // 3. Xác thực người dùng
            // Kiểm tra người dùng tồn tại VÀ Mật khẩu khớp (sử dụng hash)
            if ($user && password_verify($password, $user['password'])) {
                
                // ĐĂNG NHẬP THÀNH CÔNG: THIẾT LẬP SESSION
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name']; // Dùng để hiển thị trên header
                $_SESSION['user_email'] = $user['email'];

                // Chuyển hướng về trang chủ
                header("Location: index.php");
                exit;
            } else {
                // Sai email hoặc mật khẩu
                $errors[] = "Sai email hoặc mật khẩu.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Tài khoản</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); width: 100%; max-width: 360px; }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        .error-message { color: #a94442; background-color: #f2dede; border: 1px solid #ebccd1; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button[type="submit"] { background-color: #337ab7; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button[type="submit"]:hover { background-color: #286090; }
        p { text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>

<body>
    <div class="login-box">
        <h2>Đăng nhập</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $e) {
                    echo "<p style='margin: 0;'>$e</p>";
                } ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Đăng nhập</button>
        </form>

        <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
    </div>
</body>

</html>