<?php
session_start();
require_once '../src/bootstrap.php'; 


// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo "Vui lòng đăng nhập để xem chi tiết đơn hàng.";
    exit();
}

$userId = $_SESSION['user_id'];
$orderId = $_GET['order_id'] ?? null;

if (!$orderId) {
    echo "Đơn hàng không tồn tại.";
    exit();
}

try {
    // Tìm và lấy chi tiết đơn hàng cho người dùng đã đăng nhập
    $stmt = $PDO->prepare("
        SELECT orders.id, orders.customer_name, orders.customer_phone, orders.customer_address, orders.created_at,
               orders.shipment_date, orders.sender_name,  -- Use 'shipment_date' instead of 'delivery_date'
               IFNULL(SUM(order_items.price * order_items.quantity), 0) AS total_amount
        FROM orders
        LEFT JOIN order_items ON orders.id = order_items.order_id
        WHERE orders.id = ? AND orders.user_id = ?
        GROUP BY orders.id
    ");
    $stmt->execute([$orderId, $userId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo "Đơn hàng không tồn tại hoặc bạn không có quyền xem đơn hàng này.";
        exit();
    }

    // Tìm các mục theo thứ tự
    $stmt = $PDO->prepare("
        SELECT product_name, price, quantity, (price * quantity) AS total, image
        FROM order_items
        WHERE order_id = ?
    ");
    $stmt->execute([$orderId]);
    $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Lỗi kết nối: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>
<head>
    <link rel="icon" href="img/logo.jpg" type="image/png">
    <title>Chi tiết đơn hàng của bạn</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style-2.css">
</head>
<body>
<?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>
<div class="container mt-5">
    <h1 class="text-center mb-4">CHI TIẾT ĐƠN HÀNG</h1>
    <div class="row">
        <!-- Thông tin khách hàng -->
        <div class="col-lg-6 mb-4">
            <h3 class="text-center mb-4">Thông tin khách hàng</h3>
            <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['customer_address']); ?></p>
            <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</p>
            <p><strong>Ngày tạo:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
            <p><strong>Ngày giao hàng:</strong> <?php echo htmlspecialchars($order['shipment_date'] ?? 'Chưa có'); ?></p>
            <p><strong>Người gửi:</strong> <?php echo htmlspecialchars($order['sender_name'] ?? 'Chưa có'); ?></p>
        </div>

        <!-- Các sản phẩm đã đặt -->
        <div class="col-lg-6">
            <h3 class="text-center mb-4">Sản phẩm trong đơn hàng</h3>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Tên sản phẩm</th>
                        <th scope="col">Giá</th>
                        <th scope="col">Số lượng</th>
                        <th scope="col">Tổng</th>
                        <th scope="col">Hình ảnh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['total'], 0, ',', '.'); ?> đ</td>
                            <td>
                                <?php if ($item['image']): ?>
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Hình sản phẩm" style="max-width: 50px; max-height: 50px;">
                                <?php else: ?>
                                    Không có hình ảnh
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div style="margin-bottom: 20px;" class="text-center mt-4">
        <a href="info.php" class="btn btn-primary">Quay lại trang thông tin</a>
    </div>
</div>
<?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
