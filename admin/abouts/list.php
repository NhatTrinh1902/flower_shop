<?php
$result = mysqli_query($conn, "SELECT * FROM abouts LIMIT 1");
$about = mysqli_fetch_assoc($result);
?>
<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=abouts">About</a> <span class="divider">/</span>
            </li>
            <li class="active">Setting</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">About Setting</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="abouts/action.php" class="form-horizontal">
                <div class="control-group">
                    <label class="control-label" for="typeahead">Content</label>
                    <textarea id="summernote" name="content"><?= $about['content'] ?></textarea>
                    <button type="submit" class="btn btn-primary" style="margin-top:10px;">Save</button>
                </div>

            </form>
        </div>
    </div>
</div>