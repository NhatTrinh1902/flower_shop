<?php if (session_status() === PHP_SESSION_NONE)
    session_start(); ?>

<nav>
    <a href="index.php">Trang chủ</a>
    <a href="products.php">Sản phẩm</a>

    <?php if (!empty($_SESSION['user_id'])): ?>
        <span>Xin chào, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <a href="cart.php">Giỏ hàng</a>
        <a href="logout.php">Đăng xuất</a>
    <?php else: ?>
        <a href="login.php">Đăng nhập</a>
        <a href="register.php">Đăng ký</a>
        <a href="cart.php">Giỏ hàng</a>
    <?php endif; ?>
</nav>
<hr>