<?php
session_start();
include_once 'config/database.php';
include_once 'models/Product.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

// Handle search and filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

if (!empty($search)) {
    $stmt = $product->search($search);
} elseif (!empty($category)) {
    $stmt = $product->readByCategory($category);
} else {
    $stmt = $product->read();
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$categories_stmt = $db->prepare("SELECT DISTINCT category FROM products WHERE is_active = 1");
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - BrewMaster Café</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .card-hover:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
        .price {
            color: #D2691E;
            font-weight: bold;
            font-size: 1.2rem;
        }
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
                        <a class="nav-link active" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="order.php">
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
        <h2 class="text-center mb-5" style="color: #8B4513;">Our Menu</h2>

        <!-- Search and Filter -->
        <div class="row mb-4">
            <div class="col-md-8">
                <form method="GET" class="d-flex">
                    <input class="form-control me-2" type="search" name="search" 
                           placeholder="Search menu items..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            <div class="col-md-4">
                <form method="GET">
                    <select class="form-select" name="category" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo ($category == $cat) ? 'selected' : ''; ?>>
                                <?php echo $cat; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row">
            <?php if(empty($products)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No products found.</p>
                </div>
            <?php else: ?>
                <?php foreach($products as $product_item): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100 card-hover shadow">
                        <img src="<?php echo $product_item['image_url'] ?: 'https://via.placeholder.com/300x200?text=Coffee'; ?>" 
                             class="card-img-top" alt="<?php echo $product_item['name']; ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="card-title"><?php echo $product_item['name']; ?></h6>
                                <span class="badge bg-secondary"><?php echo $product_item['category']; ?></span>
                            </div>
                            <p class="card-text flex-grow-1 small"><?php echo $product_item['description']; ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="price">Rp <?php echo number_format($product_item['price'], 0, ',', '.'); ?></span>
                                <small class="text-muted">Stock: <?php echo $product_item['stock']; ?></small>
                            </div>
                            <button class="btn btn-sm btn-primary add-to-cart" 
                                    style="background-color: #8B4513; border-color: #8B4513;"
                                    data-id="<?php echo $product_item['id']; ?>"
                                    data-name="<?php echo $product_item['name']; ?>"
                                    data-price="<?php echo $product_item['price']; ?>"
                                    <?php echo ($product_item['stock'] <= 0) ? 'disabled' : ''; ?>>
                                <?php echo ($product_item['stock'] <= 0) ? 'Out of Stock' : 'Add to Cart'; ?>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="cartToast" class="toast" role="alert">
            <div class="toast-header">
                <i class="fas fa-shopping-cart me-2"></i>
                <strong class="me-auto">Cart Updated</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                Item added to cart successfully!
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            const toast = new bootstrap.Toast(document.getElementById('cartToast'));

            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.id;
                    const productName = this.dataset.name;
                    const productPrice = this.dataset.price;

                    // Send AJAX request to add item to cart
                    fetch('cart_handler.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `action=add&id=${productId}&name=${encodeURIComponent(productName)}&price=${productPrice}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            toast.show();
                            // Update cart badge
                            updateCartBadge();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
                });
            });

            function updateCartBadge() {
                fetch('cart_handler.php?action=count')
                .then(response => response.json())
                .then(data => {
                    const badge = document.querySelector('.cart-badge');
                    if (data.count > 0) {
                        if (badge) {
                            badge.textContent = data.count;
                        } else {
                            // Create badge if doesn't exist
                            const orderLink = document.querySelector('a[href="order.php"]');
                            const newBadge = document.createElement('span');
                            newBadge.className = 'cart-badge';
                            newBadge.textContent = data.count;
                            orderLink.appendChild(newBadge);
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>