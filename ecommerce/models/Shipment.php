<?php
class Shipment {
    private $conn;
    private $table_name = "shipments";

    public $id;
    public $order_id;
    public $method;
    public $tracking_number;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET order_id=:order_id, method=:method, status=:status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":method", $this->method);
        $stmt->bindParam(":status", $this->status);
        return $stmt->execute();
    }

    public function updateStatus($id, $status, $tracking = null) {
        $query = "UPDATE " . $this->table_name . " SET status=:status, tracking_number=:tracking WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":tracking", $tracking);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>