<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    redirect('products.php');
}

// Get product details
$product = get_product_by_slug($slug);

if (!$product) {
    redirect('products.php');
}

// Get product variants
$variants = get_product_variants($product['id']);

// Group variants by size and color for easier display
$sizes = [];
$colors = [];
$variant_matrix = [];

foreach ($variants as $variant) {
    if (!in_array($variant['size'], $sizes)) {
        $sizes[] = $variant['size'];
    }
    if (!in_array($variant['color'], $colors)) {
        $colors[] = $variant['color'];
    }
    $variant_matrix[$variant['size']][$variant['color']] = $variant;
}

// Sort sizes in logical order
$size_order = ['S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
$sizes = array_intersect($size_order, $sizes);

// Get related products
$related_products = $db->fetchAll(
    "SELECT * FROM products 
     WHERE category_id = ? AND id != ? AND is_active = 1 
     ORDER BY RAND() 
     LIMIT 4",
    [$product['category_id'], $product['id']]
);

// Get flash message
$flash = get_flash_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - MetalTees</title>
    <meta name="description" content="<?= htmlspecialchars($product['meta_description'] ?: substr($product['description'], 0, 160)) ?>">
    <meta name="csrf-token" content="<?= generate_csrf_token() ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .size-option, .color-option {
            border: 2px solid #e9ecef;
            padding: 10px 15px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        
        .size-option:hover, .color-option:hover {
            border-color: var(--primary-metal);
            background-color: rgba(139, 157, 195, 0.1);
        }
        
        .size-option.selected, .color-option.selected {
            border-color: var(--primary-metal);
            background-color: var(--primary-metal);
            color: white;
        }
        
        .color-option {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .color-grey { background-color: #6c757d; }
        .color-blue { background-color: #0d6efd; }
        .color-green { background-color: #198754; }
        .color-purple { background-color: #6f42c1; }
        .color-yellow { background-color: #ffc107; }
        .color-red { background-color: #dc3545; }
        .color-black { background-color: #000000; }
        .color-white { 
            background-color: #ffffff; 
            border: 2px solid #dee2e6 !important;
        }
        .color-white.selected {
            border-color: var(--primary-metal) !important;
            box-shadow: 0 0 0 2px var(--primary-metal);
        }
        .color-navy { background-color: #001f3f; }
        .color-orange { background-color: #fd7e14; }
        .color-pink { background-color: #e83e8c; }
        .color-brown { background-color: #8b4513; }
        
        .product-image-gallery {
            position: sticky;
            top: 100px;
        }
        
        .product-image-main {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: var(--shadow-medium);
        }
        
        .product-image-thumbs {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            overflow-x: auto;
        }
        
        .product-image-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .product-image-thumb:hover,
        .product-image-thumb.active {
            border-color: var(--primary-metal);
        }
    </style>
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
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <?php if ($product['category_name']): ?>
                <li class="breadcrumb-item">
                    <a href="products.php?category=<?= $product['category_slug'] ?>">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </a>
                </li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= htmlspecialchars($product['name']) ?>
                </li>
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

    <!-- Product Details -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Product Images -->
                <div class="col-md-6 mb-4">
                    <div class="product-image-gallery">
                        <img src="<?= $product['image_url'] ?: 'images/placeholder.jpg' ?>" 
                             class="product-image-main" alt="<?= htmlspecialchars($product['name']) ?>">
                        
                        <?php if (!empty($product['additional_images'])): ?>
                        <div class="product-image-thumbs">
                            <img src="<?= $product['image_url'] ?: 'images/placeholder.jpg' ?>" 
                                 class="product-image-thumb active" alt="Main image">
                            <?php 
                            $additional_images = json_decode($product['additional_images'], true);
                            if ($additional_images):
                                foreach ($additional_images as $image):
                            ?>
                            <img src="<?= $image ?>" class="product-image-thumb" alt="Product image">
                            <?php 
                                endforeach;
                            endif;
                            ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-md-6">
                    <div class="product-details" data-product-id="<?= $product['id'] ?>">
                        <?php if ($product['is_featured']): ?>
                        <span class="badge bg-metal mb-2">Featured Product</span>
                        <?php endif; ?>
                        
                        <h1 class="text-metal mb-3"><?= htmlspecialchars($product['name']) ?></h1>
                        
                        <div class="mb-3">
                            <span class="h3 text-metal product-price"><?= format_price($product['base_price']) ?></span>
                            <?php if ($product['category_name']): ?>
                            <span class="badge bg-light text-dark ms-2"><?= htmlspecialchars($product['category_name']) ?></span>
                            <?php endif; ?>
                        </div>

                        <p class="text-muted mb-4"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

                        <!-- Size Selection -->
                        <?php if (!empty($sizes)): ?>
                        <div class="mb-4">
                            <h5 class="mb-3">Size</h5>
                            <div class="size-selection">
                                <?php foreach ($sizes as $size): ?>
                                <span class="size-option" data-size="<?= $size ?>"><?= $size ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Color Selection -->
                        <?php if (!empty($colors)): ?>
                        <div class="mb-4">
                            <h5 class="mb-3">Color</h5>
                            <div class="color-selection">
                                <?php foreach ($colors as $color): ?>
                                <span class="color-option color-<?= strtolower($color) ?>" 
                                      data-color="<?= $color ?>" 
                                      title="<?= ucfirst($color) ?>">
                                    <?php if ($color === 'white'): ?>
                                    <i class="fas fa-check text-dark"></i>
                                    <?php endif; ?>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Quantity and Add to Cart -->
                        <div class="mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-4 mb-2">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" class="form-control" id="quantity" value="1" min="1" max="10">
                                </div>
                                <div class="col-md-8 mb-2">
                                    <label class="form-label">&nbsp;</label>
                                    <button class="btn btn-metal w-100 add-to-cart" 
                                            data-product-id="<?= $product['id'] ?>" disabled>
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="product-info">
                            <p class="mb-2"><strong>SKU:</strong> <span class="product-sku">Select size and color</span></p>
                            <p class="mb-2"><strong>Availability:</strong> <span class="stock-status">Select size and color</span></p>
                            <p class="mb-2"><strong>Category:</strong> 
                                <a href="products.php?category=<?= $product['category_slug'] ?>" class="text-metal">
                                    <?= htmlspecialchars($product['category_name']) ?>
                                </a>
                            </p>
                        </div>

                        <!-- Features -->
                        <div class="mt-4">
                            <h6 class="text-metal">Features:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i> Premium quality fabric</li>
                                <li><i class="fas fa-check text-success me-2"></i> Comfortable fit</li>
                                <li><i class="fas fa-check text-success me-2"></i> Machine washable</li>
                                <li><i class="fas fa-check text-success me-2"></i> Durable construction</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Related Products</h2>
            </div>
            <div class="row">
                <?php foreach ($related_products as $related): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="metal-card product-card h-100">
                        <img src="<?= $related['image_url'] ?: 'images/placeholder.jpg' ?>" 
                             class="card-img-top" alt="<?= htmlspecialchars($related['name']) ?>"
                             style="height: 200px; object-fit: cover;">
                        <div class="product-overlay">
                            <a href="product.php?slug=<?= $related['slug'] ?>" class="btn btn-metal">
                                View Details
                            </a>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title"><?= htmlspecialchars($related['name']) ?></h6>
                            <p class="card-text text-muted small">
                                <?= htmlspecialchars(substr($related['description'], 0, 80)) ?>...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h6 text-metal mb-0"><?= format_price($related['base_price']) ?></span>
                                <button class="btn btn-outline-metal btn-sm add-to-cart" 
                                        data-product-id="<?= $related['id'] ?>">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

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
    
    <script>
        // Product variant matrix for JavaScript
        const variantMatrix = <?= json_encode($variant_matrix) ?>;
        const basePrice = <?= $product['base_price'] ?>;
        
        $(document).ready(function() {
            // Size selection
            $('.size-option').on('click', function() {
                $('.size-option').removeClass('selected');
                $(this).addClass('selected');
                updateProductVariant();
            });
            
            // Color selection
            $('.color-option').on('click', function() {
                $('.color-option').removeClass('selected');
                $(this).addClass('selected');
                updateProductVariant();
            });
            
            // Update add to cart button when quantity changes
            $('#quantity').on('input change', function() {
                const quantity = $(this).val();
                $('.add-to-cart').data('quantity', quantity);
            });
            
            // Add to cart functionality
            $('.add-to-cart').on('click', function(e) {
                e.preventDefault();
                
                if ($(this).prop('disabled')) {
                    showNotification('Please select size and color first', 'warning');
                    return;
                }
                
                const productId = $(this).data('product-id');
                const variantId = $(this).data('variant-id');
                const quantity = parseInt($('#quantity').val()) || 1;
                
                if (!variantId) {
                    showNotification('Please select size and color', 'warning');
                    return;
                }
                
                addToCart(productId, variantId, quantity);
            });
        });
        
        // Update product variant information
        function updateProductVariant() {
            const selectedSize = $('.size-option.selected').data('size');
            const selectedColor = $('.color-option.selected').data('color');
            
            if (selectedSize && selectedColor) {
                // Check if this combination exists in variant matrix
                if (variantMatrix[selectedSize] && variantMatrix[selectedSize][selectedColor]) {
                    const variant = variantMatrix[selectedSize][selectedColor];
                    const totalPrice = parseFloat(basePrice) + parseFloat(variant.price_adjustment || 0);
                    
                    // Update price display
                    $('.product-price').text('$' + totalPrice.toFixed(2));
                    
                    // Update SKU
                    $('.product-sku').text(variant.sku);
                    
                    // Update stock status
                    if (variant.stock_quantity > 0) {
                        $('.stock-status').html('<span class="text-success">In Stock (' + variant.stock_quantity + ' available)</span>');
                        $('.add-to-cart').prop('disabled', false).removeClass('btn-secondary').addClass('btn-metal');
                    } else {
                        $('.stock-status').html('<span class="text-danger">Out of Stock</span>');
                        $('.add-to-cart').prop('disabled', true).removeClass('btn-metal').addClass('btn-secondary');
                    }
                    
                    // Set variant ID on add to cart button
                    $('.add-to-cart').data('variant-id', variant.id);
                } else {
                    // Combination not available
                    $('.product-sku').text('Combination not available');
                    $('.stock-status').html('<span class="text-danger">Not Available</span>');
                    $('.add-to-cart').prop('disabled', true).removeClass('btn-metal').addClass('btn-secondary');
                }
            } else {
                // Reset to default state
                $('.product-price').text('$' + parseFloat(basePrice).toFixed(2));
                $('.product-sku').text('Select size and color');
                $('.stock-status').text('Select size and color');
                $('.add-to-cart').prop('disabled', true).removeClass('btn-metal').addClass('btn-secondary');
            }
        }
        
        // Add to cart function
        function addToCart(productId, variantId, quantity) {
            const $button = $('.add-to-cart');
            const originalText = $button.html();
            
            // Disable button and show loading
            $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Adding...');
            
            $.ajax({
                url: 'ajax/add-to-cart.php',
                method: 'POST',
                data: {
                    product_id: productId,
                    variant_id: variantId,
                    quantity: quantity,
                    csrf_token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showNotification('Product added to cart!', 'success');
                        updateCartCount();
                        
                        // Update button state temporarily
                        $button.html('<i class="fas fa-check"></i> Added!').addClass('btn-success').removeClass('btn-metal');
                        
                        setTimeout(() => {
                            $button.html(originalText).removeClass('btn-success').addClass('btn-metal').prop('disabled', false);
                        }, 2000);
                    } else {
                        showNotification(response.message || 'Error adding product to cart', 'error');
                        $button.html(originalText).prop('disabled', false);
                    }
                },
                error: function() {
                    showNotification('Error adding product to cart', 'error');
                    $button.html(originalText).prop('disabled', false);
                }
            });
        }
        
        // Show notification function
        function showNotification(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : type === 'error' ? 'alert-danger' : 'alert-warning';
            const notification = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            $('body').append(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                $('.alert').fadeOut();
            }, 5000);
        }
        
        // Update cart count function
        function updateCartCount() {
            $.ajax({
                url: 'ajax/get-cart-count.php',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('.cart-count').text(response.count);
                    }
                }
            });
        }
    </script>
</body>
</html>

