<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Get categories for navigation
$categories = get_categories();

// Get flash message if any
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MetalTees</title>
    <meta name="description" content="Learn more about MetalTees and our commitment to premium quality t-shirts and exceptional customer service.">
    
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
                        <li><a href="about.php" class="active">About</a></li>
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
                <h1 class="hero-title">About MetalTees</h1>
                <p class="hero-subtitle">Crafting premium t-shirts with passion and precision</p>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="metal-card p-5">
                        <h2 class="text-metal mb-4">Our Story</h2>
                        <p class="lead mb-4">
                            Founded in 2020, MetalTees emerged from a simple belief: everyone deserves premium quality t-shirts 
                            that combine comfort, style, and durability. What started as a passion project has grown into a 
                            trusted brand serving customers worldwide.
                        </p>
                        
                        <div class="row mt-5">
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-award text-metal fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Premium Quality</h5>
                                        <p class="text-muted">We source only the finest materials and use advanced manufacturing techniques to ensure every shirt meets our high standards.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-heart text-metal fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Customer First</h5>
                                        <p class="text-muted">Your satisfaction is our priority. We're committed to providing exceptional service and support at every step of your journey.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-leaf text-metal fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Sustainable Practices</h5>
                                        <p class="text-muted">We're committed to environmentally responsible manufacturing and packaging to minimize our impact on the planet.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-shipping-fast text-metal fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>Fast Delivery</h5>
                                        <p class="text-muted">Quick processing and reliable shipping partners ensure your orders reach you as fast as possible.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Meet Our Team</h2>
                <p class="text-muted">The passionate people behind MetalTees</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="metal-card text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-metal d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-user text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5>Sarah Johnson</h5>
                        <p class="text-muted">Founder & CEO</p>
                        <p class="small">Passionate about quality and customer satisfaction, Sarah leads our vision for premium t-shirt excellence.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="metal-card text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-metal d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-user text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5>Mike Chen</h5>
                        <p class="text-muted">Head of Design</p>
                        <p class="small">With over 10 years in fashion design, Mike brings creativity and innovation to every product we create.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="metal-card text-center p-4">
                        <div class="mb-3">
                            <div class="rounded-circle bg-metal d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-user text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5>Emma Rodriguez</h5>
                        <p class="text-muted">Customer Success Manager</p>
                        <p class="small">Emma ensures every customer has an amazing experience from browsing to delivery and beyond.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="metal-card p-5">
                        <h3 class="text-metal mb-3">Ready to Experience MetalTees?</h3>
                        <p class="text-muted mb-4">Join thousands of satisfied customers who trust us for their premium t-shirt needs.</p>
                        <a href="products.php" class="btn btn-metal btn-lg me-3">Shop Now</a>
                        <a href="contact.php" class="btn btn-outline-metal btn-lg">Get in Touch</a>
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