<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<style>
    /* Thanh menu cố định khi cuộn trang */
.s-header {
    position: fixed;   /* Cố định trên màn hình */
    top: 0;            /* Nằm trên cùng */
    left: 0;
    width: 100%;       /* Chiếm toàn bộ chiều ngang */
    z-index: 9999;     /* Luôn nằm trên các phần tử khác */
}

/* Để nội dung trang không bị che bởi header */
body {
    padding-top: 80px; /* Bằng chiều cao của header, điều chỉnh nếu header cao hơn */
}
/* Nút số lượng giỏ hàng */
.cart-count {
    position: absolute;       /* Định vị so với icon */
    top: 20px;                /* Đẩy lên trên icon */
    right: -15px;             /* Nằm sát bên phải icon */
    background: #fff;      /* Màu đỏ nổi bật */
    color: black;              /* Chữ trắng */
    font-size: 12px;          /* Cỡ chữ nhỏ vừa đủ */
    font-weight: bold;
    padding: 3px 6px;         /* Khoảng cách bên trong */
    border-radius: 50%;       /* Tròn hoàn toàn */
    line-height: 1;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3); /* Bóng nhẹ */
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;          /* Đảm bảo badge luôn tròn */
    height: 20px;
}

/* ========================= */
/*  RIGHT ICONS (USER + SEARCH) */
/* ========================= */
.header-right-icons {
    position: absolute;
    top: 18px;
    right: 40px;
    display: flex;
    align-items: center;
    gap: 22px;
    z-index: 9999;
}

/* USER ICON */
.user-icon {
    color: white;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
}

.user-menu-wrapper {
    position: relative;
}

/* DROPDOWN */
.user-dropdown {
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px);
    position: absolute;
    top: 32px;
    right: 0;
    background: #000; /* nền đen */
    padding: 10px 0;
    list-style: none;
    width: 150px;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.5);
    transition: opacity .25s ease, transform .25s ease;
    font-size: 13px; /* chữ nhỏ hơn */
}

.user-menu-wrapper.open .user-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-dropdown li a {
    display: block;
    padding: 8px 14px;
    color: #fff; /* chữ trắng */
    text-decoration: none;
    transition: background 0.3s ease, color 0.3s ease;
}

.user-dropdown li a:hover {
    background: #222; /* nền hover tối hơn */
    color: #fff;
}

/* SEARCH ICON */
.search-icon svg {
    width: 20px;
    cursor: pointer;
    transition: .25s;
}

.search-icon:hover {
    opacity: 0.7;
}

/* ẨN NÚT SEARCH CŨ */
.s-header__search-trigger:not(.search-icon) {
    display: none !important;
}

/* MOBILE */
@media (max-width: 768px) {
    .username { display: none; }
}
</style>

<header class="s-header <?php echo isset($_GET['page']) ? 's-header--opaque' : ''; ?>">

    <!-- LOGO -->
    <div class="s-header__logo">
        <a class="logo" href="index.php"
            style="font-size: 28px; font-weight: bold; color: white; text-decoration: none;">
            Flower
        </a>
    </div>

    <!-- MENU -->
    <div class="row s-header__navigation">
        <nav class="s-header__nav-wrap">
            <ul class="s-header__nav">

                <li class="current"><a href="index.php">Trang chủ</a></li>

                <li class="has-children">
                    <a href="#">Danh Mục</a>
                    <ul class="sub-menu">
                        <?php 
                        if(isset($conn)){
                            $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($result)){
                        ?>
                            <li><a href="?page=category&id=<?= $row['id'] ?>">
                                <?= htmlspecialchars($row['name']) ?>
                            </a></li>
                        <?php }} ?>
                    </ul>
                </li>

                <li><a href="?page=contact">Tin tức</a></li>

                <li>
                    <a href="cart.php">
                        <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
                        <?php if($cart_count > 0): ?>
                            <span class="cart-count"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>

            </ul>

            <a href="#0" class="s-header__overlay-close close-mobile-menu">Close</a>
        </nav>
    </div>

    <!-- ICON USER + SEARCH -->
    <div class="header-right-icons">

        <!-- USER DROPDOWN -->
        <div class="user-menu-wrapper">
            <a href="#0" class="user-icon">
                <i class="fa-solid fa-user"></i>
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <span class="username"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <?php endif; ?>
            </a>

            <ul class="user-dropdown">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <li><a href="logout.php">Đăng xuất</a></li>
                <?php else: ?>
                    <li><a href="login.php">Đăng nhập</a></li>
                    <li><a href="register.php">Đăng ký</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- SEARCH ICON -->
        <a class="search-icon s-header__search-trigger" href="#">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 17.982 17.983">
                <path fill="#ffffff"
                    d="M12.622 13.611l-.209.163A7.607 7.607 0 017.7 15.399C3.454 15.399 0 11.945 0 7.7 0 3.454 3.454 0 7.7 0c4.245 0 7.699 3.454 7.699 7.7a7.613 7.613 0 01-1.626 4.714l-.163.209 4.372 4.371-.989.989-4.371-4.372zM7.7 1.399a6.307 6.307 0 00-6.3 6.3A6.307 6.307 0 007.7 14c3.473 0 6.3-2.827 6.3-6.3a6.308 6.308 0 00-6.3-6.301z" />
            </svg>
        </a>

    </div>

    <!-- SEARCH FORM -->
    <div class="s-header__search">
        <div class="s-header__search-inner">
            <div class="row wide">
                <form role="search" method="get" class="s-header__search-form" action="index.php">
                    <input type="hidden" name="page" value="search">
                    <input type="search" class="s-header__search-field" placeholder="Search..." name="keyword" autocomplete="off">
                    <input type="submit" class="s-header__search-submit" value="Search">
                </form>
                <a href="#0" class="s-header__overlay-close">Close</a>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <a class="s-header__toggle-menu" href="#0"><span>Menu</span></a>

</header>

<script>
let timer;
const userMenu = document.querySelector(".user-menu-wrapper");

userMenu.addEventListener("mouseenter", () => {
    clearTimeout(timer);
    userMenu.classList.add("open");
});

userMenu.addEventListener("mouseleave", () => {
    timer = setTimeout(() => {
        userMenu.classList.remove("open");
    }, 300); // delay 300ms
});
</script>
