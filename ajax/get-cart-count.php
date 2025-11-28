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

// Get user ID or session ID
$user_id = is_logged_in() ? $_SESSION['user_id'] : null;
$session_id = $user_id ? null : get_session_id();

try {
    $count = 0;
    
    if ($user_id) {
        $result = $db->fetch(
            "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?",
            [$user_id]
        );
    } else {
        $result = $db->fetch(
            "SELECT SUM(quantity) as total FROM cart WHERE session_id = ?",
            [$session_id]
        );
    }
    
    $count = intval($result['total'] ?? 0);
    
    echo json_encode(['success' => true, 'count' => $count]);
    
} catch (Exception $e) {
    error_log("Get cart count error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
?>

