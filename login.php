<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$flash = get_flash_message();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $login = sanitize_input($_POST['login'] ?? ''); // username or email
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        
        if (empty($login) || empty($password)) {
            $errors[] = 'Please enter both username/email and password.';
        } else {
            // Find user by username or email
            $user = $db->fetch(
                "SELECT id, username, email, password_hash, is_verified, status 
                 FROM users 
                 WHERE (username = ? OR email = ?) AND status = 'active'",
                [$login, $login]
            );
            
            if ($user && verify_password($password, $user['password_hash'])) {
                if (!$user['is_verified']) {
                    $errors[] = 'Please verify your email address before logging in.';
                } else {
                    // Login successful
                    login_user($user['id']);
                    
                    // Set remember me cookie if requested
                    if ($remember) {
                        $token = generate_token();
                        // In production, store this token in database
                        setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                    }
                    
                    // Redirect to intended page or dashboard
                    $redirect_url = $_GET['redirect'] ?? 'index.php';
                    redirect($redirect_url);
                }
            } else {
                $errors[] = 'Invalid username/email or password.';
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
    <title>Login to MetalTees</title>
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

    <!-- Login Form -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="metal-card p-4">
                        <div class="text-center mb-4">
                            <h2 class="text-metal">Welcome Back</h2>
                            <p class="text-muted">Login to your MetalTees account</p>
                        </div>

                        <?php if ($flash): ?>
                        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($flash['message']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <form method="POST" id="login-form">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            
                            <div class="mb-3">
                                <label for="login" class="form-label">Username or Email</label>
                                <input type="text" class="form-control" id="login" name="login" 
                                       value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                        <label class="form-check-label" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <a href="forgot-password.php" class="text-metal">Forgot password?</a>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-metal w-100 mb-3">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </button>

                            <div class="text-center">
                                <p class="mb-0">Don't have an account? <a href="register.php" class="text-metal">Join MetalTees</a></p>
                            </div>
                        </form>

                        <!-- Social Login (Optional) -->
                        <div class="mt-4">
                            <div class="text-center mb-3">
                                <span class="text-muted">Or login with</span>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-dark" type="button">
                                    <i class="fab fa-google"></i> Continue with Google
                                </button>
                                <button class="btn btn-outline-primary" type="button">
                                    <i class="fab fa-facebook-f"></i> Continue with Facebook
                                </button>
                            </div>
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
            // Toggle password visibility
            $('#toggle-password').click(function() {
                const passwordField = $('#password');
                const icon = $(this).find('i');
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            
            // Form validation
            $('#login-form').on('submit', function(e) {
                const login = $('#login').val().trim();
                const password = $('#password').val();
                
                if (!login || !password) {
                    e.preventDefault();
                    alert('Please enter both username/email and password!');
                    return false;
                }
            });
            
            // Auto-focus on first empty field
            if ($('#login').val() === '') {
                $('#login').focus();
            } else {
                $('#password').focus();
            }
        });
    </script>
</body>
</html>

