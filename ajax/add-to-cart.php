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

$product_id = intval($_POST['product_id'] ?? 0);
$variant_id = intval($_POST['variant_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if (!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Product ID is required']);
    exit;
}

// Check if product exists and is active
$product = $db->fetch("SELECT id FROM products WHERE id = ? AND is_active = 1", [$product_id]);

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

// If variant_id is provided, validate it
if ($variant_id) {
    $variant = $db->fetch(
        "SELECT id, stock_quantity FROM product_variants 
         WHERE id = ? AND product_id = ? AND is_active = 1",
        [$variant_id, $product_id]
    );
    
    if (!$variant) {
        echo json_encode(['success' => false, 'message' => 'Product variant not found']);
        exit;
    }
    
    if ($variant['stock_quantity'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
        exit;
    }
}

// Get user ID or session ID
$user_id = is_logged_in() ? $_SESSION['user_id'] : null;
$session_id = $user_id ? null : get_session_id();

try {
    // Check if item already exists in cart
    $existing_item = null;
    
    if ($variant_id) {
        if ($user_id) {
            $existing_item = $db->fetch(
                "SELECT id, quantity FROM cart WHERE user_id = ? AND product_variant_id = ?",
                [$user_id, $variant_id]
            );
        } else {
            $existing_item = $db->fetch(
                "SELECT id, quantity FROM cart WHERE session_id = ? AND product_variant_id = ?",
                [$session_id, $variant_id]
            );
        }
    }
    
    if ($existing_item) {
        // Update existing item
        $new_quantity = $existing_item['quantity'] + $quantity;
        
        // Check stock again for new quantity
        if ($variant_id && $variant['stock_quantity'] < $new_quantity) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock for requested quantity']);
            exit;
        }
        
        $updated = $db->update(
            'cart',
            ['quantity' => $new_quantity],
            'id = ?',
            [$existing_item['id']]
        );
        
        if (!$updated) {
            echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
            exit;
        }
    } else {
        // Add new item
        $cart_data = [
            'user_id' => $user_id,
            'session_id' => $session_id,
            'quantity' => $quantity
        ];
        
        if ($variant_id) {
            $cart_data['product_variant_id'] = $variant_id;
        } else {
            // For products without variants, we need to handle this differently
            // For now, we'll require variant selection
            echo json_encode(['success' => false, 'message' => 'Please select size and color']);
            exit;
        }
        
        $cart_id = $db->insert('cart', $cart_data);
        
        if (!$cart_id) {
            echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
            exit;
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Item added to cart successfully']);
    
} catch (Exception $e) {
    error_log("Add to cart error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while adding item to cart']);
}
?>

