<?php
$id = $_GET['id'] ?? 0;
$id = (int)$id;
$result = mysqli_query($conn, "SELECT * FROM contacts WHERE id = $id");
$contact = mysqli_fetch_assoc($result);
?>
<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=contacts">Contact</a> <span class="divider">/</span>
            </li>
            <li class="active">Edit</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Edit Contact</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="contacts/action.php?action=update&id=<?= $contact['id'] ?>" class="form-horizontal">

                <div class="control-group">
                    <label class="control-label" for="typeahead">Name</label>
                    <div class="controls">
                        <input type="text" class="span6" name="name" value="<?= $contact['name'] ?>" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Email</label>
                    <div class="controls">
                        <input type="email" class="span6" name="email" value="<?= $contact['email'] ?>" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Website</label>
                    <div class="controls">
                        <input type="text" class="span6" name="website" value="<?= $contact['website'] ?>" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Message</label>
                    <div class="controls">
                        <textarea rows="5" class="span6" name="message" required><?= $contact['message'] ?></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a class="btn" href="?page=contacts">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>