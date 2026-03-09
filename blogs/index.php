<!DOCTYPE html>
<html class="no-js" lang="en">

<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <title>Flower</title>
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- mobile specific metas
    ================================================== -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS
    ================================================== -->
    <link rel="stylesheet" href="assets/front-end/css/vendor.css">
    <link rel="stylesheet" href="assets/front-end/css/styles.css">

    <!-- script
    ================================================== -->
    <script src="assets/front-end/js/modernizr.js"></script>
    <script defer src="assets/front-end/js/fontawesome/all.min.js"></script>

    <!-- favicons
    ================================================== -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/front-end/images/favicon-32x32.png">
    <!-- <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest"> -->
    
<style>
    .thumb-link img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .page-active {
        pointer-events: none;
    }
</style>

<body id="top">
    <div id="preloader">
        <div id="loader"></div>
    </div>
    <?php
    include './config.php';
    include './includes/header.php';
    $page = $_GET['page'] ?? 'home';

    $pages = [
        'about'    => 'about.php',
        'contact'  => 'contact.php',
        'category' => 'category.php',
        'search' => 'search.php',
        'detail'   => 'detail.php',
        'home'     => 'home.php',
    ];
    $includeFile = $pages[$page] ?? 'home.php';
    include "./includes/{$includeFile}";
    include './includes/footer.php';
    ?>
    <!-- Java Script
    ================================================== -->
    <script src="assets/front-end/js/jquery-3.5.0.min.js"></script>
    <script src="assets/front-end/js/plugins.js"></script>
    <script src="assets/front-end/js/main.js"></script>


</body>

</html>