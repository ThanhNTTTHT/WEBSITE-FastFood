<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Note</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    /* Đặt nền thanh navbar và màu chữ */
.navbar {
    background-color: #007bff; /* Màu nền xanh nhạt */
    margin-bottom: 50px;
}

.navbar .navbar-brand {
    color: #ffffff; /* Màu chữ cho tiêu đề */
    font-weight: bold;
    font-size: 1.5rem;
}

.navbar .navbar-brand:hover {
    color: #f8f9fa;
}

/* Căn chỉnh và tạo style cho các liên kết trong navbar */
.navbar-nav .nav-link {
    color: #f8f9fa; /* Màu chữ trắng nhạt cho các liên kết */
    font-weight: 500;
    padding: 0.8rem 1rem;
}

.navbar-nav .nav-link:hover {
    color: #d1e7dd; /* Màu chữ xanh nhạt khi hover */
    background-color: orange; /* Màu nền xanh đậm khi hover */
    border-radius: 5px;
}

/* Khoảng cách giữa các mục */
.navbar-nav .nav-item {
    margin-left: 5px;
    margin-right: 5px;
}

.navbar-toggler {
    border: none; 
}


@media (max-width: 992px) {
    .navbar-collapse {
        background-color: orange;
        padding: 1rem;
    }

    .navbar-nav .nav-link {
        color: #f8f9fa;
        padding: 0.5rem 1rem;
    }

    .navbar-nav .nav-link:hover {
        color: #d1e7dd;
        background-color: transparent;
    }
}

</style>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php" style="color: red;">Trang Quản Lý</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="yourusers.php">Thông tin người dùng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="addproduct.php">Thêm sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="product.php">Sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="account.php">Tài khoản</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="orders.php">Đơn hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="feedbackuser.php">Phản Hồi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.min.js"></script>
</body>
</html>
