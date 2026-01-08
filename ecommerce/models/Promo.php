<?php
class Promo {
    private $conn;
    private $table_name = "promos";

    public $id;
    public $product_id;
    public $discount_percentage;
    public $start_date;
    public $end_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET product_id=:product_id, discount_percentage=:discount_percentage, start_date=:start_date, end_date=:end_date";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":discount_percentage", $this->discount_percentage);
        $stmt->bindParam(":start_date", $this->start_date);
        $stmt->bindParam(":end_date", $this->end_date);
        return $stmt->execute();
    }

    public function readByProduct($product_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE product_id=:product_id AND CURDATE() BETWEEN start_date AND end_date";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->execute();
        return $stmt;
    }
}
?>