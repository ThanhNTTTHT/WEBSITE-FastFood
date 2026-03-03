<?php
session_start(); // Khởi tạo phiên làm việc
require_once __DIR__ . '/../../src/bootstrap.php'; // Bao gồm file cấu hình kết nối cơ sở dữ liệu

// Truy vấn để lấy danh sách đơn hàng cùng với thông tin khách hàng và tổng số tiền
$stmt = $PDO->prepare("
    SELECT orders.id AS order_id, 
           COALESCE(users.name, orders.customer_name) AS customer_name,  -- Nếu có user_id thì lấy tên từ bảng users, nếu không lấy tên từ bảng orders
           orders.customer_phone, -- Số điện thoại của khách hàng
           orders.customer_address, -- Địa chỉ của khách hàng
           orders.created_at, -- Ngày tạo đơn hàng
           IFNULL(SUM(order_items.price * order_items.quantity), 0) AS total_amount  -- Tổng tiền của đơn hàng, nếu không có sản phẩm thì là 0
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id  -- Kết nối với bảng users để lấy thông tin khách hàng
    LEFT JOIN order_items ON orders.id = order_items.order_id  -- Kết nối với bảng order_items để tính tổng tiền cho đơn hàng
    GROUP BY orders.id -- Nhóm theo ID đơn hàng để tính tổng tiền cho mỗi đơn hàng
    ORDER BY orders.created_at DESC  -- Sắp xếp theo ngày tạo đơn hàng (mới nhất ở trên cùng)
");
$stmt->execute(); // Thực thi truy vấn
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC); // Lấy tất cả kết quả và lưu vào biến $orders
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- Đưa vào CSS của Bootstrap -->
</head>
<body>
<?php include_once __DIR__ . '\nav.php'; ?> <!-- Bao gồm thanh điều hướng của trang web -->
    <div class="container my-5"> <!-- Bao quanh nội dung trong một container với khoảng cách thỏa đáng -->
        <h1 class="text-center mb-4">Danh sách đơn hàng</h1> <!-- Tiêu đề trang -->
        <table class="table table-striped table-bordered table-hover"> <!-- Bảng hiển thị đơn hàng -->
            <thead class="table-light"> <!-- Phần tiêu đề bảng -->
                <tr>
                    <th>ID Đơn hàng</th>
                    <th>Họ tên khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Tổng tiền</th>
                    <th>Ngày tạo</th>
                    <th>Chi tiết đơn hàng</th> <!-- Cột để xem chi tiết đơn hàng -->
                </tr>
            </thead>
            <tbody> <!-- Phần thân bảng chứa dữ liệu đơn hàng -->
                <?php foreach ($orders as $order): ?> <!-- Duyệt qua từng đơn hàng trong danh sách $orders -->
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td> <!-- Hiển thị ID đơn hàng -->
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td> <!-- Hiển thị tên khách hàng -->
                        <td><?php echo htmlspecialchars($order['customer_phone']); ?></td> <!-- Hiển thị số điện thoại khách hàng -->
                        <td><?php echo htmlspecialchars($order['customer_address']); ?></td> <!-- Hiển thị địa chỉ khách hàng -->
                        <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</td> <!-- Hiển thị tổng tiền (định dạng số tiền) -->
                        <td><?php echo $order['created_at']; ?></td> <!-- Hiển thị ngày tạo đơn hàng -->
                        <td><a href="order_detail.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-primary btn-sm">Xem chi tiết</a></td> <!-- Liên kết tới chi tiết đơn hàng -->
                    </tr>
                <?php endforeach; ?> <!-- Kết thúc vòng lặp duyệt qua các đơn hàng -->
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> <!-- Bao gồm script Bootstrap -->
</body>
</html>
