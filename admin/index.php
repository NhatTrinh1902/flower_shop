<?php
// 1. Khắc phục lỗi: Chỉ gọi session_start() nếu chưa có session nào hoạt động.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bao gồm tệp cấu hình
include '../config.php';

// Kiểm tra phiên đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Lấy tham số 'page' hiện tại, mặc định là 'dashboard'
$currentPage = $_GET['page'] ?? 'dashboard';

// Định nghĩa các tuyến (routes) cho nội dung chính
$routes = [
    'users' => './users/list.php',
    'users-create' => './users/create.php',
    'users-edit' => './users/edit.php',
    'categories' => './categories/list.php',
    'categories-create' => './categories/create.php',
    'categories-edit' => './categories/edit.php',
    'contacts' => './contacts/list.php',
    'contacts-create' => './contacts/create.php', 
    'contacts-edit' => './contacts/edit.php',
    'subscribers' => './subscribers/list.php',
    'subscribers-create' => './subscribers/create.php',
    'subscribers-edit' => './subscribers/edit.php',
    'socials' => './socials/list.php',
    'socials-create' => './socials/create.php',
    'socials-edit' => './socials/edit.php',
    'sliders' => './sliders/list.php',
    'sliders-create' => './sliders/create.php',
    'sliders-edit' => './sliders/edit.php',
    'posts' => './posts/list.php',
    'posts-create' => './posts/create.php',
    'posts-edit' => './posts/edit.php',
    'abouts' => './abouts/list.php',
    'settings' => './settings/list.php',
    'mail' => './mail/list.php',
    'dashboard' => './dashboard/index.php',
];

// Định nghĩa dữ liệu menu sidebar
$menus = [
    ['page' => 'dashboard',     'label' => 'Trang chủ',         'link' => 'index.php'],
    ['page' => 'categories',    'label' => 'Danh mục sản phẩm'],
    ['page' => 'posts',         'label' => 'Sản Phẩm'],
    ['page' => 'users',         'label' => 'Người dùng'],
    ['page' => 'sliders',       'label' => 'Slider ảnh'],
    ['page' => 'socials',       'label' => 'Mạng xã hội'],
    ['page' => 'contacts',      'label' => 'Liên hệ'],
    ['page' => 'subscribers',   'label' => 'Người theo dõi'],
    ['page' => 'abouts',        'label' => 'Giới thiệu'],
    ['page' => 'settings',      'label' => 'Cài đặt'],
    ['page' => 'mail',          'label' => 'Hộp thư'],
];

// Xác định tệp nội dung cần tải (Kiểm tra nếu tuyến tồn tại, nếu không thì tải dashboard)
$contentFile = $routes[$currentPage] ?? './dashboard/index.php';

?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link href="../assets/admin/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/admin/bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link href="../assets/admin/bootstrap/css/styles.css" rel="stylesheet">
    <link href="../assets/admin/bootstrap/css/DT_bootstrap.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">
    <link href="../assets/admin/bootstrap/css/uniform.default.css" rel="stylesheet">


    <style>
        /* CSS cho EasyPieChart */
        .easyPieChart {
            position: relative;
            text-align: center;
        }

        .easyPieChart canvas {
            position: absolute;
            top: 0;
            left: 0;
        }

        /* Loại bỏ outline cho input/select khi focus */
        input,
        select {
            outline: none !important;
        }

        /* ================================================= */
        /* QUY TẮC CSS TÙY CHỈNH ĐỂ LÀM SÁNG GIAO DIỆN ĐÃ BỊ XÓA */
        /* ================================================= */

    </style>
    <script src="../assets/admin/bootstrap/js/modernizr-2.6.2-respond-1.1.0.min.js"></script>
</head>

<body>
    <?php include './header.php'; ?>
    <div class="container-fluid">
        <div class="row-fluid">
            <div class="span3" id="sidebar">
                <ul class="nav nav-list bs-docs-sidenav nav-collapse collapse">
                    <?php foreach ($menus as $menu):
                        // Kiểm tra nếu trang hiện tại BẮT ĐẦU bằng tên page trong menu (ví dụ: 'users' khớp với 'users-create')
                        $isActive = (strpos($currentPage, $menu['page']) === 0) ? 'active' : '';
                        $link = $menu['link'] ?? "?page={$menu['page']}";
                    ?>
                        <li class="<?= $isActive ?>">
                            <a href="<?= $link ?>"><i class="icon-chevron-right"></i> <?= $menu['label'] ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="span9" id="content">
                <div class="row-fluid">
                    <?php
                    // Bao gồm tệp nội dung được định tuyến
                    include $contentFile;
                    ?>
                </div>
            </div>
            </div>
        </div>

    <script src="../assets/admin/bootstrap/js/jquery-1.9.1.js"></script>
    <script src="../assets/admin/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/admin/bootstrap/js/jquery.uniform.min.js"></script>
    <script src="../assets/admin/bootstrap/js/jquery.dataTables.min.js"></script>
    <script src="../assets/admin/bootstrap/js/scripts.js"></script>
    <script src="../assets/admin/bootstrap/js/DT_bootstrap.js"></script>
    <script src="../assets/admin/bootstrap/js/jquery.easy-pie-chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>
    
    <script>
        $(function() {
            // Khởi tạo Easy Pie Chart
            $('.chart').easyPieChart({
                animate: 1000
            });
        });
        $(document).ready(function() {
            // Khởi tạo Summernote Lite
            $('#summernote').summernote({
                height: 600 // Chiều cao (tính bằng pixel)
            });
        });
        
        // Hàm xem trước ảnh
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.style.display = 'block';
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</body>

</html>