<?php
/**
 * upload.php — Upload New Painting (Admin Only)
 */
$pageTitle = 'Upload Painting — Olivia Wilson';
require_once 'includes/auth.php';
requireAdmin(); // Redirect non-admins
require_once 'includes/db.php';

$success = '';
$error   = '';

/* ── Handle Upload ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = $conn->real_escape_string(trim($_POST['title']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $price       = floatval($_POST['price']);
    $artist      = $conn->real_escape_string(trim($_POST['artist'] ?? 'Unknown'));
    $category    = $conn->real_escape_string(trim($_POST['category'] ?? 'General'));

    if (empty($title) || $price <= 0) {
        $error = 'Title and a valid price are required.';
    } elseif (empty($_FILES['image']['name'])) {
        $error = 'Please select an image to upload.';
    } else {
        $file     = $_FILES['image'];
        $allowed  = ['jpg','jpeg','png','gif','webp'];
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $maxSize  = 5 * 1024 * 1024; // 5MB

        if (!in_array($ext, $allowed)) {
            $error = 'Only JPG, PNG, GIF, WEBP files are allowed.';
        } elseif ($file['size'] > $maxSize) {
            $error = 'File size must be under 5MB.';
        } else {
            // Generate unique filename
            $filename = 'painting_' . time() . '_' . rand(100, 999) . '.' . $ext;

            // Full absolute path for moving the file (works on WAMP)
            $uploadDir  = realpath(dirname(__FILE__)) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
            // Relative path saved in the database (used in <img src="">)
            $uploadPath = 'uploads/' . $filename;

            // Create uploads folder if it doesn't exist
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Check if folder is writable
            if (!is_writable($uploadDir)) {
                $error = 'Uploads folder is not writable. Please create the uploads/ folder manually inside painting_website/.';
            } elseif (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                $stmt = $conn->prepare("INSERT INTO paintings (title, description, image, price, artist, category) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssdss", $title, $description, $uploadPath, $price, $artist, $category);
                if ($stmt->execute()) {
                    $success = "\"$title\" was uploaded successfully!";
                } else {
                    $error = 'Database error: ' . $conn->error;
                }
            } else {
                $error = 'Upload failed. Please manually create an uploads/ folder inside your painting_website/ directory.';
            }
        }
    }
}

$categories = ['Landscape','Seascape','Abstract','Floral','Portrait','Urban','General'];
require_once 'includes/header.php';
?>

<section class="upload-page">
    <div class="upload-card">
        <h2>Upload Painting</h2>
        <p class="subtitle">Add a new artwork to the gallery collection</p>

        <?php if ($success): ?>
            <div class="flash success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="flash error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" onsubmit="return validateUploadForm()">

            <!-- Image Upload Area -->
            <div class="image-preview" onclick="document.getElementById('imageInput').click();" id="imgPreviewContainer">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Click to upload painting image</p>
                <small style="color:var(--text-light); font-size:0.75rem;">JPG, PNG, WEBP · Max 5MB</small>
            </div>
            <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewImage(this)">
            <span class="error-text" id="imageError"></span>

            <!-- Title & Price -->
            <div class="form-row">
                <div class="form-group">
                    <label for="title">Painting Title *</label>
                    <input type="text" id="title" name="title" placeholder="e.g. Sunset Over Mountains" value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
                    <span class="error-text" id="titleError"></span>
                </div>
                <div class="form-group">
                    <label for="price">Price (USD) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="1" placeholder="e.g. 250.00" value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '' ?>">
                    <span class="error-text" id="priceError"></span>
                </div>
            </div>

            <!-- Artist & Category -->
            <div class="form-row">
                <div class="form-group">
                    <label for="artist">Artist Name</label>
                    <input type="text" id="artist" name="artist" placeholder="Artist full name" value="<?= isset($_POST['artist']) ? htmlspecialchars($_POST['artist']) : '' ?>">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (isset($_POST['category']) && $_POST['category']===$cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Describe the painting, its story, technique..."><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
            </div>

            <button type="submit" class="btn-primary" style="width:100%;">
                <i class="fas fa-cloud-upload-alt"></i> Upload Painting
            </button>
        </form>

        <div style="margin-top:1.5rem; text-align:center;">
            <a href="admin.php" class="btn-outline">View All Paintings</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
