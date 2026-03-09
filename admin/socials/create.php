<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=socials">Social</a> <span class="divider">/</span>
            </li>
            <li class="active">Create</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Create Social</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="socials/action.php?action=create" class="form-horizontal" enctype="multipart/form-data">
                <div class="control-group">
                    <label class="control-label" for="typeahead">Name</label>
                    <div class="controls">
                        <input type="text" class="span6" name="name" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Url</label>
                    <div class="controls">
                        <input type="text" class="span6" name="url" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Image</label>
                    <div class="controls">
                        <input type="file" class="span6" name="image" required accept="image/*" onchange="previewImage(event)">
                        <br>
                        <img id="preview" src="#" alt="Preview" style="display:none; margin-top:10px; max-height:50px;">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a class="btn" href="?page=socials">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>