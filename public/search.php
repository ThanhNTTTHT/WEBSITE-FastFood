<?php
session_start();
include_once __DIR__ . '/../src/bootstrap.php';

$keyword = '';
$results = [];

// Kiểm tra đăng nhập
$isLoggedIn = isset($_SESSION['user_id']);

if (isset($_GET['keyword']) && !empty(trim($_GET['keyword']))) {
    $keyword = $_GET['keyword'];

    // Thực hiện truy vấn tìm kiếm sản phẩm
    $stmt = $PDO->prepare("SELECT DISTINCT id, name, price, image, description FROM products WHERE name LIKE :keyword");
    $search = "%$keyword%";
    $stmt->bindParam(':keyword', $search, PDO::PARAM_STR);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Xử lý yêu cầu POST khi người dùng nhấn "Thêm vào giỏ hàng" hoặc "Mua ngay"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Kiểm tra trạng thái đăng nhập
    if (!$isLoggedIn) {

        header("Location: login1.php");
        exit();
    }

    $productId = $_POST['product_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $quantity = $_POST['quantity'] ?? 1;

    if ($productId) {
        // Lấy thông tin sản phẩm từ cơ sở dữ liệu
        $productQuery = $PDO->prepare("SELECT * FROM products WHERE id = :id");
        $productQuery->execute(['id' => $productId]);
        $product = $productQuery->fetch();

        if ($product) {
            // Thêm sản phẩm vào giỏ hàng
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
                header("Location: cart.php");
                exit;
            }

            // Mua ngay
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
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>

<head>
    <link rel="icon" href="img/logo.jpg" type="image/png">
    <title>Kết quả tìm kiếm</title>
    <link rel="stylesheet" href="css/style-2.css">
</head>

<body>
    <?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>
    <div style="background-color: white;" class="container-fluid">
        <div style="margin: 30px 0;" class="flash-sale col-12">
            <div class="title">
                KẾT QUẢ TÌM KIẾM SẢN PHẨM
            </div>
        </div>
        <?php if (!empty($results)): ?>
            <div class="row">
                <?php foreach ($results as $result): ?>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div style="margin-top: 10px;" class="card h-100 text-center">
                            <img src="<?php echo htmlspecialchars($result['image']); ?>"
                                alt="<?php echo htmlspecialchars($result['name']); ?>" class="card-img-top img-fluid"
                                style="height: 350px; width: 300px; display: block; margin: 0 auto;">
                            <div class="card-body">
                                <div class="single-line-text" style="margin-bottom: 20px">
                                    <a
                                        href="product-detail.php?id=<?= $result['id']; ?>"><?= htmlspecialchars($result['name']); ?></a>
                                </div>
                                <p class="card-text" style="font-weight: 500;">
                                    Giá: <?php echo number_format($result['price'], 0, ',', '.'); ?> VND
                                </p>
                                <form action="search.php?keyword=<?php echo urlencode($keyword); ?>" method="POST">
                                    <input type="hidden" name="product_id"
                                        value="<?php echo htmlspecialchars($result['id']); ?>">
                                    <div class="form-group">
                                        <label for="quantity-<?php echo $result['id']; ?>" style="font-weight: 500;">Số
                                            lượng:</label>
                                        <input type="number" id="quantity-<?php echo $result['id']; ?>" name="quantity"
                                            class="form-control" value="1" min="1" style="width: 100px; display: inline-block;">
                                    </div>
                                    <div class="button-group mt-2">
                                        <button type="submit" name="action" value="add" class="btn btn-primary">Thêm vào giỏ
                                            hàng</button>
                                        <button type="submit" name="action" value="buy" class="btn btn-success">Mua
                                            ngay</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                Không tìm thấy kết quả nào cho từ khóa "<?php echo htmlspecialchars($keyword); ?>".
            </div>
        <?php endif; ?>
    </div>
    <div class="wrapper"></div>

    <?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
</body>

</html>