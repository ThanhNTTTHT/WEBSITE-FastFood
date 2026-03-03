<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php'; 
require_once '../src/bootstrap.php';

$isLoggedIn = isset($_SESSION['user_id']);

use BurgerTTT\Cart;

// Khởi tạo Cart với kết nối PDO
$cart = new Cart($PDO);

// Truy vấn lấy sản phẩm
function getProducts($pdo, $status, $category = null, $limit = null)
{
  $query = "SELECT *, CASE WHEN old_price > price THEN (old_price - price) / old_price * 100 ELSE 0 END AS discount_percent FROM products WHERE status = :status";
  if ($category !== null) $query .= " AND category = :category";
  if ($limit !== null) $query .= " LIMIT :limit";

  $stmt = $pdo->prepare($query);
  $stmt->bindValue(':status', $status);
  if ($category !== null) $stmt->bindValue(':category', $category, PDO::PARAM_INT);
  if ($limit !== null) $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);

  $stmt->execute();
  return $stmt->fetchAll();
}

// Lấy danh sách sản phẩm
$flashSaleProducts = getProducts($PDO, 'discount', null, 5);
$FoodsProducts = getProducts($PDO, 'active', 1, 5);
$DrinksProducts = getProducts($PDO, 'active', 2, 5);
$DessertProducts = getProducts($PDO, 'active', 3, 5);
$ComboProducts = getProducts($PDO, 'active', 4, 5);
$SpaghettiProducts = getProducts($PDO, 'active', 5, 5);
if (isset($_POST['logout'])) {
  session_unset();
  session_destroy();
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>
<head>
  <link rel="icon" href="../img/logo.jpg" type="image/png">
  <title>Trang chủ</title>
  <link rel="stylesheet" href="css/style-2.css">
  <link rel="stylesheet" href="css/style_3.css">
  <link rel="stylesheet" href="css/style_5.css">
</head>

<body>
  <?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>

  <!-- Carousel Section -->
  <div id="demo" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="img/sale-1.jpg" alt="Sale" class="d-block w-100 img-sale">
      </div>
      <div class="carousel-item">
        <img src="img/Sale-2.png" alt="Sale" class="d-block w-100 img-sale">
      </div>
      <div class="carousel-item">
        <img src="img/Sale-3.webp" alt="Sale" class="d-block w-100 img-sale">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Flash Sale Section -->
  <div class="container-fluid">
    <div class="row" style="width: 85%; margin: auto; margin-top: 20px;">
      <div class="flash-sale col-12" style="margin-top: 15px;">
        <div class="title">
          FLASH SALE <i class="fa fa-bolt" aria-hidden="true"></i>
        </div>
      </div>
      <div class="row" style="margin-top: 20px;">
        <?php if (!empty($flashSaleProducts)): ?>
          <?php foreach ($flashSaleProducts as $product): ?>
            <div id="item" class="col-md-2 col-sm-5 col-12 item d-flex flex-column">
              <div class="img">
                <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" class="img-fluid">
              </div>
              <div class="single-line-text">
                <a href="product-detail.php?id=<?= $product['id']; ?>"><?= htmlspecialchars($product['name']); ?></a>
              </div>
              <div class="price-label">
                <?php if (isset($product['old_price']) && $product['old_price'] > $product['price']): ?>
                  <p class="original-price text-decoration-line-through">
                    <?= number_format($product['old_price']); ?> đ
                  </p>
                  <p class="special-price">
                    <span class="price"><?= number_format($product['price']); ?> đ</span>
                    <span id="discount-percent" class="discount-percent text-light">
                      -<?= round($product['discount_percent'], 2); ?>%
                    </span>
                  </p>
                <?php else: ?>
                  <p class="special-price">
                    <span class="price"><?= number_format($product['price']); ?> đ</span>
                  </p>
                <?php endif; ?>
              </div>
              <div class="button-group mt-auto d-flex justify-content-center align-items-center">
                <form class="add-to-cart-form" onsubmit="handleAddToCart(event, <?= json_encode($isLoggedIn) ?>)">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm mx-2">
                    <i class="fas fa-shopping-cart"></i>
                  </button>
                </form>
                <form action="add_to_cart.php" method="POST" class="buy-now-form">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm mx-2">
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

  <!-- THỨC ĂN Section -->
  <div class="container-fluid" style="background-color: rgb(249, 237, 213); height: max-content; margin-top: 20px;">
    <div class="container" style="width: 80%; margin: auto;">
      <div class="row">
        <div class="flash-sale col-12" style="margin: 20px 0; border: 1px solid orange;">
          <div class="title-sp">THỨC ĂN </div>
        </div>
      </div>
      <div class="row">
        <?php if (!empty($FoodsProducts)): ?>
          <?php foreach ($FoodsProducts as $product): ?>
            <div id="item" class="col-md-2 col-sm-5 col-12 item d-flex flex-column">
              <div class="img">
                <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" class="img-fluid">
              </div>
              <div class="single-line-text">
                <a href="product-detail.php?id=<?= $product['id']; ?>"><?= htmlspecialchars($product['name']); ?></a>
              </div>

              <div class="price-label">
                <p class="special-price">
                  <span class="price"><?= number_format($product['price']); ?> đ</span>
                </p>
              </div>
              <div class="button-group mt-auto d-flex justify-content-center align-items-center">
                <form class="add-to-cart-form" onsubmit="handleAddToCart(event, <?= json_encode($isLoggedIn) ?>)">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm mx-2">
                    <i class="fas fa-shopping-cart"></i>
                  </button>
                </form>
                <form action="add_to_cart.php" method="POST" class="buy-now-form">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm mx-2">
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
<!-- MỲ Ý Section -->
<div class="container-fluid" style="background-color: rgb(249, 237, 213); height: max-content; margin-top: 20px;">
    <div class="container" style="width: 80%; margin: auto;">
      <div class="row">
        <div class="flash-sale col-12" style="margin: 20px 0; border: 1px solid orange;">
          <div class="title-sp">MỲ Ý </div>
        </div>
      </div>
      <div class="row">
        <?php if (!empty($SpaghettiProducts)): ?>
          <?php foreach ($SpaghettiProducts as $product): ?>
            <div id="item" class="col-md-2 col-sm-5 col-12 item d-flex flex-column">
              <div class="img">
                <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" class="img-fluid">
              </div>
              <div class="single-line-text">
                <a href="product-detail.php?id=<?= $product['id']; ?>"><?= htmlspecialchars($product['name']); ?></a>
              </div>

              <div class="price-label">
                <p class="special-price">
                  <span class="price"><?= number_format($product['price']); ?> đ</span>
                </p>
              </div>
              <div class="button-group mt-auto d-flex justify-content-center align-items-center">
                <form class="add-to-cart-form" onsubmit="handleAddToCart(event, <?= json_encode($isLoggedIn) ?>)">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm mx-2">
                    <i class="fas fa-shopping-cart"></i>
                  </button>
                </form>
                <form action="add_to_cart.php" method="POST" class="buy-now-form">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm mx-2">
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
  <!-- NƯỚC UỐNG Section -->
  <div class="container-fluid" style="background-color: rgb(255, 230, 204); height: max-content; margin-top: 20px;">
    <div class="container" style="width: 80%; margin: auto;">
      <div class="row">
        <div class="flash-sale col-12" style="margin: 20px 0; border: 1px solid orange;">
          <div class="title-sp">NƯỚC UỐNG</div>
        </div>
      </div>
      <div class="row">
        <?php if (!empty($DrinksProducts)): ?>
          <?php foreach ($DrinksProducts as $product): ?>
            <div id="item" class="col-md-2 col-sm-5 col-12 item d-flex flex-column">
              <div class="img">
                <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" class="img-fluid">
              </div>
              <div class="single-line-text">
                <a href="product-detail.php?id=<?= $product['id']; ?>"><?= htmlspecialchars($product['name']); ?></a>
              </div>

              <div class="price-label">
                <p class="special-price">
                  <span class="price"><?= number_format($product['price']); ?> đ</span>
                </p>
              </div>
              <div class="button-group mt-auto d-flex justify-content-center align-items-center">
                <form class="add-to-cart-form" onsubmit="handleAddToCart(event, <?= json_encode($isLoggedIn) ?>)">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm mx-2">
                    <i class="fas fa-shopping-cart"></i>
                  </button>
                </form>
                <form action="add_to_cart.php" method="POST" class="buy-now-form">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm mx-2">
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
  <!-- TRÁNG MIỆNG Section -->
  <div class="container-fluid" style="background-color: rgb(249, 237, 213); height: max-content; margin-top: 20px;">
    <div class="container" style="width: 80%; margin: auto;">
      <div class="row">
        <div class="flash-sale col-12" style="margin: 20px 0; border: 1px solid orange;">
          <div class="title-sp">TRÁNG MIỆNG </div>
        </div>
      </div>
      <div class="row">
        <?php if (!empty($FoodsProducts)): ?>
          <?php foreach ($FoodsProducts as $product): ?>
            <div id="item" class="col-md-2 col-sm-5 col-12 item d-flex flex-column">
              <div class="img">
                <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" class="img-fluid">
              </div>
              <div class="single-line-text">
                <a href="product-detail.php?id=<?= $product['id']; ?>"><?= htmlspecialchars($product['name']); ?></a>
              </div>

              <div class="price-label">
                <p class="special-price">
                  <span class="price"><?= number_format($product['price']); ?> đ</span>
                </p>
              </div>
              <div class="button-group mt-auto d-flex justify-content-center align-items-center">
                <form class="add-to-cart-form" onsubmit="handleAddToCart(event, <?= json_encode($isLoggedIn) ?>)">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm mx-2">
                    <i class="fas fa-shopping-cart"></i>
                  </button>
                </form>
                <form action="add_to_cart.php" method="POST" class="buy-now-form">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm mx-2">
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
  <!-- COMBO Section -->
  <div class="container-fluid" style="background-color: rgb(249, 237, 213); height: max-content; margin-top: 20px;">
    <div class="container" style="width: 80%; margin: auto;">
      <div class="row">
        <div class="flash-sale col-12" style="margin: 20px 0; border: 1px solid orange;">
          <div class="title-sp">COMBO </div>
        </div>
      </div>
      <div class="row">
        <?php if (!empty($FoodsProducts)): ?>
          <?php foreach ($FoodsProducts as $product): ?>
            <div id="item" class="col-md-2 col-sm-5 col-12 item d-flex flex-column">
              <div class="img">
                <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" class="img-fluid">
              </div>
              <div class="single-line-text">
                <a href="product-detail.php?id=<?= $product['id']; ?>"><?= htmlspecialchars($product['name']); ?></a>
              </div>

              <div class="price-label">
                <p class="special-price">
                  <span class="price"><?= number_format($product['price']); ?> đ</span>
                </p>
              </div>
              <div class="button-group mt-auto d-flex justify-content-center align-items-center">
                <form class="add-to-cart-form" onsubmit="handleAddToCart(event, <?= json_encode($isLoggedIn) ?>)">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="add" class="btn btn-secondary btn-sm mx-2">
                    <i class="fas fa-shopping-cart"></i>
                  </button>
                </form>
                <form action="add_to_cart.php" method="POST" class="buy-now-form">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                  <button type="submit" name="action" value="buy" class="btn btn-warning btn-sm mx-2">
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
  <script>
    window.isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;
  </script>
  <script src="js/cart-effect.js"></script>
  <?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
</body>

</html>