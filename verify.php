<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$token = $_GET['token'] ?? '';
$success = false;
$error = '';

if (!empty($token)) {
    // Find user with this verification token
    $user = $db->fetch(
        "SELECT id, email, is_verified FROM users 
         WHERE verification_token = ? AND status = 'active'",
        [$token]
    );
    
    if ($user) {
        if ($user['is_verified']) {
            $error = 'This email address has already been verified.';
        } else {
            // Verify the user
            $updated = $db->update(
                'users',
                [
                    'is_verified' => true,
                    'verification_token' => null
                ],
                'id = ?',
                [$user['id']]
            );
            
            if ($updated) {
                $success = true;
                flash_message('Email verified successfully! You can now login to your account.', 'success');
            } else {
                $error = 'Failed to verify email. Please try again.';
            }
        }
    } else {
        $error = 'Invalid or expired verification link.';
    }
} else {
    $error = 'No verification token provided.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - MetalTees</title>
    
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
                    <a href="login.php" class="btn btn-outline-metal">Login</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Verification Result -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="metal-card p-4">
                        <div class="text-center">
                            <?php if ($success): ?>
                            <div class="mb-4">
                                <i class="fas fa-check-circle fa-3x text-success"></i>
                            </div>
                            <h2 class="text-metal mb-3">Email Verified!</h2>
                            <p class="text-muted mb-4">
                                Your email address has been verified successfully. You can now login to your MetalTees account.
                            </p>
                            <a href="login.php" class="btn btn-metal">Login Now</a>
                            <?php else: ?>
                            <div class="mb-4">
                                <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
                            </div>
                            <h2 class="text-metal mb-3">Verification Failed</h2>
                            <p class="text-muted mb-4">
                                <?= htmlspecialchars($error) ?>
                            </p>
                            <div class="d-grid gap-2">
                                <a href="register.php" class="btn btn-metal">Create New Account</a>
                                <a href="login.php" class="btn btn-outline-metal">Back to Login</a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

