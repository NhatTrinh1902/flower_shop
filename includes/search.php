<section class="s-content">


    <!-- page header
        ================================================== -->
    <div class="s-pageheader">
        <div class="row">
            <div class="column large-12">
                <h1 class="page-title">
                    <span class="page-title__small-type">Search</span>
                    <?= $_GET['keyword'] ?>
                </h1>
            </div>
        </div>
    </div> <!-- end s-pageheader-->


    <!-- masonry
        ================================================== -->
    <?php
    $keyword = $_GET['keyword'];
    $sql = "
                SELECT posts.*, categories.name AS category_name
                FROM posts
                INNER JOIN categories ON posts.category_id = categories.id
                WHERE posts.name LIKE '%$keyword%'
                ORDER BY posts.id DESC

            ";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 0) {
        echo "<h2 style='text-align:center'>Not Result</h2>";
    }
    ?>
    <div class="s-bricks s-bricks--half-top-padding">

        <div class="masonry">
            <div class="bricks-wrapper h-group">

                <div class="grid-sizer">

                </div>

                <div class="lines">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <?php
                $keyword = $_GET['keyword'];
                $sql = "
                SELECT posts.*, categories.name AS category_name
                FROM posts
                INNER JOIN categories ON posts.category_id = categories.id
                WHERE posts.name LIKE '%$keyword%'
                ORDER BY posts.id DESC

            ";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)) {

                ?>

                    <article class="brick entry" data-aos="fade-up">

                        <div class="entry__thumb">
                            <a href="?page=detail&id=<?= $row['id'] ?>" class="thumb-link">
                                <img src="<?= $row['image'] ?>"
                                    alt="">
                            </a>
                        </div> <!-- end entry__thumb -->

                        <div class="entry__text">
                            <div class="entry__header">
                                <h1 class="entry__title"><a href="?page=detail&id=<?= $row['id'] ?>"><?= $row['name'] ?></a></h1>

                                <div class="entry__meta">
                                    <span class="byline"">By:
                                                <span class='author'>
                                                    <a href=" ?page=detail&id=<?= $row['id'] ?>"><?= $row['author'] ?></a>
                                    </span>
                                    </span>
                                    <span class="cat-links">
                                        <a href="?page=detail&id=<?= $row['id'] ?>"><?= $row['category_name'] ?></a>
                                    </span>
                                </div>
                            </div>
                            <div class="entry__excerpt">
                                <p>
                                    <?= $row['title'] ?>
                                </p>
                            </div>
                            <a class="entry__more-link" href="?page=detail&id=<?= $row['id'] ?>">Learn More</a>
                        </div> <!-- end entry__text -->

                    </article>
                <?php
                }
                ?>

            </div> <!-- end brick-wrapper -->

        </div> <!-- end masonry -->

    </div> <!-- end s-bricks -->

</section>