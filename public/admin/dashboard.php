<?php
$pages = [
    'addproduct.php' => 'Thêm sản phẩm',
    'feedbackuser.php' => 'Xem phản hồi của người dùng',
    'orders.php' => 'Danh sách đơn hàng',
    'account.php' => 'Tài khoản đăng ký',
    'yourusers.php' => 'Thông tin người dùng',
    'product.php' => 'Danh sách sản phẩm'
];
?>
<?php
session_start();

// Kiểm tra quyền admin trước khi cho phép truy cập
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // Nếu không phải admin, chuyển hướng về trang đăng nhập
    header("Location: login1.php");
    exit();
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include_once __DIR__ . '\nav.php'; ?>

            <!-- Main Content -->
            <main>
                <div class="row">
                    <?php foreach ($pages as $page => $title): ?>
                        <div class="col-md-4 mb-4">
                        <?php endforeach; ?>
                    </div>

            </main>
        </div>
    </div>
</body>

<a href="../index.php" class="exit">
    Quay về trang chủ
</a>
<style>
    .exit {
        position: fixed;
        top: 5px;
        right: 20px;
        padding: 10px 20px;
        background-color: #FFA500;
        color: #000;
        border: 1px solid #ccc;
        border-radius: 5px;
        text-decoration: none;
        /* Loại bỏ gạch chân */
        z-index: 1000;
    }

    .exit:hover {
        background-color: #ddd;
    }


</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>
