<?php
session_start();
include_once 'config/database.php';
include_once 'models/Order.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$database = new Database();
$db = $database->getConnection();

// Handle order submission
if ($_POST && isset($_POST['place_order'])) {
    if (!empty($_SESSION['cart'])) {
        // Create customer first (simplified - in real app, you'd have user registration)
        $customer_stmt = $db->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
        $customer_stmt->execute([$_POST['customer_name'], $_POST['customer_phone'], $_POST['customer_address']]);
        $customer_id = $db->lastInsertId();
        
        // Calculate total
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Create order
        $order = new Order($db);
        $order->customer_id = $customer_id;
        $order->total_amount = $total;
        $order->status = 'pending';
        $order->delivery_address = $_POST['customer_address'];
        $order->notes = $_POST['notes'] ?? '';
        
        if ($order->create()) {
            // Add order items
            $order_item = new OrderItem($db);
            foreach ($_SESSION['cart'] as $item) {
                $order_item->order_id = $order->id;
                $order_item->product_id = $item['id'];
                $order_item->quantity = $item['quantity'];
                $order_item->unit_price = $item['price'];
                $order_item->subtotal = $item['price'] * $item['quantity'];
                $order_item->create();
            }
            
            // Clear cart
            $_SESSION['cart'] = array();
            $success_message = "Order placed successfully! Order ID: #" . $order->id;
        } else {
            $error_message = "Failed to place order. Please try again.";
        }
    } else {
        $error_message = "Your cart is empty!";
    }
}

$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order - BrewMaster Café</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #8B4513;">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-coffee me-2"></i>BrewMaster Café
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active position-relative" href="order.php">
                            Order
                            <?php if(count($_SESSION['cart']) > 0): ?>
                                <span class="cart-badge"><?php echo array_sum(array_column($_SESSION['cart'], 'quantity')); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="text-center mb-5" style="color: #8B4513;">Your Order</h2>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Cart Section -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
                            <button class="btn btn-sm btn-outline-danger float-end" onclick="clearCart()">
                                <i class="fas fa-trash"></i> Clear Cart
                            </button>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($_SESSION['cart'])): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Your cart is empty</p>
                                <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                            </div>
                        <?php else: ?>
                            <div id="cart-items">
                                <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                                <div class="row align-items-center border-bottom py-3" data-item-id="<?php echo $item['id']; ?>">
                                    <div class="col-md-6">
                                        <h6 class="mb-1"><?php echo $item['name']; ?></h6>
                                        <small class="text-muted">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?> each</small>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="text" class="form-control text-center" value="<?php echo $item['quantity']; ?>" readonly>
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <strong>Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></strong>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-sm btn-outline-danger" onclick="removeItem(<?php echo $item['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-8"></div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <strong>Total: </strong>
                                                <strong id="cart-total">Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Customer Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="customer_name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" name="customer_phone" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Delivery Address *</label>
                                <textarea class="form-control" name="customer_address" rows="3" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Order Notes (Optional)</label>
                                <textarea class="form-control" name="notes" rows="2" placeholder="Any special instructions?"></textarea>
                            </div>
                            
                            <button type="submit" name="place_order" class="btn btn-success w-100 btn-lg" 
                                    <?php echo empty($_SESSION['cart']) ? 'disabled' : ''; ?>>
                                <i class="fas fa-check me-2"></i>Place Order
                                <?php if (!empty($_SESSION['cart'])): ?>
                                    - Rp <?php echo number_format($cart_total, 0, ',', '.'); ?>
                                <?php endif; ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateQuantity(id, change) {
            const currentQty = parseInt(document.querySelector(`[data-item-id="${id}"] input`).value);
            const newQty = currentQty + change;
            
            if (newQty <= 0) {
                removeItem(id);
                return;
            }
            
            fetch('cart_handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update&id=${id}&quantity=${newQty}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
        
        function removeItem(id) {
            if (confirm('Remove this item from cart?')) {
                fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=remove&id=${id}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }
        
        function clearCart() {
            if (confirm('Clear all items from cart?')) {
                fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=clear'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }
    </script>
</body>
</html> 