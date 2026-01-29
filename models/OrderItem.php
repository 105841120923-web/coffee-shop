<?php
class OrderItem {
    private $conn;
    private $table_name = "order_items";

    // Object properties
    public $id;
    public $order_id;
    public $product_id;
    public $quantity;
    public $unit_price;
    public $subtotal;
    public $notes;

    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Create order item
    function create() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . " 
                 SET order_id=:order_id, product_id=:product_id, quantity=:quantity, 
                     unit_price=:unit_price, subtotal=:subtotal, notes=:notes";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->order_id = htmlspecialchars(strip_tags($this->order_id));
        $this->product_id = htmlspecialchars(strip_tags($this->product_id));
        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->unit_price = htmlspecialchars(strip_tags($this->unit_price));
        $this->subtotal = htmlspecialchars(strip_tags($this->subtotal));
        $this->notes = htmlspecialchars(strip_tags($this->notes));

        // Bind values
        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":quantity", $this->quantity);
        $stmt->bindParam(":unit_price", $this->unit_price);
        $stmt->bindParam(":subtotal", $this->subtotal);
        $stmt->bindParam(":notes", $this->notes);

        // Execute query
        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all order items
    function read() {
        // Select all query
        $query = "SELECT oi.*, p.name as product_name, p.category as product_category,
                         p.image_url as product_image, o.order_date
                 FROM " . $this->table_name . " oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 LEFT JOIN orders o ON oi.order_id = o.id
                 ORDER BY oi.id DESC";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read order items by order ID
    function readByOrder() {
        $query = "SELECT oi.*, p.name as product_name, p.category as product_category,
                         p.image_url as product_image, p.description as product_description
                 FROM " . $this->table_name . " oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 WHERE oi.order_id = ?
                 ORDER BY oi.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);
        $stmt->execute();
        return $stmt;
    }

    // Read single order item
    function readOne() {
        // Query to read single record
        $query = "SELECT oi.*, p.name as product_name, p.category as product_category,
                         p.image_url as product_image
                 FROM " . $this->table_name . " oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 WHERE oi.id = ? LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of order item to be updated
        $stmt->bindParam(1, $this->id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            // Set values to object properties
            $this->order_id = $row['order_id'];
            $this->product_id = $row['product_id'];
            $this->quantity = $row['quantity'];
            $this->unit_price = $row['unit_price'];
            $this->subtotal = $row['subtotal'];
            $this->notes = $row['notes'];
            return true;
        }

        return false;
    }

    // Update order item
    function update() {
        // Update query
        $query = "UPDATE " . $this->table_name . " 
                 SET quantity = :quantity, unit_price = :unit_price, 
                     subtotal = :subtotal, notes = :notes
                 WHERE id = :id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->unit_price = htmlspecialchars(strip_tags($this->unit_price));
        $this->subtotal = htmlspecialchars(strip_tags($this->subtotal));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind new values
        $stmt->bindParam(':quantity', $this->quantity);
        $stmt->bindParam(':unit_price', $this->unit_price);
        $stmt->bindParam(':subtotal', $this->subtotal);
        $stmt->bindParam(':notes', $this->notes);
        $stmt->bindParam(':id', $this->id);

        // Execute the query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete order item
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

    // Delete all items for an order
    function deleteByOrder() {
        $query = "DELETE FROM " . $this->table_name . " WHERE order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Get order total
    function getOrderTotal() {
        $query = "SELECT SUM(subtotal) as total FROM " . $this->table_name . " WHERE order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['total'] : 0;
    }

    // Get popular products
    function getPopularProducts($limit = 10) {
        $query = "SELECT p.id, p.name, p.category, p.image_url,
                         SUM(oi.quantity) as total_sold,
                         COUNT(DISTINCT oi.order_id) as total_orders,
                         SUM(oi.subtotal) as total_revenue
                 FROM " . $this->table_name . " oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 LEFT JOIN orders o ON oi.order_id = o.id
                 WHERE o.status != 'cancelled'
                 GROUP BY p.id, p.name, p.category, p.image_url
                 ORDER BY total_sold DESC
                 LIMIT ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Get product sales statistics
    function getProductSalesStats($product_id) {
        $query = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(quantity) as total_quantity,
                    SUM(subtotal) as total_revenue,
                    AVG(quantity) as avg_quantity_per_order,
                    MIN(unit_price) as min_price,
                    MAX(unit_price) as max_price,
                    AVG(unit_price) as avg_price
                 FROM " . $this->table_name . " oi
                 LEFT JOIN orders o ON oi.order_id = o.id
                 WHERE oi.product_id = ? AND o.status != 'cancelled'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $product_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get sales by date range
    function getSalesByDateRange($start_date, $end_date) {
        $query = "SELECT oi.*, p.name as product_name, p.category as product_category,
                         o.order_date, o.status as order_status
                 FROM " . $this->table_name . " oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 LEFT JOIN orders o ON oi.order_id = o.id
                 WHERE DATE(o.order_date) BETWEEN ? AND ? AND o.status != 'cancelled'
                 ORDER BY o.order_date DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $start_date);
        $stmt->bindParam(2, $end_date);
        $stmt->execute();

        return $stmt;
    }

    // Get daily sales summary
    function getDailySalesSummary($date = null) {
        if (!$date) {
            $date = date('Y-m-d');
        }

        $query = "SELECT 
                    p.name as product_name,
                    p.category as product_category,
                    SUM(oi.quantity) as total_quantity,
                    SUM(oi.subtotal) as total_revenue,
                    COUNT(DISTINCT oi.order_id) as total_orders
                 FROM " . $this->table_name . " oi
                 LEFT JOIN products p ON oi.product_id = p.id
                 LEFT JOIN orders o ON oi.order_id = o.id
                 WHERE DATE(o.order_date) = ? AND o.status != 'cancelled'
                 GROUP BY p.id, p.name, p.category
                 ORDER BY total_quantity DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $date);
        $stmt->execute();

        return $stmt;
    }

    // Update quantity and recalculate subtotal
    function updateQuantity($new_quantity) {
        $this->quantity = $new_quantity;
        $this->subtotal = $this->unit_price * $new_quantity;
        
        $query = "UPDATE " . $this->table_name . " 
                 SET quantity = :quantity, subtotal = :subtotal 
                 WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $this->quantity);
        $stmt->bindParam(':subtotal', $this->subtotal);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>