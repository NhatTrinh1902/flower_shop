<?php

?>
<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=mail">Mail</a> <span class="divider">/</span>
            </li>
            <li class="active">Setting</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Setting Mail</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="mail/action.php" class="form-horizontal">
                <?php if (isset($_SESSION['email'])): ?>
                    <div class="control-group">
                        <div class="controls">
                            <div class="alert alert-success text-center" style="margin-top:20px;width:44%;">
                                <?= $_SESSION['email'] ?>
                            </div>
                        </div>
                    </div>
                    <?php unset($_SESSION['email']);
                    ?>
                <?php endif; ?>

                <div class="control-group">
                    <label class="control-label" for="typeahead">Subscriber</label>
                    <div class="controls">
                        <select class="span6" name="email" required>
                            <option value="">--Choose mail--</option>
                            <?php
                            $result = mysqli_query($conn, "SELECT * FROM subscribers ORDER BY id DESC");
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <option value="<?= $row['email'] ?>"><?= $row['email'] ?></option>
                            <?php
                            }
                            ?>

                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="typeahead">Title</label>
                    <div class="controls">
                        <input type="text" class="span6" name="subject" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Message</label>
                    <div class="controls">
                        <textarea rows="5" class="span6" name="body" required></textarea>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead"><button type="submit" class="btn btn-primary" style="margin-top:10px;">Send</button></label>
                    <div class="controls">

                    </div>

                </div>


            </form>
        </div>
    </div>
</div>