<?php
session_start();
include_once 'config/database.php';
include_once 'models/Product.php';
include_once 'models/Order.php';

$database = new Database();
$db = $database->getConnection();

// Handle form submissions
$success_message = '';
$error_message = '';

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_product':
                $product = new Product($db);
                $product->name = $_POST['name'];
                $product->description = $_POST['description'];
                $product->price = $_POST['price'];
                $product->category = $_POST['category'];
                $product->stock = $_POST['stock'];
                $product->image_url = $_POST['image_url'];
                
                if ($product->create()) {
                    $success_message = "Product added successfully!";
                } else {
                    $error_message = "Failed to add product.";
                }
                break;
                
            case 'update_product':
                $product = new Product($db);
                $product->id = $_POST['product_id'];
                $product->name = $_POST['name'];
                $product->description = $_POST['description'];
                $product->price = $_POST['price'];
                $product->category = $_POST['category'];
                $product->stock = $_POST['stock'];
                $product->image_url = $_POST['image_url'];
                
                if ($product->update()) {
                    $success_message = "Product updated successfully!";
                } else {
                    $error_message = "Failed to update product.";
                }
                break;
                
            case 'delete_product':
                $product = new Product($db);
                $product->id = $_POST['product_id'];
                
                if ($product->delete()) {
                    $success_message = "Product deleted successfully!";
                } else {
                    $error_message = "Failed to delete product.";
                }
                break;
                
            case 'update_status':
                $order = new Order($db);
                $order->id = $_POST['order_id'];
                $order->status = $_POST['status'];
                
                if ($order->updateStatus()) {
                    $success_message = "Order status updated successfully!";
                } else {
                    $error_message = "Failed to update order status.";
                }
                break;
        }
    }
}

// Get data for dashboard
$product = new Product($db);
$products_stmt = $product->read();
$products = $products_stmt->fetchAll(PDO::FETCH_ASSOC);

