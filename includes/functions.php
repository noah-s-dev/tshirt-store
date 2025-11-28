<?php
// Utility Functions
function sanitize_input($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_phone($phone) {
    return preg_match('/^[\+]?[1-9][\d]{0,15}$/', $phone);
}

function validate_password($password) {
    // Password must be at least 8 characters with uppercase, lowercase, and number
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/', $password);
}

function validate_required_fields($required_fields, $data) {
    $errors = [];
    foreach ($required_fields as $field) {
        if (empty(trim($data[$field] ?? ''))) {
            $field_name = ucwords(str_replace('_', ' ', $field));
            $errors[] = "$field_name is required.";
        }
    }
    return $errors;
}

function format_price($price) {
    return '$' . number_format($price, 2);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function flash_message($message, $type = 'info') {
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type
    ];
}

function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function get_session_id() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return session_id();
}

// User Authentication Functions
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function get_logged_in_user() {
    global $db;
    
    if (!is_logged_in()) {
        return null;
    }
    
    $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
    
    // If user not found in database but session exists, clear the session
    if ($user === false) {
        logout_user();
        return null;
    }
    
    return $user;
}

function login_user($user_id) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['login_time'] = time();
    
    // Regenerate session ID for security
    session_regenerate_id(true);
}

function get_categories() {
    global $db;
    return $db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
}

function get_product_by_slug($slug) {
    global $db;
    return $db->fetch(
        "SELECT p.*, c.name as category_name, c.slug as category_slug 
         FROM products p 
         LEFT JOIN categories c ON p.category_id = c.id 
         WHERE p.slug = ? AND p.is_active = 1",
        [$slug]
    );
}

function get_product_variants($product_id) {
    global $db;
    return $db->fetchAll(
        "SELECT * FROM product_variants 
         WHERE product_id = ? AND is_active = 1 
         ORDER BY size, color",
        [$product_id]
    );
}

function get_cart_items($user_id, $session_id = null) {
    global $db;
    
    if ($user_id) {
        return $db->fetchAll(
            "SELECT c.*, p.name as product_name, p.base_price, p.image_url,
                    pv.size, pv.color, pv.sku, pv.price_adjustment, pv.id as product_variant_id
             FROM cart c
             JOIN product_variants pv ON c.product_variant_id = pv.id
             JOIN products p ON pv.product_id = p.id
             WHERE c.user_id = ?
             ORDER BY c.created_at DESC",
            [$user_id]
        );
    } else {
        return $db->fetchAll(
            "SELECT c.*, p.name as product_name, p.base_price, p.image_url,
                    pv.size, pv.color, pv.sku, pv.price_adjustment, pv.id as product_variant_id
             FROM cart c
             JOIN product_variants pv ON c.product_variant_id = pv.id
             JOIN products p ON pv.product_id = p.id
             WHERE c.session_id = ?
             ORDER BY c.created_at DESC",
            [$session_id]
        );
    }
}

function calculate_cart_total($cart_items) {
    $total = 0;
    foreach ($cart_items as $item) {
        $item_price = $item['base_price'] + $item['price_adjustment'];
        $total += $item_price * $item['quantity'];
    }
    return $total;
}

function get_site_setting($key, $default = null) {
    // For now, return default values
    $settings = [
        'tax_rate' => 8.25,
        'shipping_rate' => 9.99
    ];
    
    return $settings[$key] ?? $default;
}

function generate_order_number() {
    return 'MT' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function require_login() {
    if (!is_logged_in()) {
        flash_message('Please login to access this page.', 'warning');
        redirect('login.php');
    }
}

function logout_user() {
    session_unset();
    session_destroy();
}

// Password and Token Functions
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

// Helper function to get base URL without port
function get_base_url() {
    $site_url = rtrim(SITE_URL, '/');
    
    // Get project directory from script path (e.g., /tshirt-store/verify.php -> /tshirt-store)
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
    $script_dir = dirname($script_name);
    $script_dir = str_replace('\\', '/', $script_dir);
    
    // Remove leading slash and get first segment (project name)
    $script_dir = trim($script_dir, '/');
    if (!empty($script_dir)) {
        $path_parts = explode('/', $script_dir);
        $project_name = $path_parts[0];
        // Only append if it's a valid project directory (not empty and not a PHP file)
        if (!empty($project_name) && !preg_match('/\.php$/', $project_name)) {
            return $site_url . '/' . $project_name;
        }
    }
    
    // Fallback: use SITE_URL as is
    return $site_url;
}

// Email Functions
function send_verification_email($email, $token) {
    // For development purposes, we'll return true
    // In production, you would implement actual email sending
    // using PHPMailer, SendGrid, or similar service
    
    $subject = "Verify Your MetalTees Account";
    $base_url = get_base_url();
    $verification_url = $base_url . "/verify.php?token=" . $token;
    
    $message = "
    <html>
    <head>
        <title>Verify Your Account</title>
    </head>
    <body>
        <h2>Welcome to MetalTees!</h2>
        <p>Thank you for registering with us. Please click the link below to verify your email address:</p>
        <p><a href='{$verification_url}'>Verify My Account</a></p>
        <p>If the link doesn't work, copy and paste this URL into your browser:</p>
        <p>{$verification_url}</p>
        <p>This link will expire in 24 hours.</p>
        <p>If you didn't create this account, please ignore this email.</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@metaltees.com" . "\r\n";
    
    // For development, log the email instead of sending it
    error_log("Verification email for {$email}: {$verification_url}");
    
    // Uncomment the line below when you have proper email configuration
    // return mail($email, $subject, $message, $headers);
    
    // For now, return true to allow registration to complete
    return true;
}

function send_password_reset_email($email, $token) {
    // Similar to verification email, implement as needed
    $subject = "Reset Your MetalTees Password";
    $base_url = get_base_url();
    $reset_url = $base_url . "/reset-password.php?token=" . $token;
    
    $message = "
    <html>
    <head>
        <title>Password Reset</title>
    </head>
    <body>
        <h2>Password Reset Request</h2>
        <p>You requested a password reset for your MetalTees account. Click the link below to reset your password:</p>
        <p><a href='{$reset_url}'>Reset My Password</a></p>
        <p>If the link doesn't work, copy and paste this URL into your browser:</p>
        <p>{$reset_url}</p>
        <p>This link will expire in 1 hour.</p>
        <p>If you didn't request this reset, please ignore this email.</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@metaltees.com" . "\r\n";
    
    // For development, log the email instead of sending it
    error_log("Password reset email for {$email}: {$reset_url}");
    
    // Uncomment the line below when you have proper email configuration
    // return mail($email, $subject, $message, $headers);
    
    // For now, return true
    return true;
}
?>

