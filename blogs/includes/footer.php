<?php
$result = mysqli_query($conn, "SELECT * FROM settings LIMIT 1");
$setting = mysqli_fetch_assoc($result);
?>

<footer class="s-footer">

    <div class="s-footer__main">
        <div class="row">

            <!-- GIỚI THIỆU -->
            <div class="column large-3 medium-6 tab-12 s-footer__info">
                <h5>Về Flower Shop</h5>

                <p><?= $setting['description'] ?></p>
            </div>

            <!-- LINK ĐIỀU HƯỚNG -->
            <div class="column large-2 medium-3 tab-6 s-footer__site-links">
                <h5>Liên Kết Nhanh</h5>

                <ul>
                    <li><a href="index.php">Trang chủ</a></li>
                    <li><a href="?page=about">Giới thiệu</a></li>
                    <li><a href="?page=contact">Tin tức</a></li>
                    <li><a href="cart.php">Giỏ hàng</a></li>
                    <li><a href="?page=policy">Chính sách & bảo mật</a></li>
                </ul>
            </div>

            <!-- MẠNG XÃ HỘI -->
            <div class="column large-2 medium-3 tab-6 s-footer__social-links">
                <h5>Kết Nối Với Chúng Tôi</h5>

                <ul>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM socials ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <li><a target="_blank" href="<?= $row['url'] ?>"><?= $row['name'] ?></a></li>
                    <?php } ?>
                </ul>
            </div>

            <!-- NEWSLETTER -->
            <div class="column large-3 medium-6 tab-12 s-footer__subscribe">
                <h5>Nhận Thông Tin Ưu Đãi</h5>

                <p>Đăng ký để nhận khuyến mãi, mẫu hoa mới và tin tức từ cửa hàng.</p>

                <div class="subscribe-form">
                    <form id="mc-form" class="group" method="POST" 
                          action="includes/actions/subscriber.php?action=create">

                        <input type="email" name="email" class="email" id="mc-email" 
                               placeholder="Nhập email của bạn" required>

                        <input type="submit" value="Đăng ký">

                        <label for="mc-email" class="subscribe-message"></label>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <div class="s-footer__bottom">
        <div class="row">
            <div class="column">

                <div class="ss-copyright">
                    <span>© <?= date('Y') ?> Flower Shop. All Rights Reserved.</span>
                    <span>Thiết kế bởi đội ngũ Flower Web</span>
                </div>

            </div>
        </div>

        <!-- GO TO TOP -->
        <div class="ss-go-top">
            <a class="smoothscroll" title="Back to Top" href="#top">
                <svg viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" width="15" height="15">
                    <path d="M7.5 1.5l.354-.354L7.5.793l-.354.353.354.354zm-.354.354l4 4 .708-.708-4-4-.708.708zm0-.708l-4 4 .708.708 4-4-.708-.708zM7 1.5V14h1V1.5H7z" fill="currentColor"></path>
                </svg>
            </a>
        </div>

    </div>

</footer>
