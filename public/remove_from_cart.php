<?php
session_start();

// Kiểm tra nếu có product_id trong URL và sản phẩm đó có trong giỏ hàng
if (isset($_GET['product_id']) && is_numeric($_GET['product_id']) && isset($_SESSION['cart'][$_GET['product_id']])) {
    // Xóa sản phẩm khỏi giỏ hàng
    unset($_SESSION['cart'][$_GET['product_id']]);
}

header('Location: cart.php');
exit();

