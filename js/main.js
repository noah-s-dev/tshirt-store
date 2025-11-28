// MetalTees - Main JavaScript File

$(document).ready(function() {
    // Initialize the application
    initializeApp();
    
    // Load cart count
    updateCartCount();
    
    // Load featured products on homepage
    if ($('#featured-products').length) {
        loadFeaturedProducts();
    }
});

// Initialize application
function initializeApp() {
    // Initialize cart count on page load
    updateCartCount();
    
    // Initialize form validation
    initializeFormValidation();
    
    // Add smooth scrolling to all links
    $('a[href*="#"]').on('click', function(e) {
        e.preventDefault();
        
        $('html, body').animate({
            scrollTop: $($(this).attr('href')).offset().top - 100
        }, 500, 'linear');
    });
    
    // Add loading states to buttons
    $('.btn').on('click', function() {
        if ($(this).hasClass('loading')) return false;
        
        const $btn = $(this);
        const originalText = $btn.html();
        
        if ($btn.attr('type') === 'submit' || $btn.hasClass('submit-btn')) {
            $btn.addClass('loading').html('<span class="loading"></span> Processing...');
            
            setTimeout(() => {
                $btn.removeClass('loading').html(originalText);
            }, 2000);
        }
    });
    
    // Newsletter subscription
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        
        const email = $(this).find('input[type="email"]').val();
        
        if (validateEmail(email)) {
            // Simulate subscription
            showNotification('Thank you for subscribing!', 'success');
            $(this)[0].reset();
        } else {
            showNotification('Please enter a valid email address.', 'error');
        }
    });
    
    // Add to cart functionality
    $(document).on('click', '.add-to-cart', function(e) {
        e.preventDefault();
        
        const productId = $(this).data('product-id');
        const variantId = $(this).data('variant-id') || null;
        const quantity = $(this).data('quantity') || 1;
        
        addToCart(productId, variantId, quantity);
    });
    
    // Remove from cart
    $(document).on('click', '.remove-from-cart', function(e) {
        e.preventDefault();
        
        const cartItemId = $(this).data('cart-id');
        removeFromCart(cartItemId);
    });
    
    // Update cart quantity
    $(document).on('change', '.cart-quantity', function() {
        const cartItemId = $(this).data('cart-id');
        const quantity = $(this).val();
        
        if (quantity > 0) {
            updateCartQuantity(cartItemId, quantity);
        }
    });
    
    // Product image gallery
    $('.product-image-thumb').on('click', function() {
        const newSrc = $(this).attr('src');
        $('.product-image-main').attr('src', newSrc);
        $('.product-image-thumb').removeClass('active');
        $(this).addClass('active');
    });
    
    // Size and color selection
    $('.size-option, .color-option').on('click', function() {
        $(this).siblings().removeClass('selected');
        $(this).addClass('selected');
        updateProductVariant();
    });
    
    // Initialize featured products if on homepage
    if ($('#featured-products').length) {
        loadFeaturedProducts();
    }
}

// Cart Functions
function addToCart(productId, variantId, quantity = 1) {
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
                
                // Update button state
                $('.add-to-cart[data-product-id="' + productId + '"]')
                    .html('<i class="fas fa-check"></i> Added!')
                    .addClass('btn-success')
                    .removeClass('btn-metal');
                
                setTimeout(() => {
                    $('.add-to-cart[data-product-id="' + productId + '"]')
                        .html('<i class="fas fa-cart-plus"></i> Add to Cart')
                        .removeClass('btn-success')
                        .addClass('btn-metal');
                }, 2000);
            } else {
                showNotification(response.message || 'Error adding product to cart', 'error');
            }
        },
        error: function() {
            showNotification('Error adding product to cart', 'error');
        }
    });
}

function removeFromCart(cartItemId) {
    $.ajax({
        url: 'ajax/remove-from-cart.php',
        method: 'POST',
        data: {
            cart_id: cartItemId,
            csrf_token: $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showNotification('Product removed from cart', 'success');
                $('[data-cart-id="' + cartItemId + '"]').closest('.cart-item').fadeOut();
                updateCartCount();
                updateCartTotal();
            } else {
                showNotification(response.message || 'Error removing product', 'error');
            }
        },
        error: function() {
            showNotification('Error removing product from cart', 'error');
        }
    });
}

