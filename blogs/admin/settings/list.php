<?php
$result = mysqli_query($conn, "SELECT * FROM settings LIMIT 1");
$setting = mysqli_fetch_assoc($result);
?>
<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=settings">Setting</a> <span class="divider">/</span>
            </li>
            <li class="active">Page</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Setting Page</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="settings/action.php" class="form-horizontal">
                
                <div class="control-group">
                    <label class="control-label" for="typeahead">Email</label>
                    <div class="controls">
                        <input type="email" class="span6" name="email" value="<?= $setting['email'] ?>" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Phone</label>
                    <div class="controls">
                        <input type="number" class="span6" name="phone" value="<?= $setting['phone'] ?>" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Address</label>
                    <div class="controls">
                        <input type="text" class="span6" name="address" value="<?= $setting['address'] ?>" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Description</label>
                    <div class="controls">
                        <textarea rows="5" class="span6" name="description" required><?= $setting['description'] ?></textarea>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Contact</label>
                    <div class="controls">
                        <textarea id="summernote" name="contact"><?= $setting['contact'] ?></textarea>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead"><button type="submit" class="btn btn-primary" style="margin-top:10px;">Save</button></label>
                    <div class="controls">

                    </div>

                </div>


            </form>
        </div>
    </div>
</div>