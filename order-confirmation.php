<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$order_number = $_GET['order'] ?? '';

if (empty($order_number)) {
    redirect('index.php');
}

// Get order details
$order = $db->fetch(
    "SELECT * FROM sales WHERE order_number = ?",
    [$order_number]
);

if (!$order) {
    redirect('index.php');
}

// Get order items
$order_items = $db->fetchAll(
    "SELECT * FROM order_items WHERE order_id = ?",
    [$order['id']]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - MetalTees</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center py-3">
                <div class="col-md-6">
                    <a href="index.php" class="logo-text">
                        <span class="logo-metal">Metal</span><span class="logo-tees">Tees</span>
                    </a>
                </div>
                <div class="col-md-4 text-center">
                    <h4 class="text-success mb-0">Order Confirmed!</h4>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php" class="btn btn-outline-metal">Continue Shopping</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Order Confirmation Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="metal-card p-4 text-center mb-4">
                        <div class="mb-4">
                            <i class="fas fa-check-circle fa-4x text-success"></i>
                        </div>
                        <h2 class="text-metal mb-3">Thank You for Your Order!</h2>
                        <p class="text-muted mb-4">
                            Your order has been successfully placed and is being processed. 
                            You will receive an email confirmation shortly.
                        </p>
                        <div class="alert alert-info">
                            <strong>Order Number:</strong> <?= htmlspecialchars($order['order_number'] ?? '') ?>
                        </div>
                    </div>

                    <!-- Order Details -->
                    <div class="metal-card p-4">
                        <h5 class="text-metal mb-4">Order Details</h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Billing Information</h6>
                                <p class="mb-1"><?= htmlspecialchars(($order['billing_first_name'] ?? '') . ' ' . ($order['billing_last_name'] ?? '')) ?></p>
                                <p class="mb-1"><?= htmlspecialchars($order['billing_email'] ?? '') ?></p>
                                <p class="mb-1"><?= htmlspecialchars($order['billing_address'] ?? '') ?></p>
                                <p class="mb-1"><?= htmlspecialchars(($order['billing_city'] ?? '') . ', ' . ($order['billing_state'] ?? '') . ' ' . ($order['billing_zip'] ?? '')) ?></p>
                                <p class="mb-0"><?= htmlspecialchars($order['billing_country'] ?? '') ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6>Order Information</h6>
                                <p class="mb-1"><strong>Order Date:</strong> <?= date('F j, Y', strtotime($order['created_at'])) ?></p>
                                <p class="mb-1"><strong>Payment Method:</strong> PayPal</p>
                                <p class="mb-1"><strong>Order Status:</strong> 
                                    <span class="badge bg-warning"><?= ucfirst($order['order_status'] ?? 'pending') ?></span>
                                </p>
                                <p class="mb-0"><strong>Payment Status:</strong> 
                                    <span class="badge bg-info"><?= ucfirst($order['payment_status'] ?? 'pending') ?></span>
                                </p>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <h6 class="text-metal mb-3">Items Ordered</h6>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Size</th>
                                        <th>Color</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['product_name'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($item['size'] ?? '') ?></td>
                                        <td><?= ucfirst($item['color'] ?? '') ?></td>
                                        <td><?= intval($item['quantity'] ?? 0) ?></td>
                                        <td><?= format_price($item['unit_price'] ?? 0) ?></td>
                                        <td><?= format_price($item['total_price'] ?? 0) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Order Totals -->
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span><?= format_price($order['subtotal']) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax:</span>
                                        <span><?= format_price($order['tax_amount']) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Shipping:</span>
                                        <span><?= format_price($order['shipping_amount']) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between border-top pt-2">
                                        <strong>Total:</strong>
                                        <strong><?= format_price($order['total_amount']) ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-metal me-2">
                                <i class="fas fa-home"></i> Back to Home
                            </a>
                            <a href="products.php" class="btn btn-outline-metal">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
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
</body>
</html>

