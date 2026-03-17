<?php
/**
 * gallery.php — Gallery Page
 * Displays all paintings with category filter, search, and add-to-cart.
 */
$pageTitle = 'Gallery — Olivia Wilson';
require_once 'includes/header.php';

// Get unique categories
$catResult = $conn->query("SELECT DISTINCT category FROM paintings ORDER BY category");
$categories = [];
while ($row = $catResult->fetch_assoc()) $categories[] = $row['category'];

// Handle search
$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$whereClause = $search ? "WHERE title LIKE '%$search%' OR artist LIKE '%$search%' OR category LIKE '%$search%'" : '';
$paintings = $conn->query("SELECT * FROM paintings $whereClause ORDER BY created_at DESC");
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <h1>Our Gallery</h1>
    <p>Browse our complete collection of original paintings</p>
</section>

<section class="container">

    <!-- Search Bar -->
    <div style="display:flex; justify-content:center; margin: 2rem 0 1rem;">
        <form method="GET" style="display:flex; gap:0.5rem; width:100%; max-width:500px;">
            <input 
                type="text" 
                name="search" 
                placeholder="Search paintings, artists, styles..." 
                value="<?= htmlspecialchars($search) ?>"
                style="flex:1; padding:0.65rem 1rem; border:1.5px solid var(--tan); border-radius:var(--radius); font-family:var(--font-body); font-size:0.9rem; background:white; outline:none;"
            >
            <button type="submit" class="btn-primary" style="padding:0.65rem 1.2rem;">
                <i class="fas fa-search"></i>
            </button>
            <?php if ($search): ?>
                <a href="gallery.php" class="btn-outline" style="padding:0.65rem 1rem;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Category Filters -->
    <?php if (!$search && count($categories) > 0): ?>
        <div class="gallery-filters">
            <button class="filter-btn active" data-category="all">All</button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn" data-category="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($search): ?>
        <p style="text-align:center; color:var(--text-light); font-size:0.88rem; margin-bottom:1rem;">
            Search results for "<strong><?= htmlspecialchars($search) ?></strong>" — <?= $paintings->num_rows ?> found
        </p>
    <?php endif; ?>

    <!-- Paintings Grid -->
    <?php if ($paintings->num_rows === 0): ?>
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>No paintings found</h3>
            <p>Try a different search term or browse all categories.</p>
            <a href="gallery.php" class="btn-outline" style="margin-top:1rem;">View All</a>
        </div>
    <?php else: ?>
        <div class="paintings-grid">
            <?php while ($p = $paintings->fetch_assoc()): ?>
                <div class="painting-card" data-category="<?= htmlspecialchars($p['category']) ?>">
                    <div class="img-wrap">
                        <img 
                            src="<?= file_exists($p['image']) ? htmlspecialchars($p['image']) : 'https://placehold.co/400x500/D9C4A8/8B6347?text=' . urlencode($p['title']) ?>"
                            alt="<?= htmlspecialchars($p['title']) ?>"
                            loading="lazy"
                        >
                        <button class="wishlist-btn" title="Save"><i class="far fa-heart"></i></button>
                    </div>
                    <div class="painting-info">
                        <div class="painting-meta">
                            <span class="painting-title"><?= htmlspecialchars($p['title']) ?></span>
                            <span class="painting-price">$<?= number_format($p['price'], 2) ?></span>
                        </div>
                        <div class="painting-artist">by <?= htmlspecialchars($p['artist'] ?? 'Unknown') ?></div>
                        <?php if ($p['description']): ?>
                            <p style="font-size:0.78rem; color:var(--text-light); margin-bottom:0.7rem; line-height:1.5;">
                                <?= htmlspecialchars(mb_strimwidth($p['description'], 0, 80, '...')) ?>
                            </p>
                        <?php endif; ?>
                       
                        <button class="btn-cart" onclick="addToCart(<?= $p['id'] ?>, this)">
                            ADD TO CART
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</section>

<?php require_once 'includes/footer.php'; ?>
