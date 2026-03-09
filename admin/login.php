<?php
// Sửa đổi quan trọng: Gọi session_start() LÊN ĐẦU TIÊN
// và chỉ gọi MỘT LẦN.
// Nếu bạn đã gọi nó trong config.php, hãy xóa nó khỏi đây.
// Nếu config.php KHÔNG gọi, hãy giữ nó.
// Giả sử config.php KHÔNG gọi:
session_start();

// Bao gồm file cấu hình
include '../config.php';

// --- XỬ LÝ ĐĂNG XUẤT (LOGOUT) ---
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    // Luôn kiểm tra session trước khi hủy
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    // Chuyển hướng về trang đăng nhập
    header("Location: login.php");
    exit;
}

// --- KIỂM TRA ĐÃ ĐĂNG NHẬP CHƯA ---
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Khởi tạo biến lỗi
$error = '';

// --- XỬ LÝ ĐĂNG NHẬP (FORM SUBMISSION) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu và làm sạch (tên người dùng)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    // Lấy mật khẩu nhập vào (KHÔNG cần escape string cho mật khẩu để băm)
    $input_password = $_POST['password'];

    // 1. Chuẩn bị truy vấn: CHỈ LẤY thông tin người dùng theo TÊN
    // KHÔNG so sánh mật khẩu trong SQL
    $sql = "SELECT id, name, password FROM users WHERE name = '$name' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    // 2. Kiểm tra người dùng tồn tại
    if ($user = mysqli_fetch_assoc($result)) {
        // 3. XÁC MINH MẬT KHẨU BẰNG HÀM password_verify()
        // So sánh mật khẩu người dùng nhập vào ($input_password) với mật khẩu đã băm trong DB ($user['password'])
        if (password_verify($input_password, $user['password'])) {
            // Đăng nhập thành công
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name']
            ];
            header("Location: index.php");
            exit;
        } else {
            // Mật khẩu không đúng
            $error = "Username hoặc password không đúng!";
        }
    } else {
        // Tên người dùng không tồn tại
        $error = "Username hoặc password không đúng!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="../assets/admin/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/admin/bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
<style>
/* ... CSS Code ... */
    body {
        background: linear-gradient(135deg, #f7b8f7ff, #e9d8f8ff);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: "Segoe UI", sans-serif;
    }

    .login-box {
        width: 380px;
        padding: 35px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    h2 {
        font-weight: 600;
        margin-bottom: 25px;
        color: #333;
    }

    .form-control {
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        background: #f9fafb;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        background: #fff;
        border-color: #6366f1;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
    }

    .btn-primary {
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border: none;
        color: white;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #4f46e5, #4338ca);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
    }

    .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
    }

    .btn-primary::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transition: all 0.3s ease;
        transform: translate(-50%, -50%);
    }

    .btn-primary:active::after {
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: 0s;
    }

    .text-center a {
        color: #4f46e5;
        text-decoration: none;
        font-size: 14px;
    }

    .text-center a:hover {
        text-decoration: underline;
    }

    .alert {
        margin-top: 15px;
        font-size: 14px;
        border-radius: 6px;
    }
</style>
</head>

<body>
    <div class="login-box">
        <form method="post">
            <h2 class="text-center">Đăng nhập</h2>

            <input type="text" class="input-block-level form-control" placeholder="Username" name="name" required>
            <br>
            <input type="password" class="input-block-level form-control" placeholder="Password" name="password" required>
            <br>

            <button class="btn btn-primary btn-block" type="submit">Đăng nhập</button>

            <div class="text-center" style="margin-top: 15px;">
                <a href="register.php">Chưa có tài khoản? Đăng ký</a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center" style="margin-top:20px;"><?= $error ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>

</html>