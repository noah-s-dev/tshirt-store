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
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if (!$cart_id) {
    echo json_encode(['success' => false, 'message' => 'Cart item ID is required']);
    exit;
}

// Get user ID or session ID
$user_id = is_logged_in() ? $_SESSION['user_id'] : null;
$session_id = $user_id ? null : get_session_id();

try {
    // Verify ownership and get cart item details
    $where_clause = 'c.id = ?';
    $params = [$cart_id];
    
    if ($user_id) {
        $where_clause .= ' AND c.user_id = ?';
        $params[] = $user_id;
    } else {
        $where_clause .= ' AND c.session_id = ?';
        $params[] = $session_id;
    }
    
    $cart_item = $db->fetch(
        "SELECT c.id, c.product_variant_id, pv.stock_quantity 
         FROM cart c 
         JOIN product_variants pv ON c.product_variant_id = pv.id 
         WHERE $where_clause",
        $params
    );
    
    if (!$cart_item) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    // Check stock availability
    if ($cart_item['stock_quantity'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'Insufficient stock for requested quantity']);
        exit;
    }
    
    // Update cart item quantity
    $updated = $db->update(
        'cart',
        ['quantity' => $quantity],
        'id = ?',
        [$cart_id]
    );
    
    if ($updated) {
        echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
    }
    
} catch (Exception $e) {
    error_log("Update cart error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while updating cart']);
}
?>

