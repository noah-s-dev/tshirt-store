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
    <title>MetalTees - Premium T-Shirts with Modern Style</title>
    <meta name="description" content="Discover premium quality t-shirts with modern metallic designs. Shop casual, formal, breathable, warm, and long sleeve t-shirts.">
    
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

    <!-- Navigation Menu -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav-categories">
                <li><a href="products.php">All Products</a></li>
                <?php foreach ($categories as $category): ?>
                    <li><a href="products.php?category=<?= $category['slug'] ?>"><?= $category['name'] ?></a></li>
                <?php endforeach; ?>
            </ul>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Premium T-Shirts</h1>
                <p class="hero-subtitle">Discover our collection of modern, comfortable, and stylish t-shirts</p>
                <a href="products.php" class="btn btn-metal btn-lg">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
                <p class="text-muted">Handpicked selections from our premium collection</p>
            </div>
            <div class="row" id="featured-products">
                <!-- Products will be loaded via AJAX -->
                <div class="col-12 text-center">
                    <div class="loading"></div>
                    <p class="mt-3">Loading featured products...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose MetalTees?</h2>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="metal-card h-100 p-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-tshirt fa-3x text-metal"></i>
                        </div>
                        <h5>Premium Quality</h5>
                        <p class="text-muted">High-quality fabrics and materials for maximum comfort and durability.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="metal-card h-100 p-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-shipping-fast fa-3x text-metal"></i>
                        </div>
                        <h5>Fast Shipping</h5>
                        <p class="text-muted">Quick and reliable delivery to your doorstep with tracking included.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="metal-card h-100 p-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-undo fa-3x text-metal"></i>
                        </div>
                        <h5>Easy Returns</h5>
                        <p class="text-muted">30-day return policy for your peace of mind and satisfaction.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Shop by Category</h2>
            </div>
            <div class="row">
                <?php foreach ($categories as $category): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="metal-card category-card">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title"><?= $category['name'] ?></h5>
                            <p class="card-text text-muted"><?= $category['description'] ?></p>
                            <a href="products.php?category=<?= $category['slug'] ?>" class="btn btn-outline-metal">
                                Explore <?= $category['name'] ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-5 bg-metal">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="text-white mb-3">Stay Updated</h3>
                    <p class="text-white opacity-75">Subscribe to our newsletter for exclusive offers and new arrivals.</p>
                </div>
                <div class="col-md-6">
                    <form class="d-flex" id="newsletter-form">
                        <input type="email" class="form-control me-2" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-outline-light">Subscribe</button>
                    </form>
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
    <!-- Custom JS -->
    <script src="js/main.js"></script>
</body>
</html>

