<?php
$id = $_GET['id'] ?? 0;
$id = (int)$id;
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id = $id");
$post = mysqli_fetch_assoc($result);
?>

<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=posts">Sản phẩm</a> <span class="divider">/</span>
            </li>
            <li class="active">Edit</li>
        </ul>
    </div>
</div>

<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Edit Sản Phẩm</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="posts/action.php?action=update&id=<?= $post['id'] ?>" class="form-horizontal" enctype="multipart/form-data">

                <div class="control-group">
                    <label class="control-label">Name</label>
                    <div class="controls">
                        <input type="text" class="span6" name="name" value="<?= $post['name'] ?>" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Description</label>
                    <div class="controls">
                        <input type="text" class="span6" name="title" value="<?= $post['title'] ?>" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Author</label>
                    <div class="controls">
                        <input type="text" class="span6" name="author" value="<?= $post['author'] ?>" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Price</label>
                    <div class="controls">
                        <input type="number" class="span6" name="price" value="<?= $post['price'] ?>" step="1000" min="0" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Category</label>
                    <div class="controls">
                        <select class="span6" name="category_id" required>
                            <option value="">--Select--</option>
                            <?php
                            $categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                            while ($row = mysqli_fetch_assoc($categories)) {
                                $selected = ($row['id'] == $post['category_id']) ? 'selected' : '';
                                echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Content</label>
                    <div class="controls">
                        <textarea id="summernote" name="content"><?= $post['content'] ?></textarea>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Image</label>
                    <div class="controls">
                        <input type="file" class="span6" name="image" accept="image/*" onchange="previewImage(event)">
                        <br>
                        <img id="preview" src="<?= '../' . $post['image'] ?>" alt="Preview" style="display:block; margin-top:10px; max-height:300px;">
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
    }
}

// Summernote
$(document).ready(function() {
    $('#summernote').summernote({
        height: 300
    });
});
</script>
