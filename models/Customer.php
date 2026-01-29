<?php
class Customer {
    private $conn;
    private $table_name = "customers";

    // Object properties
    public $id;
    public $name;
    public $email;
    public $phone;
    public $address;
    public $date_of_birth;
    public $gender;
    public $is_active;
    public $created_at;
    public $updated_at;

    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Create customer
    function create() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . " 
                 SET name=:name, email=:email, phone=:phone, address=:address, 
                     date_of_birth=:date_of_birth, gender=:gender, is_active=:is_active";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->address = htmlspecialchars(strip_tags($this->address));
        $this->date_of_birth = htmlspecialchars(strip_tags($this->date_of_birth));
        $this->gender = htmlspecialchars(strip_tags($this->gender));
        $this->is_active = $this->is_active ?? 1;

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":date_of_birth", $this->date_of_birth);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":is_active", $this->is_active);

        // Execute query
        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all customers
    function read() {
        // Select all query
        $query = "SELECT c.*, 
                         COUNT(o.id) as total_orders, 
                         COALESCE(SUM(o.total_amount), 0) as total_spent,
                         MAX(o.order_date) as last_order_date
                 FROM " . $this->table_name . " c 
                 LEFT JOIN orders o ON c.id = o.customer_id 
                 WHERE c.is_active = 1
                 GROUP BY c.id 
                 ORDER BY c.created_at DESC";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read all customers including inactive
    function readAll() {
        $query = "SELECT c.*, 
                         COUNT(o.id) as total_orders, 
                         COALESCE(SUM(o.total_amount), 0) as total_spent
                 FROM " . $this->table_name . " c 
                 LEFT JOIN orders o ON c.id = o.customer_id 
                 GROUP BY c.id 
                 ORDER BY c.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single customer
    function readOne() {
        // Query to read single record
        $query = "SELECT c.*, 
                         COUNT(o.id) as total_orders, 
                         COALESCE(SUM(o.total_amount), 0) as total_spent,
                         MAX(o.order_date) as last_order_date
                 FROM " . $this->table_name . " c 
                 LEFT JOIN orders o ON c.id = o.customer_id 
                 WHERE c.id = ? 
                 GROUP BY c.id
                 LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of customer to be updated
        $stmt->bindParam(1, $this->id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            // Set values to object properties
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->address = $row['address'];
            $this->date_of_birth = $row['date_of_birth'];
            $this->gender = $row['gender'];
            $this->is_active = $row['is_active'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }

        return false;
    }

    // Update customer
    function update() {
        // Update query
        $query = "UPDATE " . $this->table_name . " 
                 SET name = :name, email = :email, phone = :phone, 
                     address = :address, date_of_birth = :date_of_birth, 
                     gender = :gender, updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->address = htmlspecialchars(strip_tags($this->address));
        $this->date_of_birth = htmlspecialchars(strip_tags($this->date_of_birth));
        $this->gender = htmlspecialchars(strip_tags($this->gender));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind new values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':date_of_birth', $this->date_of_birth);
        $stmt->bindParam(':gender', $this->gender);
        $stmt->bindParam(':id', $this->id);

        // Execute the query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete customer (soft delete)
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

    // Hard delete customer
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

    // Search customers
    function search($keywords) {
        $query = "SELECT c.*, 
                         COUNT(o.id) as total_orders, 
                         COALESCE(SUM(o.total_amount), 0) as total_spent
                 FROM " . $this->table_name . " c 
                 LEFT JOIN orders o ON c.id = o.customer_id 
                 WHERE c.is_active = 1 AND (c.name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)
                 GROUP BY c.id
                 ORDER BY c.name";

        $stmt = $this->conn->prepare($query);

        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);

        $stmt->execute();

        return $stmt;
    }

    // Check if email exists
    function emailExists() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = ? AND id != ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        
        $this->email = htmlspecialchars(strip_tags($this->email));
        $current_id = $this->id ?? 0;
        
        $stmt->bindParam(1, $this->email);
        $stmt->bindParam(2, $current_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    // Check if phone exists
    function phoneExists() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE phone = ? AND id != ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $current_id = $this->id ?? 0;
        
        $stmt->bindParam(1, $this->phone);
        $stmt->bindParam(2, $current_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    // Get top customers by spending
    function getTopCustomers($limit = 10) {
        $query = "SELECT c.*, 
                         COUNT(o.id) as total_orders, 
                         COALESCE(SUM(o.total_amount), 0) as total_spent,
                         MAX(o.order_date) as last_order_date
                 FROM " . $this->table_name . " c 
                 LEFT JOIN orders o ON c.id = o.customer_id 
                 WHERE c.is_active = 1 AND o.status != 'cancelled'
                 GROUP BY c.id 
                 HAVING total_spent > 0
                 ORDER BY total_spent DESC
                 LIMIT ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Get customers by registration date
    function getNewCustomers($days = 30) {
        $query = "SELECT c.*, 
                         COUNT(o.id) as total_orders, 
                         COALESCE(SUM(o.total_amount), 0) as total_spent
                 FROM " . $this->table_name . " c 
                 LEFT JOIN orders o ON c.id = o.customer_id 
                 WHERE c.is_active = 1 AND c.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                 GROUP BY c.id 
                 ORDER BY c.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $days, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Get customer statistics
    function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_customers,
                    COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_customers,
                    COUNT(CASE WHEN is_active = 0 THEN 1 END) as inactive_customers,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as new_customers_30_days,
                    COUNT(CASE WHEN gender = 'male' THEN 1 END) as male_customers,
                    COUNT(CASE WHEN gender = 'female' THEN 1 END) as female_customers
                 FROM " . $this->table_name;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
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

    // Get customer order history
    function getOrderHistory() {
        $query = "SELECT o.*, 
                         COUNT(oi.id) as total_items,
                         GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ')') SEPARATOR ', ') as items_summary
                 FROM orders o
                 LEFT JOIN order_items oi ON o.id = oi.order_id
                 LEFT JOIN products p ON oi.product_id = p.id
                 WHERE o.customer_id = ?
                 GROUP BY o.id
                 ORDER BY o.order_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        return $stmt;
    }
}
?>