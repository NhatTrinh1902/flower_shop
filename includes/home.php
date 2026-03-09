<section id="hero" class="s-hero">

    <!-- Slider Section -->
    <div class="s-hero__slider">
        <?php
        $result = mysqli_query($conn, "SELECT sliders.*, categories.name AS category_name
        FROM sliders
        INNER JOIN categories ON sliders.category_id = categories.id
        ORDER BY sliders.id DESC");

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="s-hero__slide">
                <div class="s-hero__slide-bg" style="background-image: url('<?= $row['image'] ?>');"></div>

                <div class="row s-hero__slide-content animate-this">
                    <div class="column">
                        <div class="s-hero__slide-meta">
                            <span class="cat-links">
                                <a href="#0"><?= $row['category_name'] ?></a>
                            </span>
                        </div>
                        <h1 class="s-hero__slide-text">
                            <a href="#0"><?= $row['name'] ?></a>
                        </h1>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Social Media -->
    <div class="s-hero__social hide-on-mobile-small">
        <p>Follow</p>
        <span></span>
        <ul class="s-hero__social-icons">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM socials ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <li style="margin-bottom: -15px;">
                    <a target="_blank" href="<?= $row['url'] ?>">
                        <img src="<?= $row['image'] ?>" width="30">
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>

    <!-- Arrows -->
    <div class="nav-arrows s-hero__nav-arrows">
        <button class="s-hero__arrow-prev">‹</button>
        <button class="s-hero__arrow-next">›</button>
    </div>

</section>


<!-- PRODUCTS LIST -->
<section class="s-content s-content--no-top-padding">
    <div class="s-bricks">
        <div class="masonry">
            <div class="bricks-wrapper h-group">
                <div class="grid-sizer"></div>

                <?php
                $limit = 8;
                $currentPage = isset($_GET['p']) ? (int)$_GET['p'] : 1;
                $offset = ($currentPage - 1) * $limit;

                $totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM posts");
                $totalPosts = mysqli_fetch_assoc($totalResult)['total'];
                $totalPages = ceil($totalPosts / $limit);

                $result = mysqli_query($conn, "
                    SELECT posts.*, categories.name AS category_name
                    FROM posts
                    INNER JOIN categories ON posts.category_id = categories.id
                    ORDER BY posts.id DESC
                    LIMIT $limit OFFSET $offset
                ");

                while ($row = mysqli_fetch_assoc($result)) {
                ?>

                    <article class="brick entry" data-aos="fade-up">

                        <!-- Product Image -->
                        <div class="entry__thumb">
                            <a href="?page=detail&id=<?= $row['id'] ?>" class="thumb-link">
                                <img src="<?= $row['image'] ?>" alt="">
                            </a>
                        </div>

                        <div class="entry__text">
                            <div class="entry__header">
                                <h1 class="entry__title">
                                    <a href="?page=detail&id=<?= $row['id'] ?>">
                                        <?= $row['name'] ?>
                                    </a>
                                </h1>

                                <div class="entry__meta">
                                    <span class="cat-links">
                                        <a href="?page=home&category=<?= $row['category_id'] ?>">
                                            <?= $row['category_name'] ?>
                                        </a>
                                    </span>
                                </div>
                            </div>

                            <div class="entry__excerpt">
                                <p><?= $row['title'] ?></p>
                                <p><strong>Giá:</strong> <?= number_format($row['price']) ?> VNĐ</p>
                            </div>

                            <!-- ADD TO CART BUTTON -->
                            <button type="button"
                                    class="btn btn-primary add-to-cart-btn"
                                    data-id="<?= $row['id'] ?>">
                                Thêm giỏ hàng
                            </button>

                        </div>
                    </article>

                <?php } ?>
            </div>
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="column large-12">
                <nav class="pgn">
                    <ul>
                        <li><a class="pgn__prev" href="?page=home&p=<?= max(1, $currentPage - 1) ?>">Prev</a></li>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li><a class="pgn__num <?= $i == $currentPage ? 'current' : '' ?>" href="?page=home&p=<?= $i ?>"><?= $i ?></a></li>
                        <?php endfor; ?>

                        <li><a class="pgn__next" href="?page=home&p=<?= min($totalPages, $currentPage + 1) ?>">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>

    </div>
</section>


<!-- ⭐ CART SYSTEM – FULL JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

const addToCartButtons = document.querySelectorAll(".add-to-cart-btn");

let stored = JSON.parse(localStorage.getItem("cart") || "null");
if (stored) {
    syncLocalToSession(stored);
}

addToCartButtons.forEach(btn => {
    btn.addEventListener("click", function () {
        let id = this.dataset.id;

        fetch("add_to_cart.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "action=add&id=" + id
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateCartIcon(data.totalQty);
                saveSessionToLocal();
                location.reload();
            }
        });
    });
});

function saveSessionToLocal() {
    fetch("add_to_cart.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "action=save"
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            localStorage.setItem("cart", JSON.stringify(data.cart));
        }
    });
}

function syncLocalToSession(cart) {
    fetch("add_to_cart.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "action=update&cart=" + JSON.stringify(cart)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) updateCartIcon(data.totalQty);
    });
}

function updateCartIcon(qty) {
    let badge = document.querySelector(".cart-count");
    if (badge) badge.textContent = qty;
}

});
</script>
