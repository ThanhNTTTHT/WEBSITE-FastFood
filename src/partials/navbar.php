<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}
require_once '../src/bootstrap.php'; 
require_once __DIR__ . '/../classes/upinfo.php';

$avatar = 'uploads/avatar.jpg';

// Calculate cart count based on unique product types
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

if (isset($_SESSION["login"]) && $_SESSION["login"] === true) {
    $info = new Info($PDO);
    $user_id = $_SESSION['user_id'];

    if ($info->loadByUserId($user_id) && !empty($info->avatar)) {
        $avatar = 'uploads/' . $info->avatar;
    }
}

?>

<head>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_3.css">
    <style>
        .navbar-brand {
            margin-top: 5px;
        }

        #logout-img {
            height: 50px;
            width: 50px;
            border-radius: 50%;
            margin-top: 2px;
        }

        #logout {
            margin-top: 7px;
            display: inline;
        }

        #logo {
            height: 50px;
            width: 50px;
            border-radius: 100%;
        }

        .burgerttt {
            font-family: 'Montserrat', sans-serif;
            font-size: 19px;
            color: #006400;
        }

        /* Kích thước nhỏ hơn 972px */
        @media (max-width: 972px) {
            #logo {
                height: 30px;
                width: 30px;
            }

            .burgerttt {
                font-size: 14px;
            }

            .navbar-brand {
                margin-top: 0px;
            }

            .nav-title,
            .btn,
            .form-control,
            .navbar-nav .nav-link {
                font-size: 13px;
            }

            .btn {
                padding: 2px;
                font-size: 13px;
                width: max-content;
            }

            #logout-img {
                height: 30px;
                width: 30px;
                border-radius: 50%;
                margin-top: 5px;
                margin-left: 5px;
            }

            .form-control {
                height: 28px;
            }

            #cart-icon {
                font-size: 15px;
                margin-top: 4px;
            }

            .badge {
                font-size: 8px;
            }

            #info {
                margin-bottom: 9px;
            }
        }

        @media (max-width: 768px) {
            #logo {
                height: 30px;
               
                width: 30px;
            }

            .burgerttt {
                font-size: 13px;
            }
            .navbar-brand {
                margin-top: -4px;
            }
            .nav-title,
            .btn,
            .form-control,
            .navbar-nav .nav-link {
                font-size: 11px;
            }

            .btn {
                padding: 2px;
                font-size: 10px;
                width: max-content;
                margin-bottom: 5px;
            }

            #logout-img {
                height: 25px;
                width: 25px;
                border-radius: 50%;
            }

            .form-control {
                height: 28px;
            }

            #cart-icon {
                font-size: 15px;
            }

            .badge {
                font-size: 8px;
            }
            #info {
                margin-bottom: 7px;
            }
        }

        /* Kích thước nhỏ hơn 768px */
        @media (max-width: 700px) {
            #logo {
                height: 20px;
                /* Tiếp tục giảm kích thước logo */
                width: 20px;
            }

            .burgerttt {
                font-size: 12px;
            }
            .navbar-brand {
                margin-top: -4px;
            }
            .nav-title,
            .btn,
            .form-control,
            .navbar-nav .nav-link {
                font-size: 10px;
            }

            .btn {
                padding: 2px;
                font-size: 10px;
                width: max-content;
            }

            #logout-img {
                height: 25px;
                width: 25px;
                border-radius: 50%;
            }

            .form-control {
                height: 28px;
            }

            #cart-icon {
                font-size: 15px;
            }

            .badge {
                font-size: 8px;
            }
        }

        @media (max-width: 576px) {
            #logo {
                height: 35px;
                width: 35px;
            }

            .burgerttt {
                font-size: 15px;
            }
            .navbar-brand {
                margin-top: 3px;
            }
            .nav-title,
            .btn,
            .form-control,
            .navbar-nav .nav-link {
                font-size: 10px;
            }

            .btn {
                padding: 2px;
                font-size: 10px;
                width: max-content;
            }

            #logout-img {
                height: 25px;
                width: 25px;
                border-radius: 50%;
            }

            .form-control {
                height: 28px;
            }

            #cart-icon {
                font-size: 15px;
            }

            .badge {
                font-size: 8px;
            }
        }
    </style>
