<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Validate CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$cart_id = intval($_POST['cart_id'] ?? 0);

if (!$cart_id) {
    echo json_encode(['success' => false, 'message' => 'Cart item ID is required']);
    exit;
}

// Get user ID or session ID
$user_id = is_logged_in() ? $_SESSION['user_id'] : null;
$session_id = $user_id ? null : get_session_id();

try {
    // Verify ownership of cart item
    $where_clause = 'id = ?';
    $params = [$cart_id];
    
    if ($user_id) {
        $where_clause .= ' AND user_id = ?';
        $params[] = $user_id;
    } else {
        $where_clause .= ' AND session_id = ?';
        $params[] = $session_id;
    }
    
    $cart_item = $db->fetch("SELECT id FROM cart WHERE $where_clause", $params);
    
    if (!$cart_item) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    // Remove item from cart
    $deleted = $db->delete('cart', 'id = ?', [$cart_id]);
    
    if ($deleted) {
        echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to remove item from cart']);
    }
    
} catch (Exception $e) {
    error_log("Remove from cart error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while removing item from cart']);
}
?>

