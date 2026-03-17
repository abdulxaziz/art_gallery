<?php
/**
 * index.php — Home Page
 * Displays hero banner + 4 featured paintings.
 */
$pageTitle = 'Olivia Wilson — Art Gallery';
require_once 'includes/header.php';

// Fetch 4 latest paintings for featured section
$featured = $conn->query("SELECT * FROM paintings ORDER BY created_at DESC LIMIT 4");
?>

<!-- HERO BANNER -->
<section class="hero-banner" style="background: linear-gradient(135deg, #D9C4A8 0%, #B8956A 100%); min-height: 300px;">
    <div class="hero-content">
        <h1>New collection is live now!</h1>
        <p>Discover timeless pieces crafted with passion and purpose</p>
        <br>
        <a href="gallery.php" class="btn-primary" style="margin-top:1rem;">Explore Gallery</a>
    </div>
</section>

<!-- FLASH MESSAGE -->
<?php if (isset($_GET['msg'])): ?>
    <div class="flash info container"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<!-- FEATURED PAINTINGS -->
<section class="container">
    <div class="section-title">
        <h2>Featured Paintings</h2>
        <p>Handpicked selections from our finest collection</p>
        <div class="divider"></div>
    </div>

    <?php if ($featured->num_rows === 0): ?>
        <div class="empty-state">
            <i class="fas fa-paint-brush"></i>
            <h3>No paintings yet</h3>
            <p>Check back soon — new works are being added!</p>
            <?php if (isAdmin()): ?>
                <a href="upload.php" class="btn-primary" style="margin-top:1rem;">Upload First Painting</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="paintings-grid">
            <?php while ($p = $featured->fetch_assoc()): ?>
                <div class="painting-card" data-category="<?= htmlspecialchars($p['category']) ?>">
                    <div class="img-wrap">
                        <img 
                            src="<?= file_exists($p['image']) ? htmlspecialchars($p['image']) : 'https://placehold.co/400x500/D9C4A8/8B6347?text=' . urlencode($p['title']) ?>"
                            alt="<?= htmlspecialchars($p['title']) ?>"
                            loading="lazy"
                        >
                        <button class="wishlist-btn" title="Save to wishlist"><i class="far fa-heart"></i></button>
                    </div>
                    <div class="painting-info">
                        <div class="painting-meta">
                            <span class="painting-title"><?= htmlspecialchars($p['title']) ?></span>
                            <span class="painting-price">$<?= number_format($p['price'], 2) ?></span>
                        </div>
                        <div class="painting-artist">by <?= htmlspecialchars($p['artist'] ?? 'Unknown') ?></div>
                        
                        <button class="btn-cart" onclick="addToCart(<?= $p['id'] ?>, this)">
                            ADD TO CART
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div style="text-align:center; padding-bottom:3rem;">
            <a href="gallery.php" class="btn-outline">View All Paintings</a>
        </div>
    <?php endif; ?>
</section>

<!-- WHY CHOOSE US -->
<section style="background: var(--cream-dark); padding: 4rem 0;">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us</h2>
            <p>Art that speaks to the soul</p>
            <div class="divider"></div>
        </div>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:2rem; margin-top:2rem;">
            <?php foreach([
                ['fa-paint-brush','Original Art','Every piece is an original, hand-crafted work by our curated artists.'],
                ['fa-shipping-fast','Free Shipping','Complimentary shipping on all orders over $200.'],
                ['fa-shield-alt','Authenticity Cert.','Each painting comes with a certificate of authenticity.'],
                ['fa-undo','Easy Returns','30-day hassle-free return policy.'],
            ] as $f): ?>
            <div style="text-align:center; padding:1.5rem;">
                <i class="fas <?= $f[0] ?>" style="font-size:2rem; color:var(--caramel); margin-bottom:1rem;"></i>
                <h4 style="font-family:var(--font-display); color:var(--dark-brown); margin-bottom:0.4rem;"><?= $f[1] ?></h4>
                <p style="font-size:0.85rem; color:var(--text-light);"><?= $f[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
