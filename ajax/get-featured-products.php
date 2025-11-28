<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get featured products
$products = $db->fetchAll(
    "SELECT p.*, c.name as category_name, c.slug as category_slug 
     FROM products p 
     LEFT JOIN categories c ON p.category_id = c.id 
     WHERE p.is_active = 1 AND p.is_featured = 1 
     ORDER BY p.created_at DESC 
     LIMIT 8"
);

if (empty($products)) {
    // If no featured products, get latest products
    $products = $db->fetchAll(
        "SELECT p.*, c.name as category_name, c.slug as category_slug 
         FROM products p 
         LEFT JOIN categories c ON p.category_id = c.id 
         WHERE p.is_active = 1 
         ORDER BY p.created_at DESC 
         LIMIT 8"
    );
}

echo json_encode([
    'success' => true,
    'products' => $products
]);
?>

