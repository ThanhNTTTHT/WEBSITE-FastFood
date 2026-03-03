<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php'; 
require_once '../src/bootstrap.php';


use BurgerTTT\Cart;

// Kiểm tra trạng thái đăng nhập
$isLoggedIn = isset($_SESSION['user_id']);

// Khởi tạo Cart với kết nối PDO
$cart = new Cart($PDO);

// Hàm lấy sản phẩm từ cơ sở dữ liệu dựa trên danh mục 
function getProductsByCategory($pdo, $category)
{
    $query = "SELECT *, CASE WHEN old_price > price THEN (old_price - price) / old_price * 100 ELSE 0 END AS discount_percent FROM products WHERE category = :category";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':category', $category, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Lấy danh sách sản phẩm từ danh mục 
$DrinksProducts = getProductsByCategory($PDO, 2);
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>

<head>
    <link rel="icon" href="img/logo.jpg" type="image/png">
    <title>NƯỚC UỐNG</title>
    <link rel="stylesheet" href="css/style-2.css">
    <link rel="stylesheet" href="css/style_3.css">
    <link rel="stylesheet" href="css/style_4.css">
    <script src="js/cart-effect.js"></script>
</head>

<body>
    <?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>

    <div class="body" style="background-color: rgb(247, 247, 247); margin-top: 10px;">
        <div class="container-fluid" style="background-color: rgb(249, 237, 213); margin-top: 15px;">
            <div class="container row" style="width: 80%; margin: auto; gap: 20px;"> <!-- Thêm gap vào đây -->
                <div class="flash-sale col-12" style="margin: 20px 0;">
                    <div class="title-sp">NƯỚC UỐNG</div>
                </div>

                <!-- Danh sách sản phẩm -->
                <div class="row">
                    <?php if (!empty($DrinksProducts)): ?>
                        <?php foreach ($DrinksProducts as $product): ?>
                            <div id="item" class="col-md-2 col-sm-5 col-12 item d-flex flex-column">
                                <div class="img">
                                    <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>"
                                        class="img-fluid">
                                </div>
                                <div class="single-line-text">
                                    <a href="product-detail.php?id=<?= $product['id']; ?>"><?= htmlspecialchars($product['name']); ?></a>
                                </div>
                                <div style="margin-bottom: 10px;" class="price-label text-center">
                                    <?php if ($product['old_price'] > $product['price']): ?>
                                        <p class="original-price" style="text-decoration: line-through; color: gray;">
                                            <?= number_format($product['old_price']); ?> đ
                                        </p>
                                        <p class="special-price">
                                            <span class="price"><?= number_format($product['price']); ?> đ</span>
                                            <span class="discount-percent">-<?= round($product['discount_percent'], 2); ?>%</span>
                                        </p>
                                    <?php else: ?>
                                        <p class="special-price">
                                            <span class="price"><?= number_format($product['price']); ?> đ</span>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <!-- Thêm vào giỏ hàng và mua ngay -->
                                <div class="button-group mt-auto d-flex justify-content-center align-items-center"
                                    style="margin-bottom: 10px;">
                                    <form class="add-to-cart-form" onsubmit="handleAddToCart(event, <?= json_encode($isLoggedIn) ?>)">
                                        <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm mx-2" style="margin-bottom: 15px;">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </form>
                                    <form action="add_to_cart.php" method="POST" class="buy-now-form">
                                        <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm mx-2" style="margin-bottom: 15px;">
                                            <i class="fas fa-bolt"></i> Mua ngay
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col text-center">
                            <p>Không có sản phẩm nào!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;
    </script>
    <?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
</body>

</html>