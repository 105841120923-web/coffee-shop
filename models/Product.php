<?php
class Product {
    private $conn;
    private $table_name = "products";

    // Object properties
    public $id;
    public $name;
    public $description;
    public $price;
    public $category;
    public $stock;
    public $image_url;
    public $is_active;
    public $created_at;
    public $updated_at;

    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Create product
    function create() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . " 
                 SET name=:name, description=:description, price=:price, category=:category, 
                     stock=:stock, image_url=:image_url, is_active=:is_active";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->is_active = $this->is_active ?? 1;

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":category", $this->category);
        $stmt->bindParam(":stock", $this->stock);
        $stmt->bindParam(":image_url", $this->image_url);
        $stmt->bindParam(":is_active", $this->is_active);

        // Execute query
        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all products
    function read() {
        // Select all query
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE is_active = 1 
                 ORDER BY created_at DESC";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read all products including inactive
    function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single product
    function readOne() {
        // Query to read single record
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of product to be updated
        $stmt->bindParam(1, $this->id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            // Set values to object properties
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->category = $row['category'];
            $this->stock = $row['stock'];
            $this->image_url = $row['image_url'];
            $this->is_active = $row['is_active'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }

        return false;
    }

    // Update product
    function update() {
        // Update query
        $query = "UPDATE " . $this->table_name . " 
                 SET name = :name, description = :description, price = :price, 
                     category = :category, stock = :stock, image_url = :image_url,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind new values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':id', $this->id);

        // Execute the query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete product (soft delete)
    function delete() {
        // Delete query (soft delete by setting is_active to 0)
        $query = "UPDATE " . $this->table_name . " SET is_active = 0 WHERE id = ?";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind id of record to delete
        $stmt->bindParam(1, $this->id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Hard delete product
    function hardDelete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Search products
    function search($keywords) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE is_active = 1 AND (name LIKE ? OR description LIKE ? OR category LIKE ?)
                 ORDER BY name";

        $stmt = $this->conn->prepare($query);

        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);

        $stmt->execute();

        return $stmt;
    }

    // Read products by category
    function readByCategory($category) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE is_active = 1 AND category = ?
                 ORDER BY name";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $category);
        $stmt->execute();

        return $stmt;
    }

    // Get featured products
    function getFeatured($limit = 3) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE is_active = 1 AND stock > 0
                 ORDER BY created_at DESC 
                 LIMIT ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Update stock
    function updateStock($quantity) {
        $query = "UPDATE " . $this->table_name . " 
                 SET stock = stock - ?, updated_at = CURRENT_TIMESTAMP 
                 WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $quantity);
        $stmt->bindParam(2, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Check if product is available
    function isAvailable($quantity = 1) {
        $query = "SELECT stock FROM " . $this->table_name . " WHERE id = ? AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row && $row['stock'] >= $quantity) {
            return true;
        }
        return false;
    }

    // Get low stock products
    function getLowStock($threshold = 5) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE is_active = 1 AND stock <= ?
                 ORDER BY stock ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $threshold, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Get categories
    function getCategories() {
        $query = "SELECT DISTINCT category FROM " . $this->table_name . " 
                 WHERE is_active = 1 
                 ORDER BY category";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Toggle active status
    function toggleStatus() {
        $query = "UPDATE " . $this->table_name . " 
                 SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
