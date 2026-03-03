<?php
session_start();
include_once __DIR__ . '/../src/bootstrap.php';

$product = null;
$productId = $_GET['id'] ?? null;

if ($productId) {
    $productQuery = $PDO->prepare("SELECT * FROM products WHERE id = :id");
    $productQuery->execute(['id' => $productId]);
    $product = $productQuery->fetch();

    if (!$product) {
        header("Location: products.php");
        exit();
    }

    if ($product['old_price'] > $product['price']) {
        $discountPercent = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100, 2);
        $product['discount_percent'] = $discountPercent;
    }
}


$isLoggedIn = isset($_SESSION['user_id']);
$addedToCart = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isLoggedIn) {
        header("Location: login1.php");
        exit();
    }

    $action = $_POST['action'] ?? null;
    $quantity = $_POST['quantity'] ?? 1;

    if ($productId && $product) {
        if ($action === 'add') {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }
            $addedToCart = true;
        }

        if ($action === 'buy') {
            $_SESSION['cart'][$productId] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity
            ];
            header("Location: checkout.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>

<head>
    <link rel="icon" href="img/logo.jpg" type="image/png">
    <title>Chi tiết sản phẩm</title>
    <link rel="stylesheet" href="css/style-2.css">
</head>

<body>
    <?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 d-flex justify-content-center">
                <img style="width: 350px; height: 400px; object-fit: cover;"
                    src="<?= isset($product['image']) ? htmlspecialchars($product['image']) : 'default-image.jpg'; ?>"
                    alt="<?= isset($product['name']) ? htmlspecialchars($product['name']) : 'Sản phẩm không xác định'; ?>"
                    class="img-fluid">
            </div>
            <div class="col-md-6">
                <h2 style="margin-bottom: 40px;" class="text-center"><?= isset($product['name']) ? htmlspecialchars($product['name']) : 'Tên sản phẩm không có'; ?></h2>
                <p style="margin-bottom: 40px;"><?= isset($product['description']) ? htmlspecialchars($product['description']) : 'Mô tả không có'; ?></p>
                <div class="price-label">
                    <?php if (isset($product['old_price']) && $product['old_price'] > $product['price']): ?>
                        <p class="original-price text-decoration-line-through">
                            <?= number_format($product['old_price']); ?>đ
                        </p>
                        <p class="special-price">
                            <span class="price"><?= number_format($product['price']); ?> đ</span>
                            <?php if (isset($product['discount_percent'])): ?>
                                <span style="color: black;background-color: white;" class="discount-percent text-danger">
                                    -<?= round($product['discount_percent'], 2); ?>%
                                </span>
                            <?php else: ?>
                                <span class="discount-percent">-0%</span>
                            <?php endif; ?>
                        </p>
                    <?php else: ?>
                        <p class="special-price">
                            <span class="price"><?= number_format($product['price']); ?> đ</span>
                        </p>
                    <?php endif; ?>
                </div>
                <div style="margin-top: 60px; display: flex; justify-content: center;" class="d-flex">
                    <div style="display: flex; justify-content: space-between; width: 100%; max-width: 300px;">
                        <form action="product-detail.php?id=<?= $product['id']; ?>" method="POST" class="add-to-cart-form mx-2">
                            <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                            <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm" style="font-size: 14px;">
                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                            </button>
                        </form>

                        <form action="product-detail.php?id=<?= $product['id']; ?>" method="POST" class="buy-now-form mx-2">
                            <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                            <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm" style="font-size: 14px;">
                                <i class="fas fa-bolt"></i> Mua ngay
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;
    </script>

    <script src="js/cart-effect.js"></script>
</body>

<?php include_once __DIR__ . '/../src/partials/footer.php'; ?>

</html>