<?php
/**
 * cart_action.php — AJAX Cart Handler
 * Handles add and remove cart actions, returns JSON.
 */
require_once 'includes/auth.php';
require_once 'includes/db.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login to add items to cart.', 'redirect' => 'login.php']);
        exit();
    }

    $userId     = intval($_SESSION['user_id']);
    $paintingId = intval($_POST['painting_id']);

    // Check painting exists
    $check = $conn->query("SELECT id FROM paintings WHERE id = $paintingId LIMIT 1");
    if ($check->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Painting not found.']);
        exit();
    }

    // Check if already in cart — increment quantity
    $existing = $conn->query("SELECT id FROM cart WHERE user_id = $userId AND painting_id = $paintingId LIMIT 1");
    if ($existing->num_rows > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id = $userId AND painting_id = $paintingId");
    } else {
        $conn->query("INSERT INTO cart (user_id, painting_id, quantity) VALUES ($userId, $paintingId, 1)");
    }

    echo json_encode(['success' => true, 'message' => 'Added to cart!']);
}

elseif ($action === 'remove') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit();
    }

    $cartId = intval($_POST['cart_id']);
    $userId = intval($_SESSION['user_id']);

    // Ensure the cart item belongs to the logged-in user
    $conn->query("DELETE FROM cart WHERE id = $cartId AND user_id = $userId");
    echo json_encode(['success' => true, 'message' => 'Item removed.']);
}

else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
?>
