<?php
session_start();
require_once '../src/bootstrap.php';
require_once '../vendor/autoload.php';

use BurgerTTT\Cart;

// Kiểm tra người dùng đăng nhập đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Vui lòng đăng nhập để tiếp tục.";
    header("Location: login1.php");
    exit();
}

// Khởi tạo Cart
$cart = new Cart($PDO);

// Kiểm tra xem yêu cầu có dữ liệu chưa và thực hiện thêm và mua
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['action'])) {
    $productId = $_POST['product_id'];
    $action = $_POST['action'];

    if ($action === 'add') {
        // Add product to cart
        $cart->add($productId);
        
        // Return updated cart count as JSON
        $cartCount = count($_SESSION['cart']);
        echo json_encode(['cartCount' => $cartCount]);
    } elseif ($action === 'buy') {
        // Add product to cart and redirect to checkout
        $cart->add($productId);
        header("Location: checkout.php");
        exit();
    }
}
?>
