<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=posts">Blog</a> <span class="divider">/</span>
            </li>
            <li class="active">Create</li>
        </ul>
    </div>
</div>

<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Create Blog</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="posts/action.php?action=create" class="form-horizontal" enctype="multipart/form-data">
                
                <div class="control-group">
                    <label class="control-label">Name</label>
                    <div class="controls">
                        <input type="text" class="span6" name="name" required>
                    </div>
                </div>
                
                <div class="control-group">
                    <label class="control-label">Description</label>
                    <div class="controls">
                        <input type="text" class="span6" name="title" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Author</label>
                    <div class="controls">
                        <input type="text" class="span6" name="author" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Price</label>
                    <div class="controls">
                        <input type="number" class="span6" name="price" step="1000" min="0" value="0" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Category</label>
                    <div class="controls">
                        <select class="span6" name="category_id" required>
                            <option value="">--Select--</option>
                            <?php
                            $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='{$row['id']}'>{$row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Content</label>
                    <div class="controls">
                        <textarea id="summernote" name="content"></textarea>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Image</label>
                    <div class="controls">
                        <input type="file" class="span6" name="image" required accept="image/*" onchange="previewImage(event)">
                        <br>
                        <img id="preview" src="#" alt="Preview" style="display:none; margin-top:10px; max-height:300px;">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a class="btn" href="?page=posts">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

// Summernote initialization
$(document).ready(function() {
    $('#summernote').summernote({
        height: 300
    });
});
</script>
