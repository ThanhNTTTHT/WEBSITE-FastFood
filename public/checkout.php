<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Vui lòng đăng nhập để tiếp tục thanh toán.";
    header("Location: login1.php");
    exit();
}

// Kiểm tra giỏ hàng
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])):
    $total = 0; 
    include_once __DIR__ . '/../src/partials/header.php';
?>
<head>
    <link rel="icon" href="img/logo.jpg" type="image/png">
    <title>ĐẶT HÀNG</title>
</head>
<section class="h-custom" style="background-color: #eee;">
    <div class="container h-100 py-5">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col">
                <div class="card shopping-cart" style="border-radius: 15px;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6 px-5 py-4">
                                <h3 class="mb-5 pt-2 text-center fw-bold text-uppercase">HÓA ĐƠN CỦA BẠN</h3>

                                <?php
                                // Hiển thị giỏ hàng
                                foreach ($_SESSION['cart'] as $product_id => $product):
                                    $total += $product['price'] * $product['quantity'];
                                ?>
                                    <div class="row mb-5">
                                        <div class="col-12 col-md-4 mb-3 mb-md-0">
                                            <img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" style="width: 100%;" alt="Product image">
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <div class="d-flex justify-content-between mb-3">
                                                <h5 class="text-primary"><?php echo htmlspecialchars($product['name']); ?></h5>
                                                <a href="remove_from_cart.php?product_id=<?php echo $product_id; ?>" class="text-danger">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            </div>
                                            <p class="fw-bold mb-0 me-5 pe-3"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</p>
                                            <input class="quantity fw-bold bg-body-tertiary text-body" min="1" name="quantity" value="<?php echo $product['quantity']; ?>" type="number" readonly>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <hr class="mb-4" style="height: 2px; background-color: #1266f1; opacity: 1;">
                                <div class="d-flex justify-content-between px-4">
                                    <h5 class="fw-bold">Tổng:</h5>
                                    <h5 class="fw-bold"><?php echo number_format($total, 0, ',', '.'); ?> đ</h5>
                                </div>
                            </div>
                            <div class="col-lg-6 px-5 py-4">
                                <h3 class="mb-5 pt-2 text-center fw-bold text-uppercase">THANH TOÁN</h3>
                                <form action="process_checkout.php" method="POST" class="mb-5">
                                    <!-- Họ và tên -->
                                    <div class="form-outline mb-5">
                                        <label class="form-label" for="customerName">Họ và tên</label>
                                        <input type="text" id="customerName" name="customer_name" class="form-control form-control-lg" placeholder="Tên của bạn" minlength="3" maxlength="100" required/>
                                    </div>
                                    <!-- Số điện thoại -->
                                    <div class="form-outline mb-5">
                                        <label class="form-label" for="customerPhone">Số điện thoại</label>
                                        <input type="tel" id="customerPhone" name="customer_phone" class="form-control form-control-lg" placeholder="Số điện thoại" pattern="^\+?\d{10,15}$" required />
                                    </div>
                                    <!-- Địa chỉ -->
                                    <div class="form-outline mb-5">
                                        <label class="form-label" for="customerAddress">Địa chỉ</label>
                                        <input type="text" id="customerAddress" name="customer_address" class="form-control form-control-lg" placeholder="Địa chỉ" minlength="3" maxlength="100" required/>
                                    </div>
                                    <div class="form-outline mb-5">
                                        <input type="checkbox" required> Thanh toán khi nhận hàng
                                    </div>
                                    <!-- Nút mua ngay -->
                                    <button type="submit" class="btn btn-primary btn-block btn-lg">Mua ngay</button>
                                </form>
                                <h5 class="fw-bold mb-5 text-center">
                                    <a href="index.php"><i class="fas fa-angle-left me-2"></i>Tiếp tục mua hàng</a>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
else:
    // Giỏ hàng trống
?>
<div class="text-center mt-5">
    <p class="text-danger">Giỏ hàng của bạn hiện tại không có sản phẩm. Vui lòng thêm sản phẩm vào giỏ hàng để tiếp tục thanh toán.</p>
    <a href="index.php" class="btn btn-primary">Quay lại trang chủ</a>
</div>
<?php
endif;
