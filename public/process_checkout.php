<?php

session_start();
require_once '../src/bootstrap.php';
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = htmlspecialchars($_POST['customer_name']);
    $customerPhone = htmlspecialchars($_POST['customer_phone']);
    $customerAddress = htmlspecialchars($_POST['customer_address']);

    if (!empty($_SESSION['cart'])) {
        // Tính tổng tiền
        $totalAmount = 0;
        foreach ($_SESSION['cart'] as $product) {
            $totalAmount += $product['price'] * $product['quantity'];
        }

        // Lấy `user_id` nếu người dùng đã đăng nhập
        $userId = isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

        // Thêm đơn hàng vào bảng `orders`
        $stmt = $PDO->prepare("INSERT INTO orders (customer_name, customer_phone, customer_address, total_amount, user_id) VALUES (:name, :phone, :address, :total, :user_id)");
        $stmt->execute([
            ':name' => $customerName,
            ':phone' => $customerPhone,
            ':address' => $customerAddress,
            ':total' => $totalAmount,
            ':user_id' => $userId
        ]);

        $orderId = $PDO->lastInsertId();

        // Thêm từng sản phẩm vào bảng `order_items`
        $stmt = $PDO->prepare("INSERT INTO order_items (order_id, product_name, quantity, price, image, user_id) VALUES (:order_id, :name, :quantity, :price, :image, :user_id)");
        foreach ($_SESSION['cart'] as $productId => $product) {
            $stmt->execute([
                ':order_id' => $orderId,
                ':name' => $product['name'],
                ':quantity' => $product['quantity'],
                ':price' => $product['price'],
                ':image' => isset($product['image']) ? $product['image'] : null, 
                ':user_id' => $userId 
            ]);
        }

        // Xóa giỏ hàng sau khi thanh toán
        unset($_SESSION['cart']);

        echo "<script>alert('Đặt hàng thành công!'); window.location.href = 'index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Giỏ hàng trống.'); window.location.href = 'index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit;
}
