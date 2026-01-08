<?php
require_once './config/db.php';
require_once './models/Product.php';
include ROOT_PATH . '/config/database.php';
include ROOT_PATH . '/models/Product.php';



class ProductController {
    private $db;
    private $product;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
    }

    public function search($query) {
        $stmt = $this->product->search($query);
        return $stmt;
    }
}
?>