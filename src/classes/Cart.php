<?php
namespace BurgerTTT;

use PDO;

class Cart {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Thêm sản phẩm vào giỏ hàng với dữ liệu từ CSDL
    public function add($productId, $quantity = 1) {
        // Truy vấn sản phẩm từ CSDL
        $stmt = $this->pdo->prepare("SELECT name, price, image FROM products WHERE id = :id");
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch();

        if ($product) {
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
        }
    }

    public function addAndRedirectToCheckout($productId, $quantity = 1) {
        $this->add($productId, $quantity);
        header("Location: checkout.php");
        exit();
    }

    // Tăng số lượng của một sản phẩm
    public function increase($productId) {
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += 1;
        }
    }

    // Giảm số lượng của một sản phẩm hoặc xóa sản phẩm nếu số lượng bằng 1
    public function decrease($productId) {
        if (isset($_SESSION['cart'][$productId])) {
            if ($_SESSION['cart'][$productId]['quantity'] > 1) {
                $_SESSION['cart'][$productId]['quantity'] -= 1;
            } else {
                unset($_SESSION['cart'][$productId]);
            }
        }
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function remove($productId) {
        unset($_SESSION['cart'][$productId]);
    }

    // Tính tổng giá trị giỏ hàng
    public function calculateTotal() {
        $total = 0;
        foreach ($_SESSION['cart'] as $product) {
            $total += $product['price'] * $product['quantity'];
        }
        return $total;
    }

    // Lấy tất cả các sản phẩm trong giỏ hàng
    public function getItems() {
        return $_SESSION['cart'];
    }

    // Xóa toàn bộ giỏ hàng
    public function clear() {
        $_SESSION['cart'] = [];
    }
    
}
