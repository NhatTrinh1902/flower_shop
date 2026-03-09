<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=users">User</a> <span class="divider">/</span>
            </li>
            <li class="active">Create</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Create User</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="users/action.php?action=create" class="form-horizontal">

                <div class="control-group">
                    <label class="control-label" for="typeahead">Name</label>
                    <div class="controls">
                        <input type="text" class="span6" name="name" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Email</label>
                    <div class="controls">
                        <input type="email" class="span6" name="email" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="typeahead">Password</label>
                    <div class="controls">
                        <input type="password" class="span6" name="password" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a class="btn" href="?page=users">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>