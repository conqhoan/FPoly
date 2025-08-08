<?php
session_start();

require_once 'config/database.php';
require_once 'app/models/Product.php';
require_once 'app/controllers/FrontendController.php';
require_once 'app/controllers/AdminController.php';

// Basic routing
$action = $_GET['action'] ?? 'home';
$controller = $_GET['controller'] ?? 'frontend';

switch ($controller) {
    case 'frontend':
        $frontendController = new FrontendController();
        switch ($action) {
            case 'home':
                $frontendController->home();
                break;
            case 'product_detail':
                $frontendController->productDetail();
                break;
            case 'cart':
                $frontendController->cart();
                break;
            case 'checkout':
                $frontendController->checkout();
                break;
            case 'add_to_cart':
                $frontendController->addToCart();
                break;
            case 'update_cart':
                $frontendController->updateCart();
                break;
            case 'remove_from_cart':
                $frontendController->removeFromCart();
                break;
            case 'place_order':
                $frontendController->placeOrder();
                break;
            default:
                $frontendController->home();
                break;
        }
        break;
    case 'admin':
        $adminController = new AdminController();
        switch ($action) {
            case 'login':
                $adminController->login();
                break;
            case 'logout':
                $adminController->logout();
                break;
            case 'products':
                $adminController->products();
                break;
            case 'product_create':
                $adminController->productCreate();
                break;
            case 'product_edit':
                $adminController->productEdit();
                break;
            case 'product_delete':
                $adminController->productDelete();
                break;
            default:
                $adminController->login();
                break;
        }
        break;
    default:
        // Handle 404 or redirect to home
        header('Location: index.php?controller=frontend&action=home');
        break;
}
