<?php
// Đảm bảo file config.php được include, nơi đã gọi session_start() và tạo biến $conn
require 'config.php';

// Kiểm tra nếu người dùng đã đăng nhập, chuyển hướng ngay
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy và làm sạch dữ liệu
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // 1. Kiểm tra đầu vào bắt buộc
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $errors[] = "Vui lòng nhập đầy đủ thông tin.";
    }

    // 2. Kiểm tra khớp mật khẩu
    if ($password !== $confirm) {
        $errors[] = "Mật khẩu nhập lại không khớp.";
    }

    // 3. Kiểm tra email đã tồn tại (chỉ khi không có lỗi trước đó)
    if (empty($errors)) {
        // Sử dụng prepared statement để kiểm tra
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE email=?");
        
        if ($stmt_check === false) {
             $errors[] = "Lỗi hệ thống CSDL (kiểm tra email)."; 
        } else {
            $stmt_check->bind_param("s", $email);
            $stmt_check->execute();
            $stmt_check->store_result(); // Lưu kết quả vào bộ nhớ đệm
    
            if ($stmt_check->num_rows > 0) {
                $errors[] = "Email đã tồn tại. Vui lòng đăng nhập.";
            }
            $stmt_check->close(); // Đóng statement kiểm tra
        }
    }

    // 4. THỰC HIỆN ĐĂNG KÝ (chỉ khi không có lỗi)
    if (empty($errors)) {
        // Hash mật khẩu
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Prepared statement để chèn dữ liệu
        $stmt_insert = $conn->prepare("INSERT INTO users(name, email, password) VALUES (?, ?, ?)");
        
        if ($stmt_insert === false) {
             $errors[] = "Lỗi hệ thống CSDL (chèn dữ liệu)."; 
        } else {
            $stmt_insert->bind_param("sss", $name, $email, $hash);

            if ($stmt_insert->execute()) {
                // ĐĂNG KÝ THÀNH CÔNG: THIẾT LẬP SESSION VÀ CHUYỂN HƯỚNG
                $_SESSION['user_id'] = $stmt_insert->insert_id; // Lấy ID của người dùng vừa chèn
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;

                // Chuyển hướng về trang chủ
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Lỗi hệ thống! Không thể tạo tài khoản.";
            }
            $stmt_insert->close(); // Đóng statement chèn
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Tài khoản</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .register-box { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        .error-message { color: #a94442; background-color: #f2dede; border: 1px solid #ebccd1; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button[type="submit"] { background-color: #5cb85c; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button[type="submit"]:hover { background-color: #4cae4c; }
        p { text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>

<body>
    <div class="register-box">
        <h2>Đăng ký tài khoản</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $e) {
                    echo "<p style='margin: 0;'>$e</p>";
                } ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <label for="name">Họ tên:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm">Nhập lại mật khẩu:</label>
            <input type="password" id="confirm" name="confirm" required>

            <button type="submit">Đăng ký</button>
        </form>

        <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </div>
</body>

</html>