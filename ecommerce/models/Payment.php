<?php
class Payment {
    private $conn;
    private $table_name = "payments";

    public $id;
    public $order_id;
    public $method;
    public $amount;
    public $status;
    public $proof;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET order_id=:order_id, method=:method, amount=:amount, status=:status, proof=:proof";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":method", $this->method);
        $stmt->bindParam(":amount", $this->amount);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":proof", $this->proof);
        return $stmt->execute();
    }

    public function confirm($id) {
        $query = "UPDATE " . $this->table_name . " SET status='confirmed' WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>