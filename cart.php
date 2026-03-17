<?php
/**
 * cart.php — Shopping Cart Page
 * Shows user's cart items + checkout / contact form.
 */
$pageTitle = 'My Cart — Olivia Wilson';
require_once 'includes/header.php';

$cartItems = [];
$total = 0;

if (isLoggedIn()) {
    $uid = $_SESSION['user_id'];
    $result = $conn->query("
        SELECT cart.id AS cart_id, paintings.*, cart.quantity
        FROM cart
        JOIN paintings ON cart.painting_id = paintings.id
        WHERE cart.user_id = $uid
        ORDER BY cart.added_at DESC
    ");
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $total += $row['price'] * $row['quantity'];
    }
}

// Handle checkout form submission
$checkoutSuccess = '';
$checkoutError   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (!isLoggedIn()) {
        $checkoutError = 'Please login to complete purchase.';
    } elseif (empty($cartItems)) {
        $checkoutError = 'Your cart is empty.';
    } else {
        $name    = $conn->real_escape_string(trim($_POST['buyer_name']));
        $email   = $conn->real_escape_string(trim($_POST['buyer_email']));
        $phone   = $conn->real_escape_string(trim($_POST['buyer_phone'] ?? ''));
        $address = $conn->real_escape_string(trim($_POST['buyer_address'] ?? ''));

        // Build message with cart contents
        $itemList = '';
        foreach ($cartItems as $ci) {
            $itemList .= "- {$ci['title']} x{$ci['quantity']} @ \${$ci['price']}\n";
        }
        $message = "Order from $name ($email)\nPhone: $phone\nAddress: $address\n\nItems:\n$itemList\nTotal: \$$total";
        $message = $conn->real_escape_string($message);

        $conn->query("INSERT INTO contact_messages (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')");
        // Clear cart after order
        $conn->query("DELETE FROM cart WHERE user_id = {$_SESSION['user_id']}");
        $checkoutSuccess = 'Thank you! Your order has been received. We\'ll contact you shortly.';
        $cartItems = [];
        $total = 0;
    }
}
?>

<section class="page-hero">
    <h1>My Cart</h1>
    <p>Review your selected artworks before purchase</p>
</section>

<section class="container cart-page">

    <?php if ($checkoutSuccess): ?>
        <div class="flash success"><?= htmlspecialchars($checkoutSuccess) ?></div>
    <?php endif; ?>
    <?php if ($checkoutError): ?>
        <div class="flash error"><?= htmlspecialchars($checkoutError) ?></div>
    <?php endif; ?>

    <?php if (!isLoggedIn()): ?>
        <div class="empty-state">
            <i class="fas fa-lock"></i>
            <h3>Login Required</h3>
            <p>Please login to view your cart and make purchases.</p>
            <a href="login.php" class="btn-primary" style="margin-top:1rem;">Login / Register</a>
        </div>
    <?php elseif (empty($cartItems)): ?>
        <div class="empty-state" id="emptyCartMsg">
            <i class="fas fa-shopping-bag"></i>
            <h3>Your cart is empty</h3>
            <p>Discover beautiful paintings and add them to your cart.</p>
            <a href="gallery.php" class="btn-primary" style="margin-top:1rem;">Browse Gallery</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">

            <!-- Cart Table -->
            <div class="cart-table">
                <table>
                    <thead>
                        <tr>
                            <th>Painting</th>
                            <th>Details</th>
                            <th>Price</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cartTableBody">
                        <?php foreach ($cartItems as $item): ?>
                            <tr id="cart-row-<?= $item['cart_id'] ?>">
                                <td>
                                    <img 
                                        class="cart-item-img"
                                        src="<?= file_exists($item['image']) ? htmlspecialchars($item['image']) : 'https://placehold.co/60x60/D9C4A8/8B6347?text=Art' ?>"
                                        alt="<?= htmlspecialchars($item['title']) ?>"
                                    >
                                </td>
                                <td>
                                    <div class="cart-item-title"><?= htmlspecialchars($item['title']) ?></div>
                                    <div style="font-size:0.78rem; color:var(--text-light);">by <?= htmlspecialchars($item['artist'] ?? 'Unknown') ?></div>
                                    <div style="font-size:0.72rem; color:var(--text-light);">Qty: <?= $item['quantity'] ?></div>
                                </td>
                                <td>
                                    <span class="cart-price-cell" data-price="<?= $item['price'] * $item['quantity'] ?>">
                                        $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="remove-btn" onclick="removeFromCart(<?= $item['cart_id'] ?>, document.getElementById('cart-row-<?= $item['cart_id'] ?>'))">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Cart Summary + Checkout -->
            <div>
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span><?= $total >= 200 ? 'Free' : '$15.00' ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="cartTotal">$<?= number_format($total + ($total >= 200 ? 0 : 15), 2) ?></span>
                    </div>

                    <!-- Checkout Form -->
                    <form method="POST" class="checkout-form" onsubmit="return validateCheckout()">
                        <h4>Delivery Information</h4>
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" id="buyer_name" name="buyer_name" placeholder="Your full name" required>
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" id="buyer_email" name="buyer_email" placeholder="your@email.com" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="buyer_phone" placeholder="+1 555 000 0000">
                        </div>
                        <div class="form-group">
                            <label>Delivery Address</label>
                            <textarea name="buyer_address" placeholder="Street, City, Country" style="min-height:70px;"></textarea>
                        </div>
                        <button type="submit" name="checkout" class="btn-primary" style="width:100%">
                            <i class="fas fa-check"></i> Place Order
                        </button>
                    </form>
                </div>
                <div style="text-align:center; margin-top:1rem;">
                    <a href="gallery.php" class="btn-outline">Continue Shopping</a>
                </div>
            </div>

        </div>
    <?php endif; ?>
</section>

<script>
function validateCheckout() {
    const name  = document.getElementById('buyer_name');
    const email = document.getElementById('buyer_email');
    if (!name.value.trim()) { showToast('Please enter your name.', 'error'); return false; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) { showToast('Enter a valid email.', 'error'); return false; }
    return true;
}
</script>

<?php require_once 'includes/footer.php'; ?>
