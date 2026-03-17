<?php
/**
 * header.php - Shared Navigation Header
 * Included at the top of every page.
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
$cartCount = getCartCount($conn);
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Olivia Wilson Art Gallery' ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">Olivia Wilson</a>
        <nav class="main-nav">
            <a href="index.php" class="<?= $currentPage==='index.php'?'active':'' ?>">HOME</a>
            <a href="gallery.php" class="<?= $currentPage==='gallery.php'?'active':'' ?>">GALLERY</a>
            <a href="contact.php" class="<?= $currentPage==='contact.php'?'active':'' ?>">CONTACT</a>
            <?php if (isAdmin()): ?>
                <a href="upload.php" class="<?= $currentPage==='upload.php'?'active':'' ?>">UPLOAD</a>
                <a href="admin.php" class="<?= $currentPage==='admin.php'?'active':'' ?>">MANAGE</a>
            <?php endif; ?>
        </nav>
        <div class="header-actions">
            <a href="cart.php" class="cart-icon" title="Cart">
                <i class="fas fa-shopping-bag"></i>
                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            <?php if (isLoggedIn()): ?>
                <div class="user-menu">
                    <i class="fas fa-user-circle"></i>
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php" class="logout-link">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-login"><i class="fas fa-user"></i></a>
            <?php endif; ?>
        </div>
        <button class="mobile-toggle" onclick="toggleMenu()"><i class="fas fa-bars"></i></button>
    </div>
</header>

<!-- Mobile Nav -->
<div class="mobile-nav" id="mobileNav">
    <a href="index.php">Home</a>
    <a href="gallery.php">Gallery</a>
    <a href="contact.php">Contact</a>
    <?php if (isAdmin()): ?>
        <a href="upload.php">Upload</a>
        <a href="admin.php">Manage</a>
    <?php endif; ?>
    <?php if (isLoggedIn()): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>
</div>