</head>

<nav style="background-color: #e31837;" class="navbar navbar-expand-sm navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img id="logo" src="img/logo.jpg" alt="logo">
            <span class="BurgerTTT">
               3T Store
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a style="width: max-content;" class="nav-link" href="index.php">
                        <span class="nav-title" style="color: white; font-weight: 600;">Trang chủ</span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <span class="nav-title" style="color: white; font-weight: 600;">Sản phẩm</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="product-1.php">THỨC ĂN</a></li>
                        <li><a class="dropdown-item" href="product-2.php">NƯỚC UỐNG</a></li>
                        <li><a class="dropdown-item" href="product-3.php">TRÁNG MIỆNG</a></li>
                        <li><a class="dropdown-item" href="product-4.php">COMBO</a></li>
                        <li><a class="dropdown-item" href="product-5.php">MỲ Ý</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a style="width: max-content;" class="nav-link" href="about.php">
                        <span class="nav-title" style="color: white; font-weight: 600;">Giới thiệu</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="feedback.php">
                        <span class="nav-title" style="color: white; font-weight: 600;">Phản Hồi</span>
                    </a>
                </li>
            </ul>
            <form class="d-flex mx-auto" action="search.php" method="GET">
                <input name="keyword" class="form-control me-2" type="text" placeholder="Tìm kiếm..." aria-label="Tìm kiếm">
                <button type="submit" class="btn btn-light">
                    <i class="fas fa-search"></i>
                </button>
                <a href="javascript:void(0);" onclick="handleCartClick()" class="btn btn-light ms-2 position-relative">
                    <i class="fas fa-shopping-cart" id="cart-icon"></i>
                    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $cartCount; ?>
                    </span>
                </a>
            </form>

            <!-- Hiển thị Avatar hoặc Đăng nhập/Đăng ký -->
            <div id="info" class="d-flex justify-content-end p-2">
                <?php if (isset($_SESSION["login"]) && $_SESSION["login"] === true): ?>
                    <a href="info.php" style="margin-right: 10px;">
                        <img id="logout-img" src="<?php echo htmlspecialchars($avatar); ?>" alt="User Avatar">
                    </a>
                    <a href="info.php" style="margin-top: 7px;">
                        <button class="btn btn-outline-light me-2" type="button">
                            <?php echo htmlspecialchars($_SESSION["username"]); ?>
                        </button>
                    </a>
                    <form id="logout" method="post">
                        <button style="width: max-content;" class="btn btn-outline-light me-2" type="submit" name="logout">Đăng xuất</button>
                    </form>
                <?php else: ?>
                    <a href="login1.php">
                        <button class="btn btn-outline-light me-2" type="button">Đăng nhập</button>
                    </a>
                    <a href="login1.php">
                        <button class="btn btn-outline-light me-2" type="button">Đăng ký</button>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Modal Thông báo -->
<div class="modal fade" id="loginAlertModal" tabindex="-1" aria-labelledby="loginAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loginAlertModalLabel">Thông báo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Bạn cần đăng nhập để xem giỏ hàng của mình.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="redirectToLogin()">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    function handleCartClick() {
        <?php if (isset($_SESSION["login"]) && $_SESSION["login"] === true): ?>
            window.location.href = 'cart.php';
        <?php else: ?>
            // Kích hoạt modal nếu chưa đăng nhập
            let loginAlertModal = new bootstrap.Modal(document.getElementById('loginAlertModal'));
            loginAlertModal.show();
        <?php endif; ?>
    }

    function redirectToLogin() {
        window.location.href = 'login1.php';
    }
</script>