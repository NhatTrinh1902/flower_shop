<?php
$result = mysqli_query($conn, "SELECT * FROM settings LIMIT 1");
$setting = mysqli_fetch_assoc($result);
?>
<section class="s-content">

    <div class="row">
        <div class="column large-12">

            <article class="s-content__entry">

                <div class="s-content__media">
                    <img src="images/thumbs/contact/contact-1050.jpg"
                        srcset="images/thumbs/contact/contact-2100.jpg 2100w, 
                                        images/thumbs/contact/contact-1050.jpg 1050w, 
                                        images/thumbs/contact/contact-525.jpg 525w" sizes="(max-width: 2100px) 100vw, 2100px" alt="">
                </div> <!-- end s-content__media -->

                <div class="s-content__entry-header">
                    <h1 class="s-content__title"></h1>
                </div> <!-- end s-content__entry-header -->

                <div class="s-content__primary">

                    <div class="s-content__page-content">

                        <p class="lead">
                            <?= $setting['contact'] ?>
                        </p>

                      

                        <br>

                        <div class="row block-large-1-2 block-tab-full s-content__blocks">
                            <div class="column">
                                <h4>Where to Find Us</h4>
                                <p>
                                    <?= $setting['address'] ?>
                                </p>
                            </div>

                            <div class="column">
                                <h4>Contact Info</h4>
                                <p>
                                    <?= $setting['email'] ?><br>
                                    Phone: <?= $setting['phone'] ?>
                                </p>
                            </div>
                        </div> <!-- end s-content__blocks -->

                        <form name="cForm" id="cForm" class="s-content__form" method="post" action="includes/actions/contact.php?action=create">
                            <fieldset>

                                <div class="form-field">
                                    <input name="name" type="text" id="cName" class="h-full-width h-remove-bottom" placeholder="Your Name" required>
                                </div>

                                <div class="form-field">
                                    <input name="email" type="text" id="cEmail" class="h-full-width h-remove-bottom" placeholder="Your Email" required>
                                </div>

                                <div class="form-field">
                                    <input name="website" type="text" id="cWebsite" class="h-full-width h-remove-bottom" placeholder="Website" required>
                                </div>

                                <div class="message form-field">
                                    <textarea name="message" id="cMessage" class="h-full-width" placeholder="Your Message" required></textarea>
                                </div>

                                <br>
                                <button type="submit" class="submit btn btn--primary h-full-width">Submit</button>

                            </fieldset>
                        </form> <!-- end form -->

                    </div> <!-- end s-entry__page-content -->

                </div> <!-- end s-content__primary -->
            </article> <!-- end entry -->

        </div> <!-- end column -->
    </div> <!-- end row -->

</section>