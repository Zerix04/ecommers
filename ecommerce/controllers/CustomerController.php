<?php
include ROOT_PATH . '/config/database.php';
include ROOT_PATH . '/models/User.php';
include ROOT_PATH . '/models/Product.php';
include ROOT_PATH . '/models/Order.php';
include ROOT_PATH . '/models/Payment.php';
include ROOT_PATH . '/models/Shipment.php';
include ROOT_PATH . '/models/Notification.php';
include ROOT_PATH . '/models/Review.php';

class CustomerController {
    private $db;
    private $user;
    private $product;
    private $order;
    private $payment;
    private $shipment;
    private $notification;
    private $review;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
        $this->product = new Product($this->db);
        $this->order = new Order($this->db);
        $this->payment = new Payment($this->db);
        $this->shipment = new Shipment($this->db);
        $this->notification = new Notification($this->db);
        $this->review = new Review($this->db);
    }

     public function register($name, $email, $password) {
        $role = isset($_POST['role']) ? $_POST['role'] : 'customer';
        if ($role == 'admin' && (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin')) {
            $role = 'customer';
        }
        if ($this->user->register($name, $email, $password, $role)) {
            header("Location: index.php?page=customer/login");
        } else {
            echo "Registration failed";
        }

    }

    public function login($email, $password) {
        $result = $this->user->login($email, $password);
        if ($result) {
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['role'] = $result['role'];
            if ($result['role'] == 'admin') {
                header("Location: index.php?page=admin/dashboard");
            } elseif ($result['role'] == 'customer') {
                header("Location: index.php?page=customer/products");
            } else {
                echo "Invalid role";
            }
        } else {
            echo "Invalid credentials";
        }
    }

    public function viewProducts() {
        $hardware_page = isset($_GET['hardware_page']) ? (int)$_GET['hardware_page'] : 1;
        $software_page = isset($_GET['software_page']) ? (int)$_GET['software_page'] : 1;

        // Get total counts
        $hardware_total = $this->product->getCountByCategory(1);
        $software_total = $this->product->getCountByCategory(2);

        // Calculate pagination for hardware
        $hardware_offset = ($hardware_page - 1) * 10;
        $hardware_stmt = $this->product->readByCategoryPaginated(1, 10, $hardware_offset);

        // Calculate pagination for software
        $software_offset = ($software_page - 1) * 10;
        $software_stmt = $this->product->readByCategoryPaginated(2, 10, $software_offset);

        $hardware_total_pages = ceil($hardware_total / 10);
        $software_total_pages = ceil($software_total / 10);

        // Get all products
        $all_stmt = $this->product->readAll();

        include './views/customer/products.php';
    }

    public function cart() {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_POST['add_to_cart'])) {
            $this->product->id = $_POST['product_id'];
            $stmt = $this->product->readOne();
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['cart'][] = ['product_id' => $_POST['product_id'], 'quantity' => $_POST['quantity'], 'price' => $product['price'], 'name' => $product['name'], 'image' => $product['image']];
        }
        if (isset($_GET['remove']) && isset($_SESSION['cart'][$_GET['remove']])) {
            unset($_SESSION['cart'][$_GET['remove']]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
        if (isset($_GET['update']) && isset($_GET['quantity']) && isset($_SESSION['cart'][$_GET['update']])) {
            $_SESSION['cart'][$_GET['update']]['quantity'] = (int)$_GET['quantity'];
        }
        include './views/customer/cart.php';
    }

    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=customer/login");
            exit();
        }

        $cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $total = 0;
        foreach ($cart_items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $discount = 0;
            $final_total = $total - $discount;

            $this->order->user_id = $_SESSION['user_id'];
            $this->order->total = $final_total;
            $this->order->status = 'pending';
            $order_id = $this->order->create();

            $this->payment->order_id = $order_id;
            $this->payment->method = $_POST['payment_method'];
            $this->payment->amount = $final_total;
            $this->payment->create();

            $this->shipment->order_id = $order_id;
            $this->shipment->method = $_POST['shipping_method'];
            $this->shipment->create();

            $this->notification->create($_SESSION['user_id'], "Order placed successfully", 'order');

            unset($_SESSION['cart']);

            header("Location: index.php?page=customer/orders");
        }

        include './views/customer/checkout.php';
    }

    public function viewOrders() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=customer/login");
            exit();
        }
        if (isset($_POST['mark_completed'])) {
            $result = $this->order->markAsCompleted($_POST['order_id'], $_SESSION['user_id']);
            if ($result) {
                $this->notification->create($_SESSION['user_id'], "Order marked as completed", 'order');
                header("Location: index.php?page=customer/orders&t=" . time());
                exit();
            } else {
                error_log("Failed to mark order " . $_POST['order_id'] . " as completed for user " . $_SESSION['user_id']);
                // Show error message
                echo "Failed to mark order as completed. Please try again.";
            }
        }
        $stmt = $this->order->readByUser($_SESSION['user_id']);

        // Get reviews for user's orders
        $reviews_stmt = $this->review->readByUser($_SESSION['user_id']);
        $reviews = [];
        while ($review = $reviews_stmt->fetch(PDO::FETCH_ASSOC)) {
            $reviews[$review['order_id']][] = $review;
        }

        include './views/customer/orders.php';
    }

    public function support() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=customer/login");
            exit();
        }
        include './views/customer/support.php';
    }

    public function reviewProduct() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=customer/login");
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->review->product_id = $_POST['product_id'];
            $this->review->user_id = $_SESSION['user_id'];
            $this->review->order_id = isset($_POST['order_id']) ? $_POST['order_id'] : null;
            $this->review->rating = $_POST['rating'];
            $this->review->comment = $_POST['comment'];
            $this->review->create();
            header("Location: index.php?page=customer/orders");
        }
        include './views/customer/review.php';
    }
}
?>
