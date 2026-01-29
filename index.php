<?php
session_start();
include_once 'config/database.php';
include_once 'models/Product.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$stmt = $product->read();
$featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$featured_products = array_slice($featured_products, 0, 6);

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
    <title>BrewMaster Café - Premium Coffee Experience</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/coffee-theme.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top coffee-navbar">
        <div class="container">
            <a class="navbar-brand coffee-brand" href="index.php">
                <div class="brand-container">
                    <div class="coffee-icon">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div class="brand-text">
                        <span class="brand-name">BrewMaster</span>
                        <span class="brand-subtitle">Café</span>
                    </div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="menu.php">
                            <i class="fas fa-book-open me-1"></i>Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="order.php">
                            <i class="fas fa-shopping-bag me-1"></i>Order
                            <?php if(count($_SESSION['cart']) > 0): ?>
                                <span class="cart-badge"><?php echo array_sum(array_column($_SESSION['cart'], 'quantity')); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">
                            <i class="fas fa-cog me-1"></i>Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="coffee-beans-bg"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="hero-badge">
                            <i class="fas fa-star"></i>
                            <span>Premium Quality Since 2020</span>
                        </div>
                        <h1 class="hero-title">
                            Welcome to
                            <span class="highlight">BrewMaster</span>
                            <span class="subtitle">Café</span>
                        </h1>
                        <p class="hero-description">
                            Experience the perfect blend of premium coffee beans, exceptional service, 
                            and cozy atmosphere. Every cup tells a story of passion and craftsmanship.
                        </p>
                        <div class="hero-buttons">
                            <a href="menu.php" class="btn btn-primary btn-hero">
                                <i class="fas fa-book-open me-2"></i>
                                Explore Menu
                            </a>
                            <a href="order.php" class="btn btn-outline-light btn-hero">
                                <i class="fas fa-shopping-bag me-2"></i>
                                Order Now
                            </a>
                        </div>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <div class="stat-number">500+</div>
                                <div class="stat-label">Happy Customers</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">15+</div>
                                <div class="stat-label">Coffee Varieties</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">5★</div>
                                <div class="stat-label">Rating</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <div class="coffee-cup-container">
                            <img src="/placeholder.svg?height=600&width=500" 
                                 alt="Premium Coffee" class="hero-coffee-img">
                            <div class="steam-effect">
                                <div class="steam steam-1"></div>
                                <div class="steam steam-2"></div>
                                <div class="steam steam-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="scroll-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header text-center">
                <div class="section-badge">
                    <i class="fas fa-crown"></i>
                    <span>Our Specialties</span>
                </div>
                <h2 class="section-title">Featured Products</h2>
                <p class="section-description">
                    Discover our most beloved coffee creations, carefully crafted by our expert baristas
                </p>
            </div>

            <div class="row">
                <?php foreach($featured_products as $index => $product_item): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="product-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="product-image-container">
                            <img src="<?php echo $product_item['image_url'] ?: '/placeholder.svg?height=300&width=300' . strtolower($product_item['name']) . ' coffee'; ?>" 
                                 class="product-image" alt="<?php echo $product_item['name']; ?>">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <button class="btn-quick-view" title="Quick View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-favorite" title="Add to Favorites">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-badge">
                                <span class="badge-category"><?php echo $product_item['category']; ?></span>
                            </div>
                            <?php if($product_item['stock'] <= 5 && $product_item['stock'] > 0): ?>
                                <div class="stock-badge">
                                    <span class="badge-stock">Limited Stock</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-content">
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-text">(4.9)</span>
                            </div>
                            
                            <h3 class="product-title"><?php echo $product_item['name']; ?></h3>
                            <p class="product-description"><?php echo $product_item['description']; ?></p>
                            
                            <div class="product-footer">
                                <div class="price-container">
                                    <span class="price">Rp <?php echo number_format($product_item['price'], 0, ',', '.'); ?></span>
                                    <span class="price-label">per cup</span>
                                </div>
                                
                                <button class="btn-add-to-cart add-to-cart" 
                                        data-id="<?php echo $product_item['id']; ?>"
                                        data-name="<?php echo $product_item['name']; ?>"
                                        data-price="<?php echo $product_item['price']; ?>"
                                        <?php echo ($product_item['stock'] <= 0) ? 'disabled' : ''; ?>>
                                    <?php if($product_item['stock'] <= 0): ?>
                                        <i class="fas fa-times me-2"></i>Out of Stock
                                    <?php else: ?>
                                        <i class="fas fa-plus me-2"></i>Add to Cart
                                    <?php endif; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-5">
                <a href="menu.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-th-large me-2"></i>
                    View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- Coffee Process Section -->
    <section class="process-section">
        <div class="container">
            <div class="section-header text-center">
                <div class="section-badge">
                    <i class="fas fa-seedling"></i>
                    <span>Our Process</span>
                </div>
                <h2 class="section-title">From Bean to Cup</h2>
                <p class="section-description">
                    Every cup of coffee goes through our meticulous process to ensure the perfect taste
                </p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h4 class="process-title">Select</h4>
                        <p class="process-description">Premium beans sourced from the finest coffee farms worldwide</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-icon">
                            <i class="fas fa-fire"></i>
                        </div>
                        <h4 class="process-title">Roast</h4>
                        <p class="process-description">Expertly roasted to perfection using traditional methods</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-icon">
                            <i class="fas fa-mortar-pestle"></i>
                        </div>
                        <h4 class="process-title">Grind</h4>
                        <p class="process-description">Freshly ground moments before brewing for maximum flavor</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-icon">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <h4 class="process-title">Brew</h4>
                        <p class="process-description">Carefully brewed by our skilled baristas with love and precision</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="info-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4 class="info-title">Opening Hours</h4>
                            <p class="info-description">
                                Monday - Friday: 7:00 AM - 10:00 PM<br>
                                Weekend: 8:00 AM - 11:00 PM
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4 class="info-title">Visit Us</h4>
                            <p class="info-description">
                                Jl. Sudirman No. 123<br>
                                Jakarta Pusat, Indonesia
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h4 class="info-title">Contact</h4>
                            <p class="info-description">
                                Phone: +62 21 1234 5678<br>
                                Email: hello@brewmaster.cafe
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="coffee-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">
                        <div class="brand-container">
                            <div class="coffee-icon">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <div class="brand-text">
                                <span class="brand-name">BrewMaster</span>
                                <span class="brand-subtitle">Café</span>
                            </div>
                        </div>
                        <p class="footer-description">
                            Crafting exceptional coffee experiences since 2020. 
                            Every cup is a journey of flavor and passion.
                        </p>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Menu</h5>
                    <ul class="footer-links">
                        <li><a href="menu.php">Hot Coffee</a></li>
                        <li><a href="menu.php">Cold Coffee</a></li>
                        <li><a href="menu.php">Pastries</a></li>
                        <li><a href="menu.php">Food</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Company</h5>
                    <ul class="footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Our Story</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="footer-title">Newsletter</h5>
                    <p class="footer-newsletter-text">Subscribe to get updates on new products and offers</p>
                    <form class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Enter your email">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row">
                <div class="col-md-6">
                    <p class="footer-copyright">
                        &copy; 2024 BrewMaster Café. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="footer-links-inline">
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Service</a>
                        <a href="#">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="cartToast" class="toast coffee-toast" role="alert">
            <div class="toast-header">
                <i class="fas fa-shopping-cart me-2 text-primary"></i>
                <strong class="me-auto">Cart Updated</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                <i class="fas fa-check-circle me-2 text-success"></i>
                Item added to cart successfully!
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-content">
            <div class="coffee-loader">
                <div class="coffee-cup">
                    <i class="fas fa-coffee"></i>
                </div>
                <div class="loading-text">Brewing your experience...</div>
            </div>
        </div>
    </div>

    <?php include 'components/quick-add-buttons.php'; ?>
    <?php include 'components/cart-widget.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/coffee-theme.js"></script>
</body>
</html>
