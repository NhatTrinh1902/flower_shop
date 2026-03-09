<?php
$postId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Lấy thông tin bài viết hiện tại
$sql = "SELECT posts.*, categories.name AS category_name
        FROM posts
        INNER JOIN categories ON posts.category_id = categories.id
        WHERE posts.id = $postId
        LIMIT 1";

$postResult = mysqli_query($conn, $sql);
$post = mysqli_fetch_assoc($postResult);

// Lấy bài viết trước theo id nhỏ hơn hiện tại
$postPrevResult = mysqli_query($conn, "SELECT * FROM posts WHERE id < $postId ORDER BY id DESC LIMIT 1");
$postPrev = mysqli_fetch_assoc($postPrevResult);

// Lấy bài viết sau theo id lớn hơn hiện tại
$postNextResult = mysqli_query($conn, "SELECT * FROM posts WHERE id > $postId ORDER BY id ASC LIMIT 1");
$postNext = mysqli_fetch_assoc($postNextResult);
?>

<section class="s-content">

    <div class="row">
        <div class="column large-12">

            <article class="s-content__entry format-standard">

                <div class="s-content__media">
                    <div class="s-content__post-thumb">
                    <div class="s-content__post-thumb">
        <img 
            src="<?= htmlspecialchars($post['image']) ?>" 
            alt="" 
            style="max-width: 600px; width: 100%; height: auto; display: block; margin: 0 auto;">
    </div>

                    </div>
                </div> <!-- end s-content__media -->

                <div class="s-content__entry-header">
                    <h1 class="s-content__title s-content__title--post"><?= htmlspecialchars($post['name']) ?></h1>
                </div> <!-- end s-content__entry-header -->

                <div class="s-content__primary">

                    <div class="s-content__entry-content">
                        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                    </div>

                    <div class="s-content__entry-meta">

                        <div class="entry-author meta-blk">
                            <div class="author-avatar">
                                <img class="avatar" src="images/avatars/user-06.jpg" alt="">
                            </div>
                            <div class="byline">
                                <span class="bytext">Posted By</span>
                                <a href="#0"><?= htmlspecialchars($post['author']) ?></a>
                            </div>
                        </div>

                        <div class="meta-bottom">

                            <div class="entry-cat-links meta-blk">
                                <div class="cat-links">
                                    <span>In</span>
                                    <a href="#0"><?= htmlspecialchars($post['category_name']) ?></a>
                                </div>

                                <span>On</span>
                                <?= date('d-m-Y', strtotime($post['created_at'])); ?>
                            </div>

                        </div>

                    </div> <!-- s-content__entry-meta -->

                    <div class="s-content__pagenav">
                        <div class="prev-nav">
                            <?php if ($postPrev): ?>
                            <a href="?page=detail&id=<?= $postPrev['id'] ?>" rel="prev">
                                <span>Previous</span>
                                <?= htmlspecialchars($postPrev['name']) ?>
                            </a>
                            <?php endif; ?>
                        </div>
                        <div class="next-nav">
                            <?php if ($postNext): ?>
                            <a href="?page=detail&id=<?= $postNext['id'] ?>" rel="next">
                                <span>Next</span>
                                <?= htmlspecialchars($postNext['name']) ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div> <!-- end s-content__pagenav -->

                </div> <!-- end s-content__primary -->
            </article> <!-- end entry -->

        </div> <!-- end column -->
    </div> <!-- end row -->


    <!-- comments
        ================================================== -->
    <div class="comments-wrap">

        <div id="comments" class="row">
            <div class="column large-12">
            <?php
            $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM comments WHERE post_id = $postId");
            $row = mysqli_fetch_assoc($result);
            $count = $row['total'];
            ?>
                <h3><?= $count ?> Comments</h3>

                <!-- START commentlist -->
                <ol class="commentlist">
                <?php
                    $result = mysqli_query($conn, "SELECT * FROM comments WHERE post_id = $postId ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <li class="depth-1 comment">
    
                            <div class="comment__avatar">
                                <img class="avatar" src="assets/front-end/images/avatars/user.jpg" alt="" width="50" height="50">
                            </div>
    
                            <div class="comment__content">
    
                                <div class="comment__info">
                                    <div class="comment__author"><?= htmlspecialchars($row['name']) ?></div>
    
                                    <div class="comment__meta">
                                        <div class="comment__time"><?= date('d-m-Y', strtotime($row['created_at'])); ?></div>
                                    </div>
                                </div>
    
                                <div class="comment__text">
                                    <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                                </div>
    
                            </div>
    
                        </li>
                    <?php
                    }
                    ?>
                </ol>

            </div> 
        </div> 

        <div class="row comment-respond">

            <!-- START respond -->
            <div id="respond" class="column">

                <h3>
                    Add Comment
                    <span>Your email address will not be published.</span>
                </h3>

                <form name="contactForm" id="contactForm" method="post" action="includes/actions/comment.php?action=create&post_id=<?= $post['id'] ?>" autocomplete="off">
                    <fieldset>

                        <div class="form-field">
                            <input name="name" id="cName" class="h-full-width h-remove-bottom" placeholder="Your Name" value="" type="text" required>
                        </div>
                        <div class="message form-field">
                            <textarea name="message" id="cMessage" class="h-full-width" placeholder="Your Message" required></textarea>
                        </div>

                        <br>
                        <input name="submit" id="submit" class="btn btn--primary btn-wide btn--large h-full-width" value="Add Comment" type="submit">

                    </fieldset>
                </form> <!-- end form -->

            </div>
            <!-- END respond-->

        </div> <!-- end comment-respond -->

    </div> <!-- end comments-wrap -->

</section>
