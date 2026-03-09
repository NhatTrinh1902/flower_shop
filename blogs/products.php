<?php
require 'config.php';

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sản phẩm</title>
</head>

<body>

    <h2>Danh sách sản phẩm</h2>

    <div style="display:flex; flex-wrap:wrap;">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div style="width:250px; border:1px solid #ccc; margin:10px; padding:10px;">
                <img src="<?= $row['image'] ?>" style="width:100%;height:200px;object-fit:cover;">
                <h3><?= $row['name'] ?></h3>
                <p><strong><?= number_format($row['price']) ?>đ</strong></p>
                <a href="add_to_cart.php?id=<?= $row['id'] ?>">Thêm vào giỏ</a>
            </div>
        <?php endwhile; ?>
    </div>

</body>

</html>