function updateCartQuantity(cartItemId, quantity) {
    $.ajax({
        url: 'ajax/update-cart.php',
        method: 'POST',
        data: {
            cart_id: cartItemId,
            quantity: quantity,
            csrf_token: $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateCartCount();
                updateCartTotal();
            } else {
                showNotification(response.message || 'Error updating cart', 'error');
            }
        },
        error: function() {
            showNotification('Error updating cart', 'error');
        }
    });
}

function updateCartCount() {
    $.ajax({
        url: 'ajax/get-cart-count.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('.cart-count').text(response.count);
                
                if (response.count > 0) {
                    $('.cart-count').show();
                } else {
                    $('.cart-count').hide();
                }
            }
        }
    });
}

function updateCartTotal() {
    $.ajax({
        url: 'ajax/get-cart-total.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('.cart-subtotal').text('$' + response.subtotal.toFixed(2));
                $('.cart-total').text('$' + response.total.toFixed(2));
            }
        }
    });
}

// Product Functions
function loadFeaturedProducts() {
    $.ajax({
        url: 'ajax/get-featured-products.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.products.length > 0) {
                let html = '';
                
                response.products.forEach(function(product) {
                    html += `
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="metal-card product-card h-100">
                                <div class="position-relative">
                                    <img src="${product.image_url || 'images/placeholder.jpg'}" 
                                         class="card-img-top" alt="${product.name}"
                                         style="height: 250px; object-fit: cover;">
                                    
                                    ${product.is_featured ? '<span class="badge bg-metal position-absolute top-0 start-0 m-2">Featured</span>' : ''}
                                    
                                    <div class="product-overlay">
                                        <a href="product.php?slug=${product.slug}" 
                                           class="btn btn-metal">View Details</a>
                                    </div>
                                </div>
                                
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">${product.name}</h5>
                                    <p class="card-text text-muted flex-grow-1">${product.description.substring(0, 100)}...</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <div>
                                            <span class="h5 text-metal mb-0">$${product.base_price}</span>
                                            ${product.category_name ? '<br><small class="text-muted">' + product.category_name + '</small>' : ''}
                                        </div>
                                        <button class="btn btn-outline-metal btn-sm add-to-cart" 
                                                data-product-id="${product.id}">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                $('#featured-products').html(html);
            } else {
                $('#featured-products').html(`
                    <div class="col-12 text-center">
                        <p class="text-muted">No featured products available at the moment.</p>
                    </div>
                `);
            }
        },
        error: function() {
            $('#featured-products').html(`
                <div class="col-12 text-center">
                    <p class="text-danger">Error loading featured products.</p>
                </div>
            `);
        }
    });
}

function updateProductVariant() {
    const size = $('.size-option.selected').data('size');
    const color = $('.color-option.selected').data('color');
    const productId = $('.product-details').data('product-id');
    
    if (size && color && productId) {
        $.ajax({
            url: 'ajax/get-product-variant.php',
            method: 'GET',
            data: {
                product_id: productId,
                size: size,
                color: color
            },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.variant) {
                    const variant = response.variant;
                    const totalPrice = parseFloat(response.base_price) + parseFloat(variant.price_adjustment);
                    
                    $('.product-price').text('$' + totalPrice.toFixed(2));
                    $('.product-sku').text('SKU: ' + variant.sku);
                    $('.stock-status').text(variant.stock_quantity > 0 ? 'In Stock' : 'Out of Stock');
                    
                    $('.add-to-cart').data('variant-id', variant.id);
                    
                    if (variant.stock_quantity > 0) {
                        $('.add-to-cart').prop('disabled', false).removeClass('btn-secondary').addClass('btn-metal');
                    } else {
                        $('.add-to-cart').prop('disabled', true).removeClass('btn-metal').addClass('btn-secondary');
                    }
                }
            }
        });
    }
}

// Utility Functions
// Enhanced notification system
function showNotification(message, type = 'info', duration = 5000) {
    // Remove existing notifications
    $('.custom-notification').fadeOut(300, function() {
        $(this).remove();
    });
    
    const alertClass = type === 'success' ? 'alert-success' : 
                      type === 'error' ? 'alert-danger' : 
                      type === 'warning' ? 'alert-warning' : 'alert-info';
    
    const icon = type === 'success' ? 'fas fa-check-circle' : 
                 type === 'error' ? 'fas fa-exclamation-circle' : 
                 type === 'warning' ? 'fas fa-exclamation-triangle' : 'fas fa-info-circle';
    
    const notification = `
        <div class="alert ${alertClass} alert-dismissible fade show custom-notification position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
            <i class="${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    $('body').append(notification);
    
    // Auto remove after specified duration
    setTimeout(() => {
        $('.custom-notification').fadeOut(300, function() {
            $(this).remove();
        });
    }, duration);
}

// Form validation helpers
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validateRequired(value) {
    return value && value.trim().length > 0;
}

function validatePhone(phone) {
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
}

// Add form validation to all forms
function initializeFormValidation() {
    $('form').on('submit', function(e) {
        const $form = $(this);
        let isValid = true;
        
        // Clear previous validation states
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();
        
        // Validate required fields
        $form.find('[required]').each(function() {
            const $field = $(this);
            const value = $field.val();
            
            if (!validateRequired(value)) {
                $field.addClass('is-invalid');
                $field.after('<div class="invalid-feedback">This field is required.</div>');
                isValid = false;
            }
        });
        
        // Validate email fields
        $form.find('input[type="email"]').each(function() {
            const $field = $(this);
            const value = $field.val();
            
            if (value && !validateEmail(value)) {
                $field.addClass('is-invalid');
                $field.after('<div class="invalid-feedback">Please enter a valid email address.</div>');
                isValid = false;
            }
        });
        
        // Validate phone fields
        $form.find('input[type="tel"]').each(function() {
            const $field = $(this);
            const value = $field.val();
            
            if (value && !validatePhone(value)) {
                $field.addClass('is-invalid');
                $field.after('<div class="invalid-feedback">Please enter a valid phone number.</div>');
                isValid = false;
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showNotification('Please correct the errors in the form.', 'error');
            
            // Scroll to first error
            const firstError = $form.find('.is-invalid').first();
            if (firstError.length) {
                $('html, body').animate({
                    scrollTop: firstError.offset().top - 100
                }, 300);
            }
        }
    });
}

function formatPrice(price) {
    return '$' + parseFloat(price).toFixed(2);
}

function debounce(func, wait, immediate) {
    let timeout;
    return function executedFunction() {
        const context = this;
        const args = arguments;
        const later = function() {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(context, args);
    };
}

// Search functionality
$('#search-form').on('submit', function(e) {
    e.preventDefault();
    const query = $('#search-input').val().trim();
    
    if (query.length >= 2) {
        window.location.href = 'products.php?search=' + encodeURIComponent(query);
    }
});

// Live search suggestions
$('#search-input').on('input', debounce(function() {
    const query = $(this).val().trim();
    
    if (query.length >= 2) {
        $.ajax({
            url: 'ajax/search-suggestions.php',
            method: 'GET',
            data: { q: query },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.suggestions.length > 0) {
                    // Show search suggestions dropdown
                    showSearchSuggestions(response.suggestions);
                } else {
                    hideSearchSuggestions();
                }
            }
        });
    } else {
        hideSearchSuggestions();
    }
}, 300));

function showSearchSuggestions(suggestions) {
    let html = '<div class="search-suggestions">';
    suggestions.forEach(function(suggestion) {
        html += `<a href="product.php?slug=${suggestion.slug}" class="search-suggestion-item">${suggestion.name}</a>`;
    });
    html += '</div>';
    
    $('.search-suggestions').remove();
    $('#search-input').after(html);
}

function hideSearchSuggestions() {
    $('.search-suggestions').remove();
}

// Close search suggestions when clicking outside
$(document).on('click', function(e) {
    if (!$(e.target).closest('.search-container').length) {
        hideSearchSuggestions();
    }
});

// Lazy loading for images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