$order = new Order($db);
$orders_stmt = $order->read();
$orders = $orders_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get customers
$customers_stmt = $db->prepare("SELECT c.*, COUNT(o.id) as total_orders, COALESCE(SUM(o.total_amount), 0) as total_spent 
                               FROM customers c 
                               LEFT JOIN orders o ON c.id = o.customer_id 
                               GROUP BY c.id 
                               ORDER BY total_spent DESC");
$customers_stmt->execute();
$customers = $customers_stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$total_products = count($products);
$total_orders = count($orders);
$total_revenue = array_sum(array_column($orders, 'total_amount'));
$total_customers = count($customers);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BrewMaster Café</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #8B4513;">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-coffee me-2"></i>BrewMaster Café - Admin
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
                        <a class="nav-link" href="order.php">Order</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="text-center mb-5" style="color: #8B4513;">Admin Dashboard</h2>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-box fa-2x mb-3" style="color: #8B4513;"></i>
                        <h5>Total Products</h5>
                        <h3 class="text-primary"><?php echo $total_products; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-shopping-cart fa-2x mb-3" style="color: #8B4513;"></i>
                        <h5>Total Orders</h5>
                        <h3 class="text-success"><?php echo $total_orders; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-2x mb-3" style="color: #8B4513;"></i>
                        <h5>Total Customers</h5>
                        <h3 class="text-info"><?php echo $total_customers; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-money-bill fa-2x mb-3" style="color: #8B4513;"></i>
                        <h5>Total Revenue</h5>
                        <h3 class="text-warning">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button">
                    <i class="fas fa-box me-2"></i>Products
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button">
                    <i class="fas fa-shopping-cart me-2"></i>Orders
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="customers-tab" data-bs-toggle="tab" data-bs-target="#customers" type="button">
                    <i class="fas fa-users me-2"></i>Customers
                </button>
            </li>
        </ul>

        <div class="tab-content" id="adminTabsContent">
            <!-- Products Tab -->
            <div class="tab-pane fade show active" id="products" role="tabpanel">
                <!-- Add Product Form -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Add New Product</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="add_product">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name *</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Price *</label>
                                        <input type="number" class="form-control" name="price" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category *</label>
                                        <select class="form-select" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="Hot Coffee">Hot Coffee</option>
                                            <option value="Cold Coffee">Cold Coffee</option>
                                            <option value="Pastry">Pastry</option>
                                            <option value="Food">Food</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Stock</label>
                                        <input type="number" class="form-control" name="stock" value="0">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Image URL</label>
                                        <input type="url" class="form-control" name="image_url">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Product
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Products List -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Products List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($products as $product_item): ?>
                                    <tr>
                                        <td><?php echo $product_item['name']; ?></td>
                                        <td><span class="badge bg-secondary"><?php echo $product_item['category']; ?></span></td>
                                        <td>Rp <?php echo number_format($product_item['price'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if($product_item['stock'] <= 5): ?>
                                                <span class="badge bg-warning"><?php echo $product_item['stock']; ?></span>
                                            <?php else: ?>
                                                <?php echo $product_item['stock']; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($product_item['is_active']): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editProduct(<?php echo htmlspecialchars(json_encode($product_item)); ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                <input type="hidden" name="action" value="delete_product">
                                                <input type="hidden" name="product_id" value="<?php echo $product_item['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders Tab -->
            <div class="tab-pane fade" id="orders" role="tabpanel">
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Recent Orders</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Phone</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($orders as $order_item): ?>
                                    <tr>
                                        <td>#<?php echo $order_item['id']; ?></td>
                                        <td><?php echo $order_item['customer_name'] ?: 'Guest'; ?></td>
                                        <td><?php echo $order_item['customer_phone'] ?: '-'; ?></td>
                                        <td>Rp <?php echo number_format($order_item['total_amount'], 0, ',', '.'); ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="order_id" value="<?php echo $order_item['id']; ?>">
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="pending" <?php echo ($order_item['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="processing" <?php echo ($order_item['status'] == 'processing') ? 'selected' : ''; ?>>Processing</option>
                                                    <option value="completed" <?php echo ($order_item['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="cancelled" <?php echo ($order_item['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($order_item['order_date'])); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info" onclick="viewOrderDetails(<?php echo $order_item['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customers Tab -->
            <div class="tab-pane fade" id="customers" role="tabpanel">
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Customer List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Total Orders</th>
                                        <th>Total Spent</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($customers as $customer): ?>
                                    <tr>
                                        <td><?php echo $customer['name']; ?></td>
                                        <td><?php echo $customer['email'] ?: '-'; ?></td>
                                        <td><?php echo $customer['phone']; ?></td>
                                        <td><?php echo $customer['total_orders']; ?></td>
                                        <td>Rp <?php echo number_format($customer['total_spent'], 0, ',', '.'); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($customer['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editProductForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_product">
                        <input type="hidden" name="product_id" id="edit_product_id">
                        
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" id="edit_name" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Price</label>
                                    <input type="number" class="form-control" name="price" id="edit_price" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Stock</label>
                                    <input type="number" class="form-control" name="stock" id="edit_stock">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category" id="edit_category" required>
                                <option value="Hot Coffee">Hot Coffee</option>
                                <option value="Cold Coffee">Cold Coffee</option>
                                <option value="Pastry">Pastry</option>
                                <option value="Food">Food</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Image URL</label>
                            <input type="url" class="form-control" name="image_url" id="edit_image_url">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editProduct(product) {
            document.getElementById('edit_product_id').value = product.id;
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_price').value = product.price;
            document.getElementById('edit_stock').value = product.stock;
            document.getElementById('edit_category').value = product.category;
            document.getElementById('edit_description').value = product.description || '';
            document.getElementById('edit_image_url').value = product.image_url || '';
            
            new bootstrap.Modal(document.getElementById('editProductModal')).show();
        }
        
        function viewOrderDetails(orderId) {
            // You can implement order details view here
            alert('Order details for Order #' + orderId + ' - Feature coming soon!');
        }
    </script>
</body>
</html>