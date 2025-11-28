<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Require login for checkout
require_login();

$user = get_logged_in_user();

// Get cart items
$cart_items = get_cart_items($user['id']);

if (empty($cart_items)) {
    flash_message('Your cart is empty. Please add some items before checkout.', 'warning');
    redirect('cart.php');
}

// Calculate totals
$subtotal = calculate_cart_total($cart_items);
$tax_rate = floatval(get_site_setting('tax_rate', 8.25)) / 100;
$shipping_rate = floatval(get_site_setting('shipping_rate', 9.99));
$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $tax_amount + ($subtotal > 50 ? 0 : $shipping_rate);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Get form data
        $billing_data = [
            'billing_first_name' => sanitize_input($_POST['billing_first_name'] ?? ''),
            'billing_last_name' => sanitize_input($_POST['billing_last_name'] ?? ''),
            'billing_email' => sanitize_input($_POST['billing_email'] ?? ''),
            'billing_phone' => sanitize_input($_POST['billing_phone'] ?? ''),
            'billing_address' => sanitize_input($_POST['billing_address'] ?? ''),
            'billing_city' => sanitize_input($_POST['billing_city'] ?? ''),
            'billing_state' => sanitize_input($_POST['billing_state'] ?? ''),
            'billing_zip' => sanitize_input($_POST['billing_zip'] ?? ''),
            'billing_country' => sanitize_input($_POST['billing_country'] ?? '')
        ];
        
        // Validate required fields
        $required_fields = ['billing_first_name', 'billing_last_name', 'billing_email', 'billing_address', 'billing_city', 'billing_state', 'billing_zip', 'billing_country'];
        $required_errors = validate_required_fields($required_fields, $_POST);
        $errors = array_merge($errors, $required_errors);
        
        // Validate email
        if (!validate_email($billing_data['billing_email'])) {
            $errors[] = 'Please enter a valid email address.';
        }
        
        // Process order if no errors
        if (empty($errors)) {
            try {
                $db->beginTransaction();
                
                // Generate order number
                $order_number = generate_order_number();
                
                // Create order
                $order_data = array_merge($billing_data, [
                    'order_number' => $order_number,
                    'user_id' => $user['id'],
                    'subtotal' => $subtotal,
                    'tax_amount' => $tax_amount,
                    'shipping_amount' => $subtotal > 50 ? 0 : $shipping_rate,
                    'total_amount' => $total,
                    'payment_method' => 'paypal',
                    'payment_status' => 'pending',
                    'order_status' => 'pending'
                ]);
                
                $order_id = $db->insert('sales', $order_data);
                
                if (!$order_id) {
                    throw new Exception('Failed to create order');
                }
                
                // Create order items
                foreach ($cart_items as $item) {
                    $item_price = $item['base_price'] + $item['price_adjustment'];
                    $item_total = $item_price * $item['quantity'];
                    
                    $order_item_data = [
                        'order_id' => $order_id,
                        'product_variant_id' => $item['product_variant_id'],
                        'product_name' => $item['product_name'],
                        'size' => $item['size'],
                        'color' => $item['color'],
                        'sku' => $item['sku'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item_price,
                        'total_price' => $item_total
                    ];
                    
                    $order_item_id = $db->insert('order_items', $order_item_data);
                    
                    if (!$order_item_id) {
                        throw new Exception('Failed to create order item');
                    }
                    
                    // Update stock quantity
                    $db->query(
                        "UPDATE product_variants SET stock_quantity = stock_quantity - ? WHERE id = ?",
                        [$item['quantity'], $item['product_variant_id']]
                    );
                }
                
                // Clear cart
                $db->delete('cart', 'user_id = ?', [$user['id']]);
                
                $db->commit();
                
                // Redirect to order confirmation
                redirect('order-confirmation.php?order=' . $order_number);
                
            } catch (Exception $e) {
                $db->rollback();
                error_log("Checkout error: " . $e->getMessage());
                $errors[] = 'An error occurred while processing your order. Please try again.';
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
    <title>Checkout - MetalTees</title>
    <meta name="csrf-token" content="<?= generate_csrf_token() ?>">
    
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
                    <h4 class="text-metal mb-0">Secure Checkout</h4>
                </div>
                <div class="col-md-4 text-end">
                    <i class="fas fa-lock text-success"></i> Secure Payment
                </div>
            </div>
        </div>
    </header>

    <!-- Checkout Content -->
    <section class="py-5">
        <div class="container">
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Checkout Form -->
                <div class="col-lg-8 mb-4">
                    <div class="metal-card p-4">
                        <h5 class="text-metal mb-4">Billing Information</h5>
                        
                        <form method="POST" id="checkout-form">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="billing_first_name" name="billing_first_name" 
                                           value="<?= htmlspecialchars($_POST['billing_first_name'] ?? $user['first_name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="billing_last_name" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" id="billing_last_name" name="billing_last_name" 
                                           value="<?= htmlspecialchars($_POST['billing_last_name'] ?? $user['last_name'] ?? '') ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="billing_email" name="billing_email" 
                                           value="<?= htmlspecialchars($_POST['billing_email'] ?? $user['email'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="billing_phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="billing_phone" name="billing_phone" 
                                           value="<?= htmlspecialchars($_POST['billing_phone'] ?? $user['phone'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="billing_address" class="form-label">Street Address *</label>
                                <textarea class="form-control" id="billing_address" name="billing_address" rows="2" required><?= htmlspecialchars($_POST['billing_address'] ?? $user['address'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="billing_city" class="form-label">City *</label>
                                    <input type="text" class="form-control" id="billing_city" name="billing_city" 
                                           value="<?= htmlspecialchars($_POST['billing_city'] ?? $user['city'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="billing_state" class="form-label">State/Province *</label>
                                    <input type="text" class="form-control" id="billing_state" name="billing_state" 
                                           value="<?= htmlspecialchars($_POST['billing_state'] ?? $user['state'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="billing_zip" class="form-label">ZIP/Postal Code *</label>
                                    <input type="text" class="form-control" id="billing_zip" name="billing_zip" 
                                           value="<?= htmlspecialchars($_POST['billing_zip'] ?? $user['zip_code'] ?? '') ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="billing_country" class="form-label">Country *</label>
                                <select class="form-control" id="billing_country" name="billing_country" required>
                                    <option value="">Select Country</option>
                                    <option value="USA" <?= ($_POST['billing_country'] ?? $user['country']) === 'USA' ? 'selected' : '' ?>>United States</option>
                                    <option value="Canada" <?= ($_POST['billing_country'] ?? $user['country']) === 'Canada' ? 'selected' : '' ?>>Canada</option>
                                    <option value="UK" <?= ($_POST['billing_country'] ?? $user['country']) === 'UK' ? 'selected' : '' ?>>United Kingdom</option>
                                    <option value="Australia" <?= ($_POST['billing_country'] ?? $user['country']) === 'Australia' ? 'selected' : '' ?>>Australia</option>
                                </select>
                            </div>
                            
                            <h5 class="text-metal mb-3">Payment Method</h5>
                            <div class="alert alert-info">
                                <i class="fab fa-paypal"></i> Payment will be processed securely through PayPal
                            </div>
                            
                            <button type="submit" class="btn btn-metal w-100">
                                <i class="fas fa-credit-card"></i> Place Order - <?= format_price($total) ?>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="metal-card p-4">
                        <h5 class="text-metal mb-3">Order Summary</h5>
                        
                        <!-- Cart Items -->
                        <div class="mb-3">
                            <?php foreach ($cart_items as $item): ?>
                            <?php $item_price = $item['base_price'] + $item['price_adjustment']; ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="flex-grow-1">
                                    <small class="fw-bold"><?= htmlspecialchars($item['product_name'] ?? '') ?></small><br>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($item['size'] ?? '') ?> | <?= ucfirst($item['color'] ?? '') ?> | Qty: <?= intval($item['quantity']) ?>
                                    </small>
                                </div>
                                <div>
                                    <small><?= format_price($item_price * $item['quantity']) ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span><?= format_price($subtotal) ?></span>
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
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong><?= format_price($total) ?></strong>
                        </div>
                        
                        <div class="text-center">
                            <i class="fas fa-shield-alt text-success me-2"></i>
                            <small class="text-muted">Secure SSL Encryption</small>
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
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Form validation
            $('#checkout-form').on('submit', function(e) {
                const requiredFields = ['billing_first_name', 'billing_last_name', 'billing_email', 'billing_address', 'billing_city', 'billing_state', 'billing_zip', 'billing_country'];
                let isValid = true;
                
                requiredFields.forEach(function(field) {
                    const value = $('#' + field).val().trim();
                    if (!value) {
                        isValid = false;
                        $('#' + field).addClass('is-invalid');
                    } else {
                        $('#' + field).removeClass('is-invalid');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return false;
                }
                
                // Email validation
                const email = $('#billing_email').val();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    e.preventDefault();
                    alert('Please enter a valid email address.');
                    $('#billing_email').addClass('is-invalid');
                    return false;
                }
            });
        });
    </script>
</body>
</html>

