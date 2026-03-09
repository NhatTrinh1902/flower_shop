<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=posts">Sản Phẩm</a> <span class="divider">/</span>
            </li>
            <li class="active">Danh sách</li>
        </ul>
    </div>
</div>

<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Danh sách sản phẩm</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <div class="table-toolbar">
                <div class="btn-group">
                    <a href="?page=posts-create"><button class="btn btn-success">Add <i class="icon-plus icon-white"></i></button></a>
                </div>
            </div>

            <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example2">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Author</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $priceFormatted = number_format($row['price'], 0, ',', '.') . ' VNĐ';
                    ?>
                        <tr class='odd gradeX'>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['author']) ?></td>
                            <td><?= $priceFormatted ?></td>
                            <td><img src="<?= '../'. $row['image'] ?>" height="80" width="80"></td>
                            <td class='center'>
                                <a href='?page=posts-edit&id=<?= $row['id'] ?>'><button class='btn btn-info'>Edit</button></a>
                                <a href='posts/action.php?action=delete&id=<?= $row['id'] ?>' onclick='return confirm("Confirm delete?")'><button class='btn btn-danger'>Delete</button></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
