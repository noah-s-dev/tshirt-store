<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Get categories for navigation
$categories = get_categories();

// Get flash message if any
$flash = get_flash_message();

$errors = [];
$order = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $order_number = sanitize_input($_POST['order_number'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        
        if (empty($order_number)) {
            $errors[] = 'Please enter your order number.';
        }
        
        if (empty($email)) {
            $errors[] = 'Please enter your email address.';
        } elseif (!validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        if (empty($errors)) {
            // Look up order in database
            $order = $db->fetch(
                "SELECT o.*, u.email as user_email 
                 FROM orders o 
                 LEFT JOIN users u ON o.user_id = u.id 
                 WHERE o.order_number = ? AND (o.guest_email = ? OR u.email = ?)",
                [$order_number, $email, $email]
            );
            
            if (!$order) {
                $errors[] = 'Order not found. Please check your order number and email address.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order - MetalTees</title>
    <meta name="description" content="Track your MetalTees order status and shipping information with your order number.">
    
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
                        <li><a href="track-order.php" class="active">Track Order</a></li>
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

    <!-- Flash Message -->
    <?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Page Header -->
    <section class="hero-section-simple">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Track Your Order</h1>
                <p class="hero-subtitle">Enter your order details to check the status and shipping information</p>
            </div>
        </div>
    </section>

    <!-- Track Order Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <?php if (!$order): ?>
                    <!-- Order Lookup Form -->
                    <div class="metal-card p-4 mb-4">
                        <h3 class="text-metal mb-4">Find Your Order</h3>
                        
                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            
                            <div class="mb-3">
                                <label for="order_number" class="form-label">Order Number *</label>
                                <input type="text" class="form-control" id="order_number" name="order_number" 
                                       value="<?= htmlspecialchars($_POST['order_number'] ?? '') ?>" 
                                       placeholder="e.g., MT20241201-ABC123" required>
                                <div class="form-text">You can find your order number in your confirmation email</div>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                                       placeholder="Enter the email used for your order" required>
                            </div>

                            <button type="submit" class="btn btn-metal">
                                <i class="fas fa-search me-2"></i>Track Order
                            </button>
                        </form>
                    </div>

                    <!-- Help Section -->
                    <div class="metal-card p-4">
                        <h5 class="text-metal mb-3">Need Help?</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fas fa-question-circle text-metal me-3 mt-1"></i>
                                    <div>
                                        <h6>Can't find your order number?</h6>
                                        <p class="text-muted small mb-0">Check your email confirmation or <a href="contact.php">contact us</a> for assistance.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fas fa-clock text-metal me-3 mt-1"></i>
                                    <div>
                                        <h6>How long does shipping take?</h6>
                                        <p class="text-muted small mb-0">Standard: 5-7 days, Express: 2-3 days from order confirmation.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php else: ?>
                    
                    <!-- Order Details -->
                    <div class="metal-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <h3 class="text-metal mb-2">Order #<?= htmlspecialchars($order['order_number']) ?></h3>
                                <p class="text-muted mb-0">Placed on <?= date('F j, Y', strtotime($order['created_at'])) ?></p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-<?= 
                                    $order['status'] === 'completed' ? 'success' :
                                    ($order['status'] === 'processing' ? 'primary' :
                                    ($order['status'] === 'shipped' ? 'info' : 'secondary'))
                                ?> p-2">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </div>
                        </div>

                        <!-- Order Progress -->
                        <div class="order-progress mb-4">
                            <div class="row">
                                <div class="col-3 text-center">
                                    <div class="progress-step <?= in_array($order['status'], ['processing', 'shipped', 'completed']) ? 'completed' : '' ?>">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <small>Order Placed</small>
                                </div>
                                <div class="col-3 text-center">
                                    <div class="progress-step <?= in_array($order['status'], ['processing', 'shipped', 'completed']) ? 'completed' : '' ?>">
                                        <i class="fas fa-cog"></i>
                                    </div>
                                    <small>Processing</small>
                                </div>
                                <div class="col-3 text-center">
                                    <div class="progress-step <?= in_array($order['status'], ['shipped', 'completed']) ? 'completed' : '' ?>">
                                        <i class="fas fa-shipping-fast"></i>
                                    </div>
                                    <small>Shipped</small>
                                </div>     
                                <div class="col-3 text-center">
                                    <div class="progress-step <?= $order['status'] === 'completed' ? 'completed' : '' ?>">
                                        <i class="fas fa-box-open"></i>
                                    </div>
                                    <small>Delivered</small>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Shipping Address</h6>
                                <address class="text-muted">
                                    <?= htmlspecialchars($order['shipping_name']) ?><br>
                                    <?= htmlspecialchars($order['shipping_address']) ?><br>
                                    <?= htmlspecialchars($order['shipping_city']) ?>, <?= htmlspecialchars($order['shipping_state']) ?> <?= htmlspecialchars($order['shipping_zip']) ?><br>
                                    <?= htmlspecialchars($order['shipping_country']) ?>
                                </address>
                            </div>
                            <div class="col-md-6">
                                <h6>Order Summary</h6>
                                <p class="text-muted mb-1">Subtotal: <?= format_price($order['subtotal']) ?></p>
                                <p class="text-muted mb-1">Tax: <?= format_price($order['tax_amount']) ?></p>
                                <p class="text-muted mb-1">Shipping: <?= format_price($order['shipping_amount']) ?></p>
                                <p class="fw-bold">Total: <?= format_price($order['total_amount']) ?></p>
                            </div>
                        </div>
                        
                        <?php if ($order['status'] === 'shipped' && !empty($order['tracking_number'])): ?>
                        <div class="alert alert-info mt-4">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Tracking Number:</strong> <?= htmlspecialchars($order['tracking_number']) ?>
                            <br><small>You can track your package with our shipping partner using this tracking number.</small>
                        </div>
                        <?php endif; ?>

                        <div class="mt-4">
                            <a href="javascript:history.back()" class="btn btn-outline-metal me-2">
                                <i class="fas fa-arrow-left me-2"></i>Track Another Order
                            </a>
                            <a href="contact.php" class="btn btn-metal">
                                <i class="fas fa-envelope me-2"></i>Contact Support
                            </a>
                        </div>
                    </div>

                    <?php endif; ?>
                </div>
            </div>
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
    
    <style>
    .order-progress {
        position: relative;
    }
    
    .order-progress::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 12.5%;
        right: 12.5%;
        height: 2px;
        background: var(--light-metal);
        z-index: 1;
    }
    
    .progress-step {
        position: relative;
        z-index: 2;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--light-metal);
        color: var(--dark-metal);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        transition: var(--transition-medium);
    }
    
    .progress-step.completed {
        background: var(--primary-metal);
        color: white;
    }
    
    .progress-step i {
        font-size: 18px;
    }
    </style>
</body>
</html>