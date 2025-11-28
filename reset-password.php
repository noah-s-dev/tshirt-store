<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('index.php');
}

$token = $_GET['token'] ?? '';
$errors = [];
$success = false;
$valid_token = false;

// Validate token
if (!empty($token)) {
    $user = $db->fetch(
        "SELECT id, email FROM users 
         WHERE reset_token = ? AND reset_token_expires > NOW() AND status = 'active'",
        [$token]
    );
    
    if ($user) {
        $valid_token = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid_token) {
    // Validate CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validate password
        if (empty($password)) {
            $errors[] = 'Please enter a new password.';
        } elseif (!validate_password($password)) {
            $errors[] = 'Password must be at least 8 characters with uppercase, lowercase, and number.';
        } elseif ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        } else {
            // Update password
            $password_hash = hash_password($password);
            
            $updated = $db->update(
                'users',
                [
                    'password_hash' => $password_hash,
                    'reset_token' => null,
                    'reset_token_expires' => null
                ],
                'id = ?',
                [$user['id']]
            );
            
            if ($updated) {
                $success = true;
                flash_message('Password reset successful! You can now login with your new password.', 'success');
            } else {
                $errors[] = 'Failed to reset password. Please try again.';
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
    <title>Reset Password - MetalTees</title>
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

    <!-- Reset Password Form -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="metal-card p-4">
                        <?php if ($success): ?>
                        <div class="text-center">
                            <div class="mb-4">
                                <i class="fas fa-check-circle fa-3x text-success"></i>
                            </div>
                            <h2 class="text-metal mb-3">Password Reset Successful!</h2>
                            <p class="text-muted mb-4">
                                Your password has been reset successfully. You can now login with your new password.
                            </p>
                            <a href="login.php" class="btn btn-metal">Login Now</a>
                        </div>
                        <?php elseif (!$valid_token): ?>
                        <div class="text-center">
                            <div class="mb-4">
                                <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
                            </div>
                            <h2 class="text-metal mb-3">Invalid or Expired Link</h2>
                            <p class="text-muted mb-4">
                                This password reset link is invalid or has expired. Please request a new one.
                            </p>
                            <a href="forgot-password.php" class="btn btn-metal">Request New Link</a>
                        </div>
                        <?php else: ?>
                        <div class="text-center mb-4">
                            <h2 class="text-metal">Reset Your Password</h2>
                            <p class="text-muted">Enter your new password below</p>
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

                        <form method="POST" id="reset-form">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">
                                    Password must be at least 8 characters with uppercase, lowercase, and number
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>

                            <button type="submit" class="btn btn-metal w-100 mb-3">
                                <i class="fas fa-key"></i> Reset Password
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
            
            // Real-time password validation
            $('#password').on('input', function() {
                const password = $(this).val();
                const isValid = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/.test(password);
                
                if (password.length > 0) {
                    if (isValid) {
                        $(this).removeClass('is-invalid').addClass('is-valid');
                    } else {
                        $(this).removeClass('is-valid').addClass('is-invalid');
                    }
                } else {
                    $(this).removeClass('is-valid is-invalid');
                }
            });
            
            // Confirm password validation
            $('#confirm_password').on('input', function() {
                const password = $('#password').val();
                const confirmPassword = $(this).val();
                
                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        $(this).removeClass('is-invalid').addClass('is-valid');
                    } else {
                        $(this).removeClass('is-valid').addClass('is-invalid');
                    }
                } else {
                    $(this).removeClass('is-valid is-invalid');
                }
            });
            
            // Form validation
            $('#reset-form').on('submit', function(e) {
                const password = $('#password').val();
                const confirmPassword = $('#confirm_password').val();
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }
                
                const isValid = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/.test(password);
                if (!isValid) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters with uppercase, lowercase, and number!');
                    return false;
                }
            });
            
            // Auto-focus on password field
            $('#password').focus();
        });
    </script>
</body>
</html>

