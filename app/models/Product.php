<?php

require_once 'config/database.php';

class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $image;
    public $stock;

    public function __construct() {
        $this->conn = getDbConnection();
    }

    public function getAllProducts() {
        $query = "SELECT * FROM " . $this->table_name;
        $result = $this->conn->query($query);
        return $result;
    }

    public function getProductById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createProduct() {
        $query = "INSERT INTO " . $this->table_name . " (name, description, price, image, stock) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssdsi", $this->name, $this->description, $this->price, $this->image, $this->stock);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function updateProduct() {
        $query = "UPDATE " . $this->table_name . " SET name=?, description=?, price=?, image=?, stock=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssdssi", $this->name, $this->description, $this->price, $this->image, $this->stock, $this->id);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function deleteProduct() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

?>