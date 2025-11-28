<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Get user ID or session ID
$user_id = is_logged_in() ? $_SESSION['user_id'] : null;
$session_id = $user_id ? null : get_session_id();

// Get cart items
$cart_items = get_cart_items($user_id, $session_id);

// Calculate totals
$subtotal = 0;
$tax_rate = floatval(get_site_setting('tax_rate', 8.25)) / 100;
$shipping_rate = floatval(get_site_setting('shipping_rate', 9.99));

foreach ($cart_items as $item) {
    $item_price = $item['base_price'] + $item['price_adjustment'];
    $subtotal += $item_price * $item['quantity'];
}

$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $tax_amount + ($subtotal > 50 ? 0 : $shipping_rate); // Free shipping over $50

// Get flash message
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - MetalTees</title>
    <meta name="csrf-token" content="<?= generate_csrf_token() ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span><i class="fas fa-gift"></i> Free shipping on orders over $50!</span>
                </div>
                <div class="col-md-6 text-end">
                    <?php if (is_logged_in()): ?>
                        <a href="user/profile.php"><i class="fas fa-user"></i> My Account</a>
                        <span class="mx-2">|</span>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php else: ?>
                        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <span class="mx-2">|</span>
                        <a href="register.php"><i class="fas fa-user-plus"></i> Join</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center py-3">
                <div class="col-md-3">
                    <a href="index.php" class="logo-text">
                        <span class="logo-metal">Metal</span><span class="logo-tees">Tees</span>
                    </a>
                </div>
                <div class="col-md-6">
                    <ul class="header-menu d-flex justify-content-center">
                        <li><a href="products.php">Shop</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="track-order.php">Track Order</a></li>
                    </ul>
                </div>
                <div class="col-md-3 text-end">
                    <a href="cart.php" class="btn btn-outline-metal">
                        <i class="fas fa-shopping-cart"></i> Cart 
                        <span class="badge bg-danger cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-2">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
            </ol>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Cart Content -->
    <section class="py-5">
        <div class="container">
            <h1 class="text-metal mb-4">Shopping Cart</h1>

            <?php if (!empty($cart_items)): ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="metal-card p-4">
                        <?php foreach ($cart_items as $item): ?>
                        <?php 
                        $item_price = $item['base_price'] + $item['price_adjustment'];
                        $item_total = $item_price * $item['quantity'];
                        ?>
                        <div class="cart-item border-bottom py-3" data-cart-id="<?= $item['id'] ?>">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="<?= $item['image_url'] ?: 'images/placeholder.jpg' ?>" 
                                         class="img-fluid rounded" alt="<?= htmlspecialchars($item['product_name']) ?>"
                                         style="height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-1"><?= htmlspecialchars($item['product_name']) ?></h6>
                                    <small class="text-muted">
                                        Size: <?= $item['size'] ?> | Color: <?= ucfirst($item['color']) ?>
                                    </small><br>
                                    <small class="text-muted">SKU: <?= $item['sku'] ?></small>
                                </div>
                                <div class="col-md-2">
                                    <span class="fw-bold"><?= format_price($item_price) ?></span>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control cart-quantity" 
                                           value="<?= $item['quantity'] ?>" min="1" max="10"
                                           data-cart-id="<?= $item['id'] ?>">
                                </div>
                                <div class="col-md-1">
                                    <span class="fw-bold"><?= format_price($item_total) ?></span>
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-outline-danger btn-sm remove-from-cart" 
                                            data-cart-id="<?= $item['id'] ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <div class="mt-3">
                            <a href="products.php" class="btn btn-outline-metal">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="metal-card p-4">
                        <h5 class="text-metal mb-3">Order Summary</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span class="cart-subtotal"><?= format_price($subtotal) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (<?= number_format($tax_rate * 100, 2) ?>%):</span>
                            <span><?= format_price($tax_amount) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>
                                <?php if ($subtotal > 50): ?>
                                    <span class="text-success">FREE</span>
                                <?php else: ?>
                                    <?= format_price($shipping_rate) ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <?php if ($subtotal <= 50): ?>
                        <div class="alert alert-info small">
                            Add <?= format_price(50 - $subtotal) ?> more for free shipping!
                        </div>
                        <?php endif; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="cart-total"><?= format_price($total) ?></strong>
                        </div>
                        
                        <?php if (is_logged_in()): ?>
                        <a href="checkout.php" class="btn btn-metal w-100 mb-2">
                            <i class="fas fa-credit-card"></i> Proceed to Checkout
                        </a>
                        <?php else: ?>
                        <a href="login.php?redirect=checkout.php" class="btn btn-metal w-100 mb-2">
                            <i class="fas fa-sign-in-alt"></i> Login to Checkout
                        </a>
                        <a href="register.php" class="btn btn-outline-metal w-100 mb-2">
                            <i class="fas fa-user-plus"></i> Create Account
                        </a>
                        <?php endif; ?>
                        
                        <!-- PayPal Express Checkout Button -->
                        <div id="paypal-button-container" class="mt-2"></div>
                    </div>
                </div>
            </div>

            <?php else: ?>
            <!-- Empty Cart -->
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">Your cart is empty</h3>
                <p class="text-muted">Add some products to your cart to get started.</p>
                <a href="products.php" class="btn btn-metal">
                    <i class="fas fa-shopping-bag"></i> Start Shopping
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <!-- About Section -->
                <div class="col-md-3 footer-section">
                    <h5>About MetalTees</h5>
                    <p class="text-muted">We are passionate about creating premium quality t-shirts with modern designs that combine comfort, style, and durability.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-2 footer-section">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="products.php">Shop</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="track-order.php">Track Order</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div class="col-md-3 footer-section">
                    <h5>Customer Service</h5>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Size Guide</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Contact Information -->
                <div class="col-md-4 footer-section">
                    <h5>Contact</h5>
                    <ul>
                        <li><i class="fas fa-map-marker-alt me-2"></i>123 Fashion Street, New York, NY 10001</li>
                        <li><i class="fas fa-phone me-2"></i>+1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope me-2"></i>info@metaltees.com</li>
                        <li class="mt-2"><i class="fas fa-clock me-2"></i>Mon - Fri: 9AM - 6PM</li>
                        <li>Saturday: 10AM - 4PM | Sunday: Closed</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="copyright">
            <div class="container">
                <div class="text-center mt-0">
                    <div>
                        <span>© 2025 MetalTees. All rights reserved.</span>
                        <span class="text-white"> | Developed by </span>
                        <a href="https://rivertheme.com" class="fw-semibold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- PayPal SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=<?= PAYPAL_CLIENT_ID ?>&currency=USD"></script>
    <!-- Custom JS -->
    <script src="js/main.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize PayPal button if cart has items
            <?php if (!empty($cart_items)): ?>
            initializePayPalButton();
            <?php endif; ?>
        });
        
        function initializePayPalButton() {
            paypal.Buttons({
                createOrder: function(data, actions) {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: '<?= number_format($total, 2, '.', '') ?>'
                            }
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    return actions.order.capture().then(function(details) {
                        // Redirect to order confirmation
                        window.location.href = 'order-confirmation.php?paypal_order_id=' + data.orderID;
                    });
                },
                onError: function(err) {
                    console.error('PayPal error:', err);
                    alert('An error occurred with PayPal. Please try again.');
                }
            }).render('#paypal-button-container');
        }
    </script>
</body>
</html>

