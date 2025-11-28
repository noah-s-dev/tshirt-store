<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Logout user
logout_user();

// Clear remember me cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Set flash message and redirect
flash_message('You have been logged out successfully.', 'success');
redirect('index.php');
?>

