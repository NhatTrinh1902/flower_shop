<?php
$result = mysqli_query($conn, "SELECT * FROM abouts LIMIT 1");
$about = mysqli_fetch_assoc($result);
?>
<section class="s-content">

    <div class="row">
        <div class="column large-12">

            <article class="s-content__entry">

                <div class="s-content__media">
                    <img src="images/thumbs/about/about-1050.jpg"
                        srcset="images/thumbs/about/about-2100.jpg 2100w, 
                                        images/thumbs/about/about-1050.jpg 1050w, 
                                        images/thumbs/about/about-525.jpg 525w" sizes="(max-width: 2100px) 100vw, 2100px" alt="">

                </div> <!-- end s-content__media -->

                <div class="s-content__entry-header">
                    <h1 class="s-content__title">Learn More About Story.</h1>
                </div> <!-- end s-content__entry-header -->
                <div>
                    <p><?= $about['content'] ?></p>
                </div>
            </article>

        </div>
    </div>

</section>