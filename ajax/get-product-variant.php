<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$product_id = intval($_GET['product_id'] ?? 0);
$size = sanitize_input($_GET['size'] ?? '');
$color = sanitize_input($_GET['color'] ?? '');

if (!$product_id || !$size || !$color) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

// Get product base price
$product = $db->fetch("SELECT base_price FROM products WHERE id = ? AND is_active = 1", [$product_id]);

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

// Get variant
$variant = $db->fetch(
    "SELECT * FROM product_variants 
     WHERE product_id = ? AND size = ? AND color = ? AND is_active = 1",
    [$product_id, $size, $color]
);

if (!$variant) {
    echo json_encode(['success' => false, 'message' => 'Variant not found']);
    exit;
}

echo json_encode([
    'success' => true,
    'variant' => $variant,
    'base_price' => $product['base_price']
]);
?>

