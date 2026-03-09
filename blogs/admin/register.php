<?php
// Sửa đổi quan trọng: Gọi session_start() LÊN ĐẦU TIÊN
// và chỉ gọi MỘT LẦN.
// Nếu bạn đã gọi nó trong config.php, hãy xóa nó khỏi đây.
// Giả sử config.php KHÔNG gọi:
session_start();

include '../config.php';

// Khởi tạo biến lỗi và thông báo thành công
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Lấy và làm sạch tên người dùng
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    
    // Lấy mật khẩu người dùng nhập vào (chúng ta sẽ băm nó sau)
    $password = $_POST['password'];

    // Kiểm tra username tồn tại
    // Nên sử dụng prepared statements để ngăn SQL Injection, nhưng với mysqli_real_escape_string tạm thời chấp nhận được.
    $check_sql = "SELECT id FROM users WHERE name='$name'";
    $check = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check) > 0) {
        $error = "Username đã tồn tại! Vui lòng chọn tên khác.";
    } else {
        // 2. Sửa lỗi bảo mật: Băm mật khẩu trước khi lưu vào cơ sở dữ liệu
        // PASSWORD_DEFAULT là thuật toán băm mạnh nhất hiện tại (thường là bcrypt).
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 3. Thực hiện INSERT với mật khẩu đã được băm
        $insert_sql = "INSERT INTO users (name, password) VALUES ('$name', '$hashed_password')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $success = "Đăng ký thành công! Bạn có thể <a href='login.php'>Đăng nhập</a> ngay bây giờ.";
        } else {
            $error = "Lỗi đăng ký! Vui lòng thử lại. (" . mysqli_error($conn) . ")";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link href="../assets/admin/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<style>
/* ... CSS Code giữ nguyên ... */
    body {
        background: #eef1f7;
        font-family: "Segoe UI", sans-serif;
    }

    .register-box {
        max-width: 420px;
        margin: 80px auto;
        padding: 30px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        animation: fadeIn 0.4s ease;
    }

    h2 {
        font-weight: 600;
        color: #333;
        margin-bottom: 25px;
    }

    .form-control {
        height: 44px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: 0.25s;
    }

    .form-control:focus {
        border-color: #4c6ef5;
        box-shadow: 0 0 0 0.15rem rgba(76, 110, 245, 0.3);
    }

    .btn-success {
        height: 45px;
        border-radius: 8px;
        font-size: 17px;
        font-weight: 600;
        background: #4c6ef5;
        border: none;
        transition: 0.25s;
    }

    .btn-success:hover {
        background: #3b58d6;
    }

    a {
        color: #4c6ef5 !important;
        font-weight: 500;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

</head>

<body>
    <div class="register-box">
        <form method="post">
            <h2 class="text-center">Đăng ký tài khoản</h2>

            <input type="text" class="form-control" placeholder="Username" name="name" required>
            <br>
            <input type="password" class="form-control" placeholder="Password" name="password" required>
            <br>

            <button class="btn btn-success btn-block" type="submit">Đăng ký</button>

            <div class="text-center" style="margin-top: 15px;">
                <a href="login.php">Quay lại đăng nhập</a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center" style="margin-top:20px;"><?= $error ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success text-center" style="margin-top:20px;"><?= $success ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>

</html>