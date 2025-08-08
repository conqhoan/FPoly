<?php

class AdminController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
        // Start session for login/logout
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function checkAuth() {
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: index.php?controller=admin&action=login');
            exit();
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // Simple hardcoded login for demonstration. In a real app, use a User model and hash passwords.
            if ($username === 'admin' && $password === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                header('Location: index.php?controller=admin&action=products');
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        }
        include 'app/views/backend/login.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php?controller=admin&action=login');
        exit();
    }

    public function products() {
        $this->checkAuth();
        $products = $this->productModel->getAllProducts();
        include 'app/views/backend/products/index.php';
    }

    public function productCreate() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->productModel->name = $_POST['name'] ?? '';
            $this->productModel->description = $_POST['description'] ?? '';
            $this->productModel->price = $_POST['price'] ?? 0;
            $this->productModel->image = $_POST['image'] ?? 'https://placehold.co/600x400/png'; // Placeholder image
            $this->productModel->stock = $_POST['stock'] ?? 0;

            if ($this->productModel->createProduct()) {
                header('Location: index.php?controller=admin&action=products&message=created');
                exit();
            } else {
                $error = "Unable to create product.";
            }
        }
        include 'app/views/backend/products/create.php';
    }

    public function productEdit() {
        $this->checkAuth();
        $id = $_GET['id'] ?? die('ERROR: Missing ID.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->productModel->id = $id;
            $this->productModel->name = $_POST['name'] ?? '';
            $this->productModel->description = $_POST['description'] ?? '';
            $this->productModel->price = $_POST['price'] ?? 0;
            $this->productModel->image = $_POST['image'] ?? 'https://placehold.co/600x400/png'; // Placeholder image
            $this->productModel->stock = $_POST['stock'] ?? 0;

            if ($this->productModel->updateProduct()) {
                header('Location: index.php?controller=admin&action=products&message=updated');
                exit();
            } else {
                $error = "Unable to update product.";
            }
        } else {
            $product = $this->productModel->getProductById($id);
            if (!$product) {
                die("Product not found.");
            }
        }
        include 'app/views/backend/products/edit.php';
    }

    public function productDelete() {
        $this->checkAuth();
        $id = $_GET['id'] ?? die('ERROR: Missing ID.');

        $this->productModel->id = $id;
        if ($this->productModel->deleteProduct()) {
            header('Location: index.php?controller=admin&action=products&message=deleted');
            exit();
        } else {
            $error = "Unable to delete product.";
        }
    }
}

?>