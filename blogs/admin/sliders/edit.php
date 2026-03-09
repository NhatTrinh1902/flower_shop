<?php
$id = $_GET['id'] ?? 0;
$id = (int)$id;
$result = mysqli_query($conn, "SELECT * FROM sliders WHERE id = $id");
$slider = mysqli_fetch_assoc($result);
?>
<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=sliders">Slider</a> <span class="divider">/</span>
            </li>
            <li class="active">Edit</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Edit Slider</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <form method="post" action="sliders/action.php?action=update&id=<?= $slider['id'] ?>" class="form-horizontal" enctype="multipart/form-data">

                <div class="control-group">
                    <label class="control-label" for="typeahead">Name</label>
                    <div class="controls">
                        <input type="text" class="span6" name="name" value="<?= $slider['name'] ?>" required>
                    </div>
                </div>


                <div class="control-group">
                    <label class="control-label" for="typeahead">Category</label>
                    <div class="controls">
                        <select class="span6" name="category_id" required>
                            <option value="">--Select</option>
                            <?php
                            $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <option value="<?= $row['id'] ?>" <?= ($row['id'] == $slider['category_id']) ? 'selected' : '' ?>>
                                    <?= $row['name'] ?>
                                </option>

                            <?php
                            }
                            ?>

                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Image</label>
                    <div class="controls">
                        <input type="file" class="span6" name="image" accept="image/*" onchange="previewImage(event)">
                        <br>
                        <img id="preview" src="<?= '../'.$slider['image'] ?>" alt="Preview" style="display:block; margin-top:10px; max-height:300px;">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a class="btn" href="?page=sliders">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>