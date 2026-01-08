<?php
class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $stock;
    public $category_id;
    public $image;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (name, description, price, stock, category_id, image) VALUES (:name, :description, :price, :stock, :category_id, :image)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $this->name, PDO::PARAM_STR);
        $stmt->bindParam(":description", $this->description, PDO::PARAM_STR);
        $stmt->bindParam(":price", $this->price, PDO::PARAM_INT);
        $stmt->bindParam(":stock", $this->stock, PDO::PARAM_INT);
        $stmt->bindParam(":category_id", $this->category_id, PDO::PARAM_INT);
        $stmt->bindParam(":image", $this->image, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function updateStock($id, $new_stock) {
        $query = "UPDATE " . $this->table_name . " SET stock=:stock WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":stock", $new_stock);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function readByCategory($category_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE category_id = :category_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function readByCategoryPaginated($category_id, $limit, $offset) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE category_id = :category_id LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getCountByCategory($category_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE category_id = :category_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function search($query) {
        $search_query = "SELECT * FROM " . $this->table_name . " WHERE name LIKE :query OR description LIKE :query";
        $stmt = $this->conn->prepare($search_query);
        $search_term = "%" . $query . "%";
        $stmt->bindParam(":query", $search_term);
        $stmt->execute();
        return $stmt;
    }
}
?>
