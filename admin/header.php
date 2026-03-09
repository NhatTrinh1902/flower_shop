<div class="navbar navbar-fixed-top">
    
    <div class="navbar-inner">
        <div class="container-fluid">
            <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </a>
            <a class="brand" href="#">Flower</a>
            <div class="nav-collapse collapse">
                <ul class="nav pull-right">
                    <li class="dropdown">
                        <a href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"> <i class="icon-user"></i>
                            <?= $_SESSION['user']['name'] ?>
                            <i class="caret"></i>

                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a tabindex="-1" href="?page=users-edit&id=<?= $_SESSION['user']['id'] ?>">Profile</a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a tabindex="-1" href="login.php?logout=true">Logout</a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="nav">
                    <li class="<?= !isset($_GET['page']) ? 'active' : '' ?>">
                        <a href="index.php">Trang chủ</a>
                    </li>
                    <li class="dropdown">
                        <a href="#" data-toggle="dropdown" class="dropdown-toggle">Danh mục <b class="caret"></b>

                        </a>
                        <ul class="dropdown-menu" id="menu1">
                            
                            <li>
                                <a href="?page=settings">Thông tin cửa hàng</a>
                            </li>
                           
                            <li>
                                <a href="?page=abouts">Sản phẩm </a>
                            </li>
                            <li>
                                <a href="?page=socials">Đường link liên hệ đặt hàng</a>
                            </li>
                            
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" role="button" class="dropdown-toggle" data-toggle="dropdown">Sản phẩm <i class="caret"></i>

                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a tabindex="-1" href="?page=categories">Danh sách sản phẩm hoa </a>
                            </li>
                            <li>
                                <a tabindex="-1" href="?page=posts">Thêm hoa </a>
                            </li>
                            <li>
                                <a tabindex="-1" href="?page=contacts">Địa chỉ</a>
                            </li>
                            <li>
                                <a tabindex="-1" href="?page=sliders">Trang chủ </a>
                            </li>
                           

                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" role="button" class="dropdown-toggle" data-toggle="dropdown">Liên hệ<i class="caret"></i>

                        </a>
                        <ul class="dropdown-menu">
                            <li >
                                <a tabindex="-1" href="?page=users">Người dùng</a>
                            </li>

                            <li>
                                <a tabindex="-1" href="?page=users-create">Thêm người dùng</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <!--/.nav-collapse -->
        </div>
    </div>
</div>