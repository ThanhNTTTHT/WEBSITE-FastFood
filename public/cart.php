<?php
session_start();// Khởi tạo session để theo dõi trạng thái người dùng

// Bao gồm tệp autoload của Composer để tự động tải các lớp cần thiết
require_once __DIR__ . '/../vendor/autoload.php'; 

// Bao gồm tệp bootstrap cho cấu hình kết nối PDO với cơ sở dữ liệu
require_once __DIR__ . '/../src/bootstrap.php'; 

// Sử dụng lớp Cart từ BurgerTTT
use BurgerTTT\Cart;

// Kiểm tra nếu người dùng muốn đăng xuất
if (isset($_POST['logout'])) {
    // Xóa tất cả dữ liệu session và hủy phiên làm việc
    session_unset();
    session_destroy();
    // Chuyển hướng người dùng về trang chủ sau khi đăng xuất
    header("Location: index.php");
    exit();
}

// Kiểm tra trạng thái đăng nhập của người dùng
$isLoggedIn = isset($_SESSION['user_id']);

// Tạo đối tượng Cart để quản lý giỏ hàng
$cart = new Cart($PDO);

// Xử lý yêu cầu POST cho các hành động của giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['logout'])) {
    // Lấy ID sản phẩm và hành động từ form
    $productId = $_POST['product_id'] ?? null;
    $action = $_POST['action'] ?? null;

    // Kiểm tra nếu có sản phẩm và hành động, thực hiện các thao tác tương ứng
    if ($productId && $action) {
        switch ($action) {
            case 'add':
                $cart->add($productId);  // Thêm sản phẩm vào giỏ hàng
                break;
            case 'increase':
                $cart->increase($productId);  // Tăng số lượng sản phẩm trong giỏ
                break;
            case 'decrease':
                $cart->decrease($productId);  // Giảm số lượng sản phẩm trong giỏ
                break;
            case 'remove':
                $cart->remove($productId);  // Xóa sản phẩm khỏi giỏ
                break;
        }
    }
    // Chuyển hướng lại trang giỏ hàng sau khi thao tác
    header("Location: cart.php");
    exit;
}

// Lấy các sản phẩm trong giỏ và tính tổng số tiền
$items = $cart->getItems();
$total = $cart->calculateTotal();

// Đếm số mặt hàng duy nhất trong giỏ để hiển thị
$uniqueItemCount = count($items);

?>

<!DOCTYPE html>
<html lang="en">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>
<head>
  <link rel="icon" href="img/logo.jpg" type="image/png">
  <title>Giỏ hàng</title>
  <!-- Liên kết đến tệp CSS cho giao diện giỏ hàng -->
  <link rel="stylesheet" href="css/style-2.css">
</head>

<body>
    <!-- Bao gồm thanh điều hướng của trang -->
    <?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>

    <section class="gradient-custom">
        <div class="container py-5">
            <div class="row d-flex justify-content-center my-4">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header py-3">
                            <!-- Tiêu đề giỏ hàng với số lượng mặt hàng -->
                            <h5 class="mb-0">Giỏ hàng - <?php echo $uniqueItemCount; ?> món</h5>
                        </div>
                        <div class="card-body">
                            <!-- Kiểm tra nếu giỏ hàng có sản phẩm -->
                            <?php if (!empty($items)): ?>
                                <!-- Lặp qua các sản phẩm trong giỏ hàng -->
                                <?php foreach ($items as $productId => $product): ?>
                                    <div class="row mb-4">
                                        <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                                            <!-- Hiển thị hình ảnh sản phẩm -->
                                            <img src="<?php echo htmlspecialchars($product['image']); ?>" class="w-100" alt="<?php echo htmlspecialchars($product['name']); ?>" />
                                        </div>
                                        <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                                            <!-- Thông tin sản phẩm -->
                                            <p><strong><?php echo htmlspecialchars($product['name']); ?></strong></p>
                                            <p>Giá: <?php echo number_format($product['price'], 0, ',', '.'); ?> đ</p>
                                            <!-- Form xóa sản phẩm khỏi giỏ hàng -->
                                            <form action="cart.php" method="POST" class="d-inline">
                                                <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                                <button type="submit" name="action" value="remove" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Xóa
                                                </button>
                                            </form>
                                        </div>
                                        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                                            <div class="d-flex mb-4">
                                                <!-- Form điều chỉnh số lượng sản phẩm trong giỏ -->
                                                <form action="cart.php" method="POST" class="d-flex">
                                                    <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                                    <button type="submit" name="action" value="decrease" class="btn btn-primary px-3 me-2">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" min="1" class="form-control" style="width: 60px;" readonly />
                                                    <button type="submit" name="action" value="increase" class="btn btn-primary px-3 ms-2">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            <!-- Hiển thị tổng giá trị của sản phẩm -->
                                            <p class="text-start text-md-center">
                                                <strong><?php echo number_format($product['price'] * $product['quantity'], 0, ',', '.'); ?> đ</strong>
                                            </p>
                                        </div>
                                    </div>
                                    <hr class="my-4" />
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>Giỏ hàng của bạn trống.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header py-3">
                            <!-- Tiêu đề phần hóa đơn -->
                            <h5 class="mb-0">HÓA ĐƠN</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <!-- Hiển thị giá sản phẩm -->
                                <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                                    Giá sản phẩm
                                    <span><?php echo number_format($total, 0, ',', '.'); ?> đ</span>
                                </li>
                                <!-- Hiển thị phí vận chuyển (hiện tại là 0 đ) -->
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    Shipping
                                    <span>0 đ</span>
                                </li>
                                <!-- Tổng cộng của đơn hàng -->
                                <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                                    <div><strong>Tổng cộng</strong></div>
                                    <span><strong><?php echo number_format($total, 0, ',', '.'); ?> đ</strong></span>
                                </li>
                            </ul>

                            <!-- Form thanh toán -->
                            <form action="checkout.php" method="POST">
                                <button type="submit" class="btn btn-primary btn-lg btn-block">Thanh toán</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bao gồm phần footer của trang -->
    <?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
</body>

</html>
