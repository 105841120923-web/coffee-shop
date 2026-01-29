<?php
// Cart Widget Component - can be included in any page
if (!isset($_SESSION)) {
    session_start();
}

$cart_items = $_SESSION['cart'] ?? [];
$cart_count = array_sum(array_column($cart_items, 'quantity'));
$cart_total = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $cart_items));
?>

<!-- Mini Cart Widget -->
<div class="cart-widget">
    <button class="cart-toggle" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
        <i class="fas fa-shopping-bag"></i>
        <?php if ($cart_count > 0): ?>
            <span class="cart-badge"><?php echo $cart_count; ?></span>
        <?php endif; ?>
    </button>
</div>

<!-- Cart Offcanvas -->
<div class="offcanvas offcanvas-end cart-offcanvas" tabindex="-1" id="cartOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">
            <i class="fas fa-shopping-bag me-2"></i>
            Your Cart (<?php echo $cart_count; ?> items)
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    
    <div class="offcanvas-body">
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart-widget">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h6>Your cart is empty</h6>
                <p>Add some delicious items from our menu!</p>
                <a href="menu.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-book-open me-1"></i>Browse Menu
                </a>
            </div>
        <?php else: ?>
            <div class="cart-items-widget">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item-widget">
                    <div class="item-image-widget">
                        <img src="/placeholder.svg?height=50&width=50&text=<?php echo urlencode($item['name']); ?>" 
                             alt="<?php echo $item['name']; ?>">
                    </div>
                    <div class="item-details-widget">
                        <h6 class="item-name-widget"><?php echo $item['name']; ?></h6>
                        <div class="item-price-widget">
                            Rp <?php echo number_format($item['price'], 0, ',', '.'); ?> x <?php echo $item['quantity']; ?>
                        </div>
                        <div class="item-total-widget">
                            Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <button class="btn-remove-widget" onclick="removeItemFromWidget('<?php echo $item['id']; ?>')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary-widget">
                <div class="summary-row-widget">
                    <span>Subtotal:</span>
                    <span>Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></span>
                </div>
                <div class="summary-row-widget">
                    <span>Delivery:</span>
                    <span>Rp 10,000</span>
                </div>
                <div class="summary-row-widget total-row-widget">
                    <span>Total:</span>
                    <span>Rp <?php echo number_format($cart_total + 10000, 0, ',', '.'); ?></span>
                </div>
            </div>
            
            <div class="cart-actions-widget">
                <a href="order.php" class="btn btn-primary btn-block">
                    <i class="fas fa-shopping-cart me-2"></i>View Cart & Checkout
                </a>
                <button class="btn btn-outline-danger btn-sm mt-2" onclick="clearCartFromWidget()">
                    <i class="fas fa-trash me-1"></i>Clear Cart
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Cart Widget Styles */
.cart-widget {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 1040;
}

.cart-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
    color: var(--white);
    font-size: 1.5rem;
    box-shadow: 0 8px 25px rgba(139, 69, 19, 0.3);
    cursor: pointer;
    transition: var(--transition);
    position: relative;
}

.cart-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 35px rgba(139, 69, 19, 0.4);
}

.cart-toggle .cart-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--gold);
    color: var(--white);
    border-radius: 50%;
    width: 25px;
    height: 25px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    animation: pulse 2s infinite;
}

.cart-offcanvas {
    width: 400px !important;
}

.cart-offcanvas .offcanvas-header {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
}

.empty-cart-widget {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--text-light);
}

.empty-cart-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.cart-items-widget {
    max-height: 400px;
    overflow-y: auto;
}

.cart-item-widget {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border-bottom: 1px solid var(--light-brown);
    position: relative;
}

.item-image-widget img {
    width: 50px;
    height: 50px;
    border-radius: var(--border-radius);
    object-fit: cover;
}

.item-details-widget {
    flex: 1;
}

.item-name-widget {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 0.25rem;
}

.item-price-widget {
    font-size: 0.8rem;
    color: var(--text-light);
    margin-bottom: 0.25rem;
}

.item-total-widget {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--primary-color);
}

.btn-remove-widget {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    width: 20px;
    height: 20px;
    border: none;
    background: var(--gold);
    color: var(--white);
    border-radius: 50%;
    font-size: 0.7rem;
    cursor: pointer;
    transition: var(--transition);
}

.btn-remove-widget:hover {
    background: #dc3545;
    transform: scale(1.1);
}

.cart-summary-widget {
    padding: 1rem;
    background: var(--cream);
    margin: 1rem 0;
    border-radius: var(--border-radius);
}

.summary-row-widget {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.total-row-widget {
    font-weight: 600;
    font-size: 1rem;
    color: var(--primary-color);
    border-top: 1px solid var(--light-brown);
    padding-top: 0.5rem;
    margin-top: 0.5rem;
}

.cart-actions-widget .btn-block {
    width: 100%;
}

@media (max-width: 768px) {
    .cart-offcanvas {
        width: 100% !important;
    }
    
    .cart-widget {
        bottom: 1rem;
        right: 1rem;
    }
    
    .cart-toggle {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
}
</style>

<script>
// Cart Widget JavaScript Functions
function removeItemFromWidget(id) {
    if (!confirm('Remove this item from cart?')) {
        return;
    }
    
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
            // Reload the page to update the cart widget
            location.reload();
        } else {
            alert(data.message || 'Failed to remove item');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error removing item');
    });
}

function clearCartFromWidget() {
    if (!confirm('Clear all items from cart?')) {
        return;
    }
    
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
            // Reload the page to update the cart widget
            location.reload();
        } else {
            alert(data.message || 'Failed to clear cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error clearing cart');
    });
}
</script>
