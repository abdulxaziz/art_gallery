<?php
/**
 * admin.php — Admin Management Panel
 * Admin can view, delete paintings, and view contact messages.
 */
$pageTitle = 'Admin Panel — Olivia Wilson';
require_once 'includes/auth.php';
requireAdmin(); // Only admins allowed
require_once 'includes/db.php';

$success = '';
$error   = '';

// Handle delete painting
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Get image path first
    $res = $conn->query("SELECT image FROM paintings WHERE id = $id LIMIT 1");
    if ($res->num_rows > 0) {
        $img = $res->fetch_assoc()['image'];
        // Delete from DB
        $conn->query("DELETE FROM paintings WHERE id = $id");
        // Remove image file if it exists
        if (file_exists($img)) unlink($img);
        $success = "Painting #$id deleted successfully.";
    } else {
        $error = "Painting not found.";
    }
}

// Fetch all paintings
$paintings = $conn->query("SELECT * FROM paintings ORDER BY created_at DESC");

// Fetch recent messages
$messages  = $conn->query("SELECT * FROM contact_messages ORDER BY sent_at DESC LIMIT 20");

// Stats
$totalPaintings = $conn->query("SELECT COUNT(*) as n FROM paintings")->fetch_assoc()['n'];
$totalUsers     = $conn->query("SELECT COUNT(*) as n FROM users WHERE role='user'")->fetch_assoc()['n'];
$totalOrders    = $conn->query("SELECT COUNT(*) as n FROM contact_messages")->fetch_assoc()['n'];
$totalCartItems = $conn->query("SELECT COUNT(*) as n FROM cart")->fetch_assoc()['n'];

require_once 'includes/header.php';
?>

<section class="container admin-page">
    <div class="admin-header">
        <h2>Admin Panel</h2>
        <a href="upload.php" class="btn-primary"><i class="fas fa-plus"></i> Upload Painting</a>
    </div>

    <?php if ($success): ?>
        <div class="flash success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="flash error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:1rem; margin-bottom:2rem;">
        <?php foreach ([
            ['fas fa-paint-brush', $totalPaintings, 'Paintings',    '#B8956A'],
            ['fas fa-users',       $totalUsers,     'Users',        '#8B6347'],
            ['fas fa-envelope',    $totalOrders,    'Messages',     '#D9C4A8'],
            ['fas fa-shopping-bag',$totalCartItems, 'Cart Items',   '#4A3728'],
        ] as $s): ?>
        <div style="background:white; border-radius:var(--radius); padding:1.5rem; text-align:center; box-shadow:var(--shadow);">
            <i class="<?= $s[0] ?>" style="font-size:1.8rem; color:<?= $s[3] ?>; margin-bottom:0.5rem;"></i>
            <div style="font-family:var(--font-display); font-size:2rem; color:var(--dark-brown);"><?= $s[1] ?></div>
            <div style="font-size:0.78rem; color:var(--text-light); font-weight:600; letter-spacing:0.08em; text-transform:uppercase;"><?= $s[2] ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Paintings Table -->
    <h3 style="font-family:var(--font-display); color:var(--dark-brown); margin-bottom:1rem; font-size:1.4rem;">Manage Paintings</h3>
    <?php if ($paintings->num_rows === 0): ?>
        <div class="empty-state">
            <i class="fas fa-paint-brush"></i>
            <h3>No paintings yet</h3>
            <a href="upload.php" class="btn-primary" style="margin-top:1rem;">Upload First</a>
        </div>
    <?php else: ?>
        <div class="admin-table" style="margin-bottom:3rem;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Artist</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = $paintings->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $p['id'] ?></td>
                        <td>
                            <img 
                                class="admin-thumb"
                                src="<?= file_exists($p['image']) ? htmlspecialchars($p['image']) : 'https://placehold.co/50x50/D9C4A8/8B6347?text=Art' ?>"
                                alt="<?= htmlspecialchars($p['title']) ?>"
                            >
                        </td>
                        <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
                        <td><?= htmlspecialchars($p['artist'] ?? '—') ?></td>
                        <td>
                            <span class="badge badge-new"><?= htmlspecialchars($p['category'] ?? '—') ?></span>
                        </td>
                        <td><strong>$<?= number_format($p['price'], 2) ?></strong></td>
                        <td style="font-size:0.78rem; color:var(--text-light);"><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                        <td>
                            <a href="admin.php?delete=<?= $p['id'] ?>" 
                               class="btn-danger"
                               onclick="return confirm('Delete \'<?= addslashes($p['title']) ?>\'? This cannot be undone.')">
                               <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Messages Table -->
    <h3 style="font-family:var(--font-display); color:var(--dark-brown); margin-bottom:1rem; font-size:1.4rem;">Contact Messages & Orders</h3>
    <?php if ($messages->num_rows === 0): ?>
        <p style="color:var(--text-light); font-size:0.9rem;">No messages yet.</p>
    <?php else: ?>
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($m = $messages->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $m['id'] ?></td>
                        <td><?= htmlspecialchars($m['name']) ?></td>
                        <td><a href="mailto:<?= htmlspecialchars($m['email']) ?>" style="color:var(--caramel);"><?= htmlspecialchars($m['email']) ?></a></td>
                        <td><?= htmlspecialchars($m['phone'] ?: '—') ?></td>
                        <td style="max-width:280px; font-size:0.82rem; color:var(--text-light);">
                            <?= htmlspecialchars(mb_strimwidth($m['message'], 0, 120, '...')) ?>
                        </td>
                        <td style="font-size:0.78rem; color:var(--text-light);"><?= date('M j, Y', strtotime($m['sent_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>
