<div class="navbar">
    <div class="navbar-inner">
        <ul class="breadcrumb">
            <i class="icon-chevron-left hide-sidebar"><a href='#' title="Hide Sidebar" rel='tooltip'>&nbsp;</a></i>
            <i class="icon-chevron-right show-sidebar" style="display:none;"><a href='#' title="Show Sidebar" rel='tooltip'>&nbsp;</a></i>
            <li>
                <a href="?page=contacts">Contact</a> <span class="divider">/</span>
            </li>
            <li class="active">List</li>
        </ul>
    </div>
</div>
<div class="block">
    <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Contacts List</div>
    </div>
    <div class="block-content collapse in">
        <div class="span12">
            <div class="table-toolbar">
                <div class="btn-group">
                    <a href="?page=contacts-create"><button class="btn btn-success">Add <i class="icon-plus icon-white"></i></button></a>
                </div>

            </div>

            <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example2">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Website</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM contacts ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $createdDate = date('d-m-Y', strtotime($row['created_at']));
                    ?>
                        <tr class='odd gradeX'>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['website'] ?></td>
                            <td><?= $createdDate ?></td>
                            <td class='center'>
                                <div>
                                    <a href='?page=contacts-edit&id=<?= $row['id'] ?>'><button class='btn btn-info'>Edit</button></a>
                                    <a href='contacts/action.php?action=delete&id=<?= $row['id'] ?>' onclick='return confirm("Confirm delete?")'><button class='btn btn-danger'>Delete</button></a>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>



                </tbody>
            </table>
        </div>
    </div>
</div>