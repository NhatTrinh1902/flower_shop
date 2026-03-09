<section class="s-content">

    <!-- Page Header -->
    <div class="s-pageheader">
        <div class="row">
            <div class="column large-12">
                <?php
                $categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                $categoryName = '';
                if ($categoryId > 0) {
                    $sql = "SELECT name FROM categories WHERE id = $categoryId";
                    $categoryResult = mysqli_query($conn, $sql);
                    if ($categoryResult && mysqli_num_rows($categoryResult) > 0) {
                        $categoryRow = mysqli_fetch_assoc($categoryResult);
                        $categoryName = $categoryRow['name'];
                    }
                }
                ?>
                <h1 class="page-title">
                    <span class="page-title__small-type">Category</span>
                    <?= htmlspecialchars($categoryName) ?>
                </h1>
            </div>
        </div>
    </div> <!-- end s-pageheader -->

    <!-- Masonry Grid -->
    <div class="s-bricks s-bricks--half-top-padding">
        <div class="masonry">
            <div class="bricks-wrapper h-group">
                <div class="grid-sizer"></div>
                <div class="lines"><span></span><span></span><span></span></div>

                <?php
                $limit = 8;
                $currentPage = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
                $offset = ($currentPage - 1) * $limit;

                $totalResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts WHERE category_id = $categoryId");
                $totalRow = mysqli_fetch_assoc($totalResult);
                $totalPosts = $totalRow['total'];
                $totalPages = ceil($totalPosts / $limit);

                $sql = "
                    SELECT posts.*, categories.name AS category_name
                    FROM posts
                    INNER JOIN categories ON posts.category_id = categories.id
                    WHERE posts.category_id = $categoryId
                    ORDER BY posts.id DESC
                    LIMIT $limit OFFSET $offset
                ";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)):
                ?>

                    <article class="brick entry" data-aos="fade-up">
                        <div class="entry__thumb">
                            <a href="?page=detail&id=<?= $row['id'] ?>" class="thumb-link">
                                <img src="<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                            </a>
                        </div>

                        <div class="entry__text">
                            <div class="entry__header">
                                <h1 class="entry__title">
                                    <a href="?page=detail&id=<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></a>
                                </h1>
                                <div class="entry__meta">
                                    <span class="byline">By:
                                        <span class="author">
                                            <a href="?page=detail&id=<?= $row['id'] ?>"><?= htmlspecialchars($row['author']) ?></a>
                                        </span>
                                    </span>
                                    <span class="cat-links">
                                        <a href="?page=category&id=<?= $row['category_id'] ?>"><?= htmlspecialchars($row['category_name']) ?></a>
                                    </span>
                                </div>
                            </div>

                            <div class="entry__excerpt">
                                <p><?= htmlspecialchars($row['title']) ?></p>
                                <p><strong>Giá:</strong> <?= number_format($row['price']) ?> VNĐ</p>
                            </div>

                            <!-- ADD TO CART BUTTON (dùng chung với index) -->
                            <button type="button" 
                                    class="btn btn-primary add-to-cart-btn" 
                                    data-id="<?= $row['id'] ?>">
                                Thêm giỏ hàng
                            </button>
                        </div>
                    </article>

                <?php endwhile; ?>

            </div> <!-- end bricks-wrapper -->
        </div> <!-- end masonry -->

        <!-- Pagination -->
        <div class="row">
            <div class="column large-12">
                <nav class="pgn">
                    <ul>
                        <li>
                            <a class="pgn__prev <?= $currentPage <= 1 ? 'page-active' : '' ?>" 
                               href="?page=category&id=<?= $categoryId ?>&p=<?= max(1, $currentPage - 1) ?>">
                                Prev
                            </a>
                        </li>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li>
                                <a class="pgn__num <?= $i == $currentPage ? 'current' : '' ?>" 
                                   href="?page=category&id=<?= $categoryId ?>&p=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <li>
                            <a class="pgn__next <?= $currentPage >= $totalPages ? 'page-active' : '' ?>" 
                               href="?page=category&id=<?= $categoryId ?>&p=<?= min($totalPages, $currentPage + 1) ?>">
                                Next
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

    </div> <!-- end s-bricks -->
</section>

<!-- ⭐ CART SYSTEM – FULL JS (dùng chung với index) -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const addToCartButtons = document.querySelectorAll(".add-to-cart-btn");

    // Load từ localStorage sang session
    let stored = JSON.parse(localStorage.getItem("cart") || "null");
    if (stored) syncLocalToSession(stored);

    // Click nút thêm giỏ hàng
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
                    location.reload(); // reload để cập nhật giỏ hàng
                }
            });
        });
    });

    // Lưu session vào localStorage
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

    // Đồng bộ localStorage → session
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

    // Cập nhật số lượng giỏ hàng
    function updateCartIcon(qty) {
        let badge = document.querySelector(".cart-count");
        if (badge) badge.textContent = qty;
    }

});
</script>
