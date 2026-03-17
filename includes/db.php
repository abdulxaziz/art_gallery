<?php
/**
 * db.php - Database Connection & Setup
 * Connects to MySQL and creates tables if they don't exist.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'painting_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
$conn->select_db(DB_NAME);

// Create users table
$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

// Create paintings table
$conn->query("
    CREATE TABLE IF NOT EXISTS paintings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        description TEXT,
        image VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        artist VARCHAR(100) DEFAULT 'Unknown',
        category VARCHAR(50) DEFAULT 'General',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

// Create cart table
$conn->query("
    CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        painting_id INT NOT NULL,
        quantity INT DEFAULT 1,
        added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (painting_id) REFERENCES paintings(id) ON DELETE CASCADE
    )
");

// Create contact_messages table
$conn->query("
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        message TEXT NOT NULL,
        sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

// Insert default admin if not exists (password: admin123)
$adminCheck = $conn->query("SELECT id FROM users WHERE role='admin' LIMIT 1");
if ($adminCheck->num_rows === 0) {
    $adminPass = md5('admin123');
    $conn->query("INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@artgallery.com', '$adminPass', 'admin')");
}

// Insert sample paintings if table is empty
$paintCheck = $conn->query("SELECT id FROM paintings LIMIT 1");
if ($paintCheck->num_rows === 0) {
    $samples = [
        ["Sunset Over the Mountains", "A breathtaking view of golden hues painting the sky as the sun dips behind majestic peaks.", "uploads/sample1.jpg", 250.00, "Elena Ross", "Landscape"],
        ["Ocean Dreams", "Soft blues and greens blend together in this serene seascape capturing the gentle rhythm of waves.", "uploads/sample2.jpg", 320.00, "Marco Bell", "Seascape"],
        ["City Lights at Dusk", "Urban energy captured in warm amber and violet tones as the city transitions into night.", "uploads/sample3.jpg", 180.00, "Priya Kapoor", "Urban"],
        ["Spring Blossoms", "Delicate cherry blossoms in full bloom, celebrating the renewal of life and color.", "uploads/sample4.jpg", 150.00, "Yuki Tanaka", "Floral"],
        ["Abstract Soul", "Bold geometric shapes and contrasting colors explore the depth of human emotion.", "uploads/sample5.jpg", 420.00, "Alex Mercer", "Abstract"],
        ["Golden Harvest", "Rolling fields of wheat bathed in afternoon light, a tribute to nature's abundance.", "uploads/sample6.jpg", 290.00, "Elena Ross", "Landscape"],
    ];
    foreach ($samples as $p) {
        $stmt = $conn->prepare("INSERT INTO paintings (title, description, image, price, artist, category) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdss", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5]);
        $stmt->execute();
    }
}
?>
