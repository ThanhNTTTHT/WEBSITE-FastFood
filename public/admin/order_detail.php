<?php 
session_start();
require_once __DIR__ . '/../../src/bootstrap.php';

// Lấy ID đơn hàng từ query string (URL)
$orderId = $_GET['order_id'] ?? null;
if (!$orderId) {
    echo "Đơn hàng không tồn tại."; // Kiểm tra nếu không có ID đơn hàng
    exit();
}

// Truy vấn thông tin đơn hàng từ cơ sở dữ liệu
$stmt = $PDO->prepare("
    SELECT orders.*, 
           users.name AS user_name, 
           users.email AS user_email, 
           orders.order_status,
           orders.shipment_date,
           orders.sender_name,
           orders.shipment_notes
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    WHERE orders.id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC); // Lấy kết quả trả về

// Kiểm tra nếu không tìm thấy đơn hàng
if (!$order) {
    echo "Đơn hàng không tồn tại.";
    exit();
}

// Truy vấn chi tiết các sản phẩm trong đơn hàng
$stmt = $PDO->prepare("
    SELECT product_name, price, quantity, image, (price * quantity) AS total
    FROM order_items
    WHERE order_id = ?
");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC); // Lấy tất cả sản phẩm trong đơn hàng

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<?php include_once __DIR__ . '\nav.php'; ?> <!-- Gọi navigation bar -->

<div class="container my-5">
    <h2 class="mb-4">Chi tiết đơn hàng #<?php echo htmlspecialchars($order['id']); ?></h2> <!-- Tiêu đề đơn hàng -->

    <h4>Thông tin khách hàng</h4>
    <ul class="list-group mb-4">
        <!-- Hiển thị thông tin khách hàng -->
        <li class="list-group-item"><strong>Tài khoản:</strong> <?php echo htmlspecialchars($order['user_name'] ?? 'Khách vãng lai'); ?></li>
        <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email'] ?? ''); ?></li>
        <li class="list-group-item"><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></li>
        <li class="list-group-item"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></li>
        <li class="list-group-item"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['customer_address']); ?></li>
        <li class="list-group-item"><strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</li>
        <li class="list-group-item"><strong>Ngày tạo:</strong> <?php echo htmlspecialchars($order['created_at']); ?></li>
        <li class="list-group-item"><strong>Trạng thái đơn hàng:</strong> <?php echo htmlspecialchars($order['order_status']); ?></li>
    </ul>

    <h4>Sản phẩm trong đơn hàng</h4>
    <table class="table table-bordered mb-5">
        <thead>
            <tr>
                <th>Tên sản phẩm</th>
                <th>Hình ảnh</th> <!-- Cột hình ảnh -->
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Tổng</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td>
                        <?php if ($item['image']): ?>
                            <!-- Nếu có hình ảnh, hiển thị hình ảnh sản phẩm -->
                            <img src="../<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" width="50">
                        <?php else: ?>
                            <span>Không có hình ảnh</span> <!-- Nếu không có hình ảnh, hiển thị thông báo -->
                        <?php endif; ?>
                    </td>
                    <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td><?php echo number_format($item['total'], 0, ',', '.'); ?> đ</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    

    <?php if ($order['order_status'] == 'Pending'): ?>
        <!-- Nếu đơn hàng có trạng thái "Pending", hiển thị form để cập nhật trạng thái -->
        <form action="update_order_status.php" method="POST" class="border p-4">
            <h4>Cập nhật trạng thái đơn hàng</h4>
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">

            <div class="form-group">
                <label for="order_status">Trạng thái đơn hàng:</label>
                <select class="form-control" name="order_status" id="order_status" required>
                    <option value="Accepted">Chấp nhận đơn hàng</option>
                    <option value="Rejected">Từ chối đơn hàng</option>
                </select>
            </div>

            <!-- Các thông tin về vận chuyển sẽ hiển thị nếu trạng thái là "Accepted" -->
            <div id="shipment_info" style="display: none;">
                <div class="form-group">
                    <label for="shipment_date">Ngày vận chuyển:</label>
                    <input type="date" name="shipment_date" class="form-control">
                </div>
                <div class="form-group">
                    <label for="sender_name">Tên người gửi:</label>
                    <input type="text" name="sender_name" class="form-control">
                </div>
                <div class="form-group">
                    <label for="shipment_notes">Ghi chú vận chuyển:</label>
                    <textarea name="shipment_notes" class="form-control"></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    <?php else: ?>
        <!-- Nếu đơn hàng đã xử lý, hiển thị thông tin vận chuyển -->
        <h4>Thông tin vận chuyển</h4>
        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Ngày vận chuyển:</strong> <?php echo htmlspecialchars($order['shipment_date'] ?? ''); ?></li>
            <li class="list-group-item"><strong>Tên người gửi:</strong> <?php echo htmlspecialchars($order['sender_name'] ?? ''); ?></li>
            <li class="list-group-item"><strong>Ghi chú vận chuyển:</strong> <?php echo htmlspecialchars($order['shipment_notes'] ?? ''); ?></li>
        </ul>
        <p class="text-muted">Đơn hàng đã được xử lý.</p>
    <?php endif; ?>
</div>

<script>
    // Hiển thị thông tin vận chuyển khi trạng thái đơn hàng là "Accepted"
    document.getElementById('order_status').addEventListener('change', function() {
        document.getElementById('shipment_info').style.display = this.value === 'Accepted' ? 'block' : 'none';
    });
</script>
</body>
</html>
