<?php
/**
 * auth.php - Authentication Helper
 * Handles session management, login checks, and user utilities.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Check if a user is logged in */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/** Check if current user is admin */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/** Redirect if not logged in */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php?msg=Please login to continue.");
        exit();
    }
}

/** Redirect if not admin */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: index.php?msg=Access denied.");
        exit();
    }
}

/** Get cart item count for logged-in user */
function getCartCount($conn) {
    if (!isLoggedIn()) return 0;
    $uid = $_SESSION['user_id'];
    $result = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}
?>
