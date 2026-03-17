<!-- ====== FOOTER ====== -->
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <h3 class="footer-logo">Olivia Wilson</h3>
            <p>Curating timeless art for modern souls. Each piece tells a story waiting to find its home.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        <div class="footer-links">
            <h4>Explore</h4>
            <a href="index.php">Home</a>
            <a href="gallery.php">Gallery</a>
            <a href="contact.php">Contact</a>
            <a href="cart.php">Cart</a>
        </div>
        <div class="footer-links">
            <h4>Account</h4>
            <a href="login.php">Login</a>
            <a href="login.php?tab=register">Register</a>
            <?php if (isAdmin()): ?>
                <a href="upload.php">Upload Painting</a>
                <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p><i class="fas fa-envelope"></i> hello@oliviawilson.art</p>
            <p><i class="fas fa-phone"></i> +1 (555) 012-3456</p>
            <p><i class="fas fa-map-marker-alt"></i> 42 Gallery Row, New York, NY</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Olivia Wilson Art Gallery. All rights reserved.</p>
    </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
