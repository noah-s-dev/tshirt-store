<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Get categories for navigation
$categories = get_categories();

// Get current category filter
$current_category = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';
$sort_by = $_GET['sort'] ?? 'name';
$page = max(1, intval($_GET['page'] ?? 1));

// Build WHERE clause
$where_conditions = ['p.is_active = 1'];
$params = [];

if (!empty($current_category)) {
    $where_conditions[] = 'c.slug = ?';
    $params[] = $current_category;
}

if (!empty($search_query)) {
    $where_conditions[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $params[] = '%' . $search_query . '%';
    $params[] = '%' . $search_query . '%';
}

$where_clause = implode(' AND ', $where_conditions);

// Sort options
$sort_options = [
    'name' => 'p.name ASC',
    'price_low' => 'p.base_price ASC',
    'price_high' => 'p.base_price DESC',
    'newest' => 'p.created_at DESC',
    'featured' => 'p.is_featured DESC, p.name ASC'
];

$order_by = $sort_options[$sort_by] ?? $sort_options['name'];

// Get total count
$count_sql = "SELECT COUNT(*) as total 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE $where_clause";
$total_products = $db->fetch($count_sql, $params)['total'];

// Calculate pagination
$products_per_page = PRODUCTS_PER_PAGE;
$total_pages = ceil($total_products / $products_per_page);
$offset = ($page - 1) * $products_per_page;

// Get products
$products_sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 WHERE $where_clause 
                 ORDER BY $order_by 
                 LIMIT $products_per_page OFFSET $offset";

$products = $db->fetchAll($products_sql, $params);

// Get current category info
$current_category_info = null;
if (!empty($current_category)) {
    $current_category_info = $db->fetch("SELECT * FROM categories WHERE slug = ?", [$current_category]);
}

// Get flash message
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $current_category_info ? htmlspecialchars($current_category_info['name']) . ' T-Shirts' : 'All Products' ?> - MetalTees</title>
    <meta name="description" content="<?= $current_category_info ? htmlspecialchars($current_category_info['description']) : 'Browse our complete collection of premium t-shirts' ?>">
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

    <!-- Navigation Menu -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav-categories">
                <li><a href="products.php" <?= empty($current_category) ? 'class="active"' : '' ?>>All Products</a></li>
                <?php foreach ($categories as $category): ?>
                    <li><a href="products.php?category=<?= $category['slug'] ?>" 
                           <?= $current_category === $category['slug'] ? 'class="active"' : '' ?>>
                        <?= $category['name'] ?>
                    </a></li>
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

    <!-- Products Section -->
    <section class="py-5">
        <div class="container">
            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1 class="text-metal">
                        <?php if ($current_category_info): ?>
                            <?= htmlspecialchars($current_category_info['name']) ?> T-Shirts
                        <?php elseif (!empty($search_query)): ?>
                            Search Results for "<?= htmlspecialchars($search_query) ?>"
                        <?php else: ?>
                            All Products
                        <?php endif; ?>
                    </h1>
                    <p class="text-muted">
                        <?php if ($current_category_info): ?>
                            <?= htmlspecialchars($current_category_info['description']) ?>
                        <?php else: ?>
                            Showing <?= $total_products ?> product<?= $total_products !== 1 ? 's' : '' ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <form method="GET" class="d-inline-block">
                        <?php if (!empty($current_category)): ?>
                            <input type="hidden" name="category" value="<?= htmlspecialchars($current_category) ?>">
                        <?php endif; ?>
                        <?php if (!empty($search_query)): ?>
                            <input type="hidden" name="search" value="<?= htmlspecialchars($search_query) ?>">
                        <?php endif; ?>
                        <select name="sort" class="form-select" onchange="this.form.submit()">
                            <option value="name" <?= $sort_by === 'name' ? 'selected' : '' ?>>Sort by Name</option>
                            <option value="price_low" <?= $sort_by === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_high" <?= $sort_by === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="newest" <?= $sort_by === 'newest' ? 'selected' : '' ?>>Newest First</option>
                            <option value="featured" <?= $sort_by === 'featured' ? 'selected' : '' ?>>Featured</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if (!empty($products)): ?>
            <div class="row">
                <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="metal-card product-card h-100">
                        <div class="position-relative">
                            <img src="<?= $product['image_url'] ?: 'images/placeholder.jpg' ?>" 
                                 class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>"
                                 style="height: 250px; object-fit: cover;">
                            
                            <?php if ($product['is_featured']): ?>
                            <span class="badge bg-metal position-absolute top-0 start-0 m-2">Featured</span>
                            <?php endif; ?>
                            
                            <div class="product-overlay">
                                <a href="product.php?slug=<?= $product['slug'] ?>" class="btn btn-metal">
                                    View Details
                                </a>
                            </div>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <span class="h5 text-metal mb-0"><?= format_price($product['base_price']) ?></span>
                                    <?php if ($product['category_name']): ?>
                                    <br><small class="text-muted"><?= htmlspecialchars($product['category_name']) ?></small>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-outline-metal btn-sm add-to-cart" 
                                        data-product-id="<?= $product['id'] ?>">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <nav aria-label="Products pagination" class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

            <?php else: ?>
            <!-- No Products Found -->
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No products found</h3>
                <p class="text-muted">
                    <?php if (!empty($search_query)): ?>
                        Try adjusting your search terms or browse our categories.
                    <?php else: ?>
                        No products are available in this category at the moment.
                    <?php endif; ?>
                </p>
                <a href="products.php" class="btn btn-metal">Browse All Products</a>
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
    <!-- Custom JS -->
    <script src="js/main.js"></script>
</body>
</html>

