<?php
class Order {
    private $conn;
    private $table_name = "orders";

    // Object properties
    public $id;
    public $customer_id;
    public $total_amount;
    public $status;
    public $delivery_address;
    public $notes;
    public $payment_method;
    public $delivery_time;
    public $customer_name;
    public $customer_phone;
    public $customer_email;
    public $order_date;
    public $updated_at;

    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Create order
    function create() {
        // Check if required columns exist, if not add them
        $this->ensureColumnsExist();
        
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . " 
                 SET customer_id=:customer_id, 
                     total_amount=:total_amount, 
                     status=:status, 
                     delivery_address=:delivery_address, 
                     notes=:notes,
                     payment_method=:payment_method,
                     delivery_time=:delivery_time,
                     customer_name=:customer_name,
                     customer_phone=:customer_phone,
                     customer_email=:customer_email";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->customer_id = htmlspecialchars(strip_tags($this->customer_id ?? ''));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount ?? 0));
        $this->status = htmlspecialchars(strip_tags($this->status ?? 'pending'));
        $this->delivery_address = htmlspecialchars(strip_tags($this->delivery_address ?? ''));
        $this->notes = htmlspecialchars(strip_tags($this->notes ?? ''));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method ?? 'cash'));
        $this->delivery_time = htmlspecialchars(strip_tags($this->delivery_time ?? ''));
        $this->customer_name = htmlspecialchars(strip_tags($this->customer_name ?? ''));
        $this->customer_phone = htmlspecialchars(strip_tags($this->customer_phone ?? ''));
        $this->customer_email = htmlspecialchars(strip_tags($this->customer_email ?? ''));

        // Bind values
        $stmt->bindParam(":customer_id", $this->customer_id);
        $stmt->bindParam(":total_amount", $this->total_amount);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":delivery_address", $this->delivery_address);
        $stmt->bindParam(":notes", $this->notes);
        $stmt->bindParam(":payment_method", $this->payment_method);
        $stmt->bindParam(":delivery_time", $this->delivery_time);
        $stmt->bindParam(":customer_name", $this->customer_name);
        $stmt->bindParam(":customer_phone", $this->customer_phone);
        $stmt->bindParam(":customer_email", $this->customer_email);

        // Execute query
        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Ensure required columns exist
    private function ensureColumnsExist() {
        try {
            // Check if columns exist and add them if they don't
            $columns_to_check = [
                'payment_method' => "ALTER TABLE {$this->table_name} ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cash'",
                'delivery_time' => "ALTER TABLE {$this->table_name} ADD COLUMN delivery_time VARCHAR(50) DEFAULT NULL",
                'customer_name' => "ALTER TABLE {$this->table_name} ADD COLUMN customer_name VARCHAR(255) DEFAULT NULL",
                'customer_phone' => "ALTER TABLE {$this->table_name} ADD COLUMN customer_phone VARCHAR(20) DEFAULT NULL",
                'customer_email' => "ALTER TABLE {$this->table_name} ADD COLUMN customer_email VARCHAR(255) DEFAULT NULL",
                'updated_at' => "ALTER TABLE {$this->table_name} ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            ];

            foreach ($columns_to_check as $column => $alter_query) {
                $check_query = "SHOW COLUMNS FROM {$this->table_name} LIKE '{$column}'";
                $stmt = $this->conn->prepare($check_query);
                $stmt->execute();
                
                if ($stmt->rowCount() == 0) {
                    // Column doesn't exist, add it
                    $this->conn->exec($alter_query);
                }
            }
        } catch (Exception $e) {
            // Log error but don't stop execution
            error_log("Error ensuring columns exist: " . $e->getMessage());
        }
    }

    // Read all orders
    function read() {
        // Select all query with LEFT JOIN to handle missing customer data
        $query = "SELECT o.*, 
                         COALESCE(c.name, o.customer_name) as customer_name,
                         COALESCE(c.phone, o.customer_phone) as customer_phone,
                         COALESCE(c.email, o.customer_email) as customer_email
                 FROM " . $this->table_name . " o 
                 LEFT JOIN customers c ON o.customer_id = c.id 
                 ORDER BY o.order_date DESC";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read single order
    function readOne() {
        // Query to read single record
        $query = "SELECT o.*, 
                         COALESCE(c.name, o.customer_name) as customer_name,
                         COALESCE(c.phone, o.customer_phone) as customer_phone,
                         COALESCE(c.email, o.customer_email) as customer_email
                 FROM " . $this->table_name . " o 
                 LEFT JOIN customers c ON o.customer_id = c.id 
                 WHERE o.id = ? 
                 LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of order to be updated
        $stmt->bindParam(1, $this->id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            // Set values to object properties
            $this->customer_id = $row['customer_id'];
            $this->total_amount = $row['total_amount'];
            $this->status = $row['status'];
            $this->delivery_address = $row['delivery_address'];
            $this->notes = $row['notes'];
            $this->payment_method = $row['payment_method'] ?? 'cash';
            $this->delivery_time = $row['delivery_time'] ?? '';
            $this->customer_name = $row['customer_name'] ?? '';
            $this->customer_phone = $row['customer_phone'] ?? '';
            $this->customer_email = $row['customer_email'] ?? '';
            $this->order_date = $row['order_date'];
            $this->updated_at = $row['updated_at'] ?? '';
            return true;
        }

        return false;
    }

    // Update order
    function update() {
        // Update query
        $query = "UPDATE " . $this->table_name . " 
                 SET customer_id = :customer_id, 
                     total_amount = :total_amount, 
                     status = :status, 
                     delivery_address = :delivery_address, 
                     notes = :notes,
                     payment_method = :payment_method,
                     delivery_time = :delivery_time,
                     customer_name = :customer_name,
                     customer_phone = :customer_phone,
                     customer_email = :customer_email,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->customer_id = htmlspecialchars(strip_tags($this->customer_id));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->delivery_address = htmlspecialchars(strip_tags($this->delivery_address));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method ?? 'cash'));
        $this->delivery_time = htmlspecialchars(strip_tags($this->delivery_time ?? ''));
        $this->customer_name = htmlspecialchars(strip_tags($this->customer_name ?? ''));
        $this->customer_phone = htmlspecialchars(strip_tags($this->customer_phone ?? ''));
        $this->customer_email = htmlspecialchars(strip_tags($this->customer_email ?? ''));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind new values
        $stmt->bindParam(':customer_id', $this->customer_id);
        $stmt->bindParam(':total_amount', $this->total_amount);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':delivery_address', $this->delivery_address);
        $stmt->bindParam(':notes', $this->notes);
        $stmt->bindParam(':payment_method', $this->payment_method);
        $stmt->bindParam(':delivery_time', $this->delivery_time);
        $stmt->bindParam(':customer_name', $this->customer_name);
        $stmt->bindParam(':customer_phone', $this->customer_phone);
        $stmt->bindParam(':customer_email', $this->customer_email);
        $stmt->bindParam(':id', $this->id);

        // Execute the query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Update order status only
    function updateStatus() {
        // Update query
        $query = "UPDATE " . $this->table_name . " 
                 SET status = :status, updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind new values
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);

        // Execute the query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete order
    function delete() {
        // Delete query
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";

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

    // Get orders by status
    function getByStatus($status) {
        $query = "SELECT o.*, 
                         COALESCE(c.name, o.customer_name) as customer_name,
                         COALESCE(c.phone, o.customer_phone) as customer_phone
                 FROM " . $this->table_name . " o 
                 LEFT JOIN customers c ON o.customer_id = c.id 
                 WHERE o.status = ?
                 ORDER BY o.order_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $status);
        $stmt->execute();

        return $stmt;
    }

    // Get orders by customer
    function getByCustomer($customer_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE customer_id = ?
                 ORDER BY order_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $customer_id);
        $stmt->execute();

        return $stmt;
    }

    // Get order statistics
    function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_orders,
                    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_orders,
                    COUNT(CASE WHEN status = 'processing' THEN 1 END) as processing_orders,
                    COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_orders,
                    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_orders,
                    COALESCE(SUM(total_amount), 0) as total_revenue,
                    COALESCE(AVG(total_amount), 0) as average_order_value,
                    COUNT(CASE WHEN DATE(order_date) = CURDATE() THEN 1 END) as today_orders
                 FROM " . $this->table_name;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get recent orders
    function getRecent($limit = 10) {
        $query = "SELECT o.*, 
                         COALESCE(c.name, o.customer_name) as customer_name,
                         COALESCE(c.phone, o.customer_phone) as customer_phone
                 FROM " . $this->table_name . " o 
                 LEFT JOIN customers c ON o.customer_id = c.id 
                 ORDER BY o.order_date DESC 
                 LIMIT ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Search orders
    function search($keywords) {
        $query = "SELECT o.*, 
                         COALESCE(c.name, o.customer_name) as customer_name,
                         COALESCE(c.phone, o.customer_phone) as customer_phone
                 FROM " . $this->table_name . " o 
                 LEFT JOIN customers c ON o.customer_id = c.id 
                 WHERE o.id LIKE ? OR 
                       COALESCE(c.name, o.customer_name) LIKE ? OR 
                       COALESCE(c.phone, o.customer_phone) LIKE ? OR
                       o.delivery_address LIKE ?
                 ORDER BY o.order_date DESC";

        $stmt = $this->conn->prepare($query);

        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->bindParam(4, $keywords);

        $stmt->execute();

        return $stmt;
    }
}
?>
