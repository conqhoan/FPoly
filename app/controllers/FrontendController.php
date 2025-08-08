<?php

class FrontendController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function home() {
        $products = $this->productModel->getAllProducts();
        include 'app/views/frontend/home.php';
    }

    public function productDetail() {
        $id = $_GET['id'] ?? die('ERROR: Missing ID.');
        $product = $this->productModel->getProductById($id);
        include 'app/views/frontend/product_detail.php';
    }

    public function cart() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/frontend/cart.php';
    }

    public function checkout() {
        // Logic for checkout process
        include 'app/views/frontend/checkout.php';
    }

    public function addToCart() {
        $id = $_POST['id'] ?? null;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if ($id) {
            $product = $this->productModel->getProductById($id);
            if ($product) {
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                // Nếu đã có sản phẩm trong giỏ thì tăng số lượng
                if (isset($_SESSION['cart'][$id]) && is_array($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity'] += $quantity;
                } else {
                    // Lưu đầy đủ thông tin sản phẩm vào session
                    $_SESSION['cart'][$id] = [
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image' => $product['image'],
                        'quantity' => $quantity
                    ];
                }
            }
        }
        header('Location: index.php?controller=frontend&action=cart');
        exit;
    }

    public function updateCart() {
        $id = $_POST['id'] ?? null;
        $quantity = $_POST['quantity'] ?? 0;

        if ($id && isset($_SESSION['cart'][$id])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$id]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
        header('Location: index.php?controller=frontend&action=cart');
    }

    public function removeFromCart() {
        $id = $_GET['id'] ?? null;
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: index.php?controller=frontend&action=cart');
    }

    public function placeOrder() {
        header('Location: index.php?controller=frontend&action=home&message=order_placed');
    }

    public function clearCart() {
        unset($_SESSION['cart']);
        header('Location: index.php?controller=frontend&action=cart');
    }
}


?>