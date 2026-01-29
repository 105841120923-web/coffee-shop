<?php
// Quick Add Buttons Component for popular items
if (!isset($_SESSION)) {
    session_start();
}

// Get popular products (you can modify this query based on your needs)
include_once 'config/database.php';
include_once 'models/Product.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$popular_stmt = $product->getFeatured(4);
$popular_products = $popular_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Quick Add Floating Buttons -->
<div class="quick-add-container">
    <div class="quick-add-toggle" onclick="toggleQuickAdd()">
        <i class="fas fa-plus"></i>
        <span class="quick-add-text">Quick Add</span>
    </div>
    
    <div class="quick-add-menu" id="quickAddMenu">
        <?php foreach ($popular_products as $index => $product_item): ?>
        <div class="quick-add-item" style="--delay: <?php echo $index * 0.1; ?>s">
            <button class="quick-add-btn" 
                    data-id="<?php echo $product_item['id']; ?>"
                    data-name="<?php echo $product_item['name']; ?>"
                    data-price="<?php echo $product_item['price']; ?>"
                    onclick="quickAddToCart(this)"
                    title="<?php echo $product_item['name']; ?> - Rp <?php echo number_format($product_item['price'], 0, ',', '.'); ?>">
                <img src="<?php echo $product_item['image_url'] ?: '/placeholder.svg?height=40&width=40&text=' . urlencode($product_item['name']); ?>" 
                     alt="<?php echo $product_item['name']; ?>">
                <span class="quick-add-name"><?php echo substr($product_item['name'], 0, 10) . '...'; ?></span>
                <span class="quick-add-price">Rp <?php echo number_format($product_item['price'], 0, ',', '.'); ?></span>
            </button>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
/* Quick Add Styles */
.quick-add-container {
    position: fixed;
    bottom: 2rem;
    left: 2rem;
    z-index: 1035;
}

.quick-add-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--secondary-color), var(--gold));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 1.5rem;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(210, 105, 30, 0.3);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.quick-add-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 35px rgba(210, 105, 30, 0.4);
}

.quick-add-text {
    position: absolute;
    font-size: 0.8rem;
    font-weight: 600;
    opacity: 0;
    transition: var(--transition);
    white-space: nowrap;
}

.quick-add-toggle:hover .quick-add-text {
    opacity: 1;
}

.quick-add-toggle:hover i {
    opacity: 0;
}

.quick-add-menu {
    position: absolute;
    bottom: 80px;
    left: 0;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    transition: var(--transition);
}

.quick-add-menu.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.quick-add-item {
    animation: slideInLeft 0.3s ease-out forwards;
    animation-delay: var(--delay);
    opacity: 0;
}

.quick-add-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    background: var(--white);
    border: none;
    border-radius: 50px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: var(--transition);
    min-width: 200px;
    text-align: left;
}

.quick-add-btn:hover {
    transform: translateX(10px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
}

.quick-add-btn img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

.quick-add-name {
    font-weight: 600;
    color: var(--primary-color);
    font-size: 0.9rem;
}

.quick-add-price {
    margin-left: auto;
    font-weight: 600;
    color: var(--secondary-color);
    font-size: 0.8rem;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@media (max-width: 768px) {
    .quick-add-container {
        bottom: 1rem;
        left: 1rem;
    }
    
    .quick-add-toggle {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
    
    .quick-add-btn {
        min-width: 180px;
        padding: 0.5rem 0.75rem;
    }
    
    .quick-add-name {
        font-size: 0.8rem;
    }
    
    .quick-add-price {
        font-size: 0.7rem;
    }
}
</style>

<script>
let quickAddOpen = false;

function toggleQuickAdd() {
    const menu = document.getElementById('quickAddMenu');
    quickAddOpen = !quickAddOpen;
    
    if (quickAddOpen) {
        menu.classList.add('active');
    } else {
        menu.classList.remove('active');
    }
}

function quickAddToCart(button) {
    const productId = button.dataset.id;
    const productName = button.dataset.name;
    const productPrice = button.dataset.price;
    
    // Add loading state
    const originalContent = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    button.disabled = true;
    
    fetch('cart_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&id=${productId}&name=${encodeURIComponent(productName)}&price=${productPrice}&quantity=1`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success state
            button.innerHTML = '<i class="fas fa-check"></i> Added!';
            button.style.background = '#28a745';
            button.style.color = 'white';
            
            // Update cart badge
            if (window.CoffeeShop) {
                window.CoffeeShop.updateCartBadge();
            }
            
            // Show notification
            if (window.CoffeeShop) {
                window.CoffeeShop.showNotification(`${productName} added to cart!`, 'success');
            }
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.style.background = '';
                button.style.color = '';
                button.disabled = false;
            }, 2000);
        } else {
            // Show error
            if (window.CoffeeShop) {
                window.CoffeeShop.showNotification(data.message || 'Failed to add item', 'danger');
            }
            
            button.innerHTML = originalContent;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        if (window.CoffeeShop) {
            window.CoffeeShop.showNotification('Network error. Please try again.', 'danger');
        }
        
        button.innerHTML = originalContent;
        button.disabled = false;
    });
}

// Close quick add menu when clicking outside
document.addEventListener('click', function(event) {
    const container = document.querySelector('.quick-add-container');
    if (container && !container.contains(event.target) && quickAddOpen) {
        toggleQuickAdd();
    }
});
</script>
