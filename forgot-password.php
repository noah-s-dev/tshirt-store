<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $email = sanitize_input($_POST['email'] ?? '');
        
        if (empty($email)) {
            $errors[] = 'Please enter your email address.';
        } elseif (!validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        } else {
            // Check if user exists
            $user = $db->fetch("SELECT id, email FROM users WHERE email = ? AND status = 'active'", [$email]);
            
            if ($user) {
                // Generate reset token
                $reset_token = generate_token();
                $reset_expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour
                
                // Update user with reset token
                $updated = $db->update(
                    'users',
                    [
                        'reset_token' => $reset_token,
                        'reset_token_expires' => $reset_expires
                    ],
                    'id = ?',
                    [$user['id']]
                );
                
                if ($updated) {
                    // Send reset email
                    if (send_password_reset_email($email, $reset_token)) {
                        $success = true;
                    } else {
                        $errors[] = 'Failed to send reset email. Please try again.';
                    }
                } else {
                    $errors[] = 'Failed to process request. Please try again.';
                }
            } else {
                // Don't reveal if email exists or not for security
                $success = true;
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
    <title>Forgot Password - MetalTees</title>
    <meta name="csrf-token" content="<?= generate_csrf_token() ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Simple Header -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center py-3">
                <div class="col-md-6">
                    <a href="index.php" class="logo-text">
                        <span class="logo-metal">Metal</span><span class="logo-tees">Tees</span>
                    </a>
                </div>
                <div class="col-md-6 text-end">
                    <a href="login.php" class="btn btn-outline-metal">Back to Login</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Forgot Password Form -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="metal-card p-4">
                        <?php if ($success): ?>
                        <div class="text-center">
                            <div class="mb-4">
                                <i class="fas fa-envelope fa-3x text-metal"></i>
                            </div>
                            <h2 class="text-metal mb-3">Check Your Email</h2>
                            <p class="text-muted mb-4">
                                If an account with that email exists, we've sent you a password reset link.
                            </p>
                            <a href="login.php" class="btn btn-metal">Back to Login</a>
                        </div>
                        <?php else: ?>
                        <div class="text-center mb-4">
                            <h2 class="text-metal">Forgot Password?</h2>
                            <p class="text-muted">Enter your email address and we'll send you a reset link</p>
                        </div>

                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <form method="POST" id="forgot-form">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                                       placeholder="Enter your email address" required>
                            </div>

                            <button type="submit" class="btn btn-metal w-100 mb-3">
                                <i class="fas fa-paper-plane"></i> Send Reset Link
                            </button>

                            <div class="text-center">
                                <p class="mb-0">
                                    Remember your password? <a href="login.php" class="text-metal">Login here</a>
                                </p>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Auto-focus on email field
            $('#email').focus();
            
            // Form validation
            $('#forgot-form').on('submit', function(e) {
                const email = $('#email').val().trim();
                
                if (!email) {
                    e.preventDefault();
                    alert('Please enter your email address!');
                    return false;
                }
                
                // Basic email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    e.preventDefault();
                    alert('Please enter a valid email address!');
                    return false;
                }
            });
        });
    </script>
</body>
</html>

