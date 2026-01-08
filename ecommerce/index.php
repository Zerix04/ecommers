<?php
session_start();
define('ROOT_PATH', __DIR__);

$page = isset($_GET['page']) ? $_GET['page'] : 'customer/products';

switch ($page) {
    case 'admin/login':
        include ROOT_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->login($_POST['email'], $_POST['password']);
        } else {
            include ROOT_PATH . '/views/admin/login.php'; // Buat file ini jika belum ada
        }
        break;
    case 'admin/dashboard':
        include ROOT_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->dashboard();
        break;
    case 'admin/manage_categories':
        include ROOT_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->manageCategories();
        break;
    case 'admin/manage_products':
        include ROOT_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->manageProducts();
        break;
    case 'admin/manage_orders':
        include ROOT_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->manageOrders();
        break;
    case 'admin/reports':
        include ROOT_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->reports();
        break;
    case 'customer/register':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->register($_POST['name'], $_POST['email'], $_POST['password']);
        } else {
            include ROOT_PATH . '/views/customer/register.php';
        }
        break;
    case 'customer/login':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->login($_POST['email'], $_POST['password']);
        } else {
            include ROOT_PATH . '/views/customer/login.php';
        }
        break;
    case 'customer/products':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        $controller->viewProducts();
        break;
    case 'customer/cart':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        $controller->cart();
        break;
    case 'customer/checkout':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        $controller->checkout();
        break;
    case 'customer/orders':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        $controller->viewOrders();
        break;
    case 'customer/review':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        $controller->reviewProduct();
        break;
    case 'customer/support':
        include ROOT_PATH . '/controllers/CustomerController.php';
        $controller = new CustomerController();
        $controller->support();
        break;
    default:
        include ROOT_PATH . '/views/customer/products.php';
        break;
}
?>