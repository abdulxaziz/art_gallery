<?php
/**
 * contact.php — Contact Page
 * Allows visitors to send a message/inquiry.
 */
$pageTitle = 'Contact — Olivia Wilson';
require_once 'includes/header.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $conn->real_escape_string(trim($_POST['contact_name']));
    $email   = $conn->real_escape_string(trim($_POST['contact_email']));
    $phone   = $conn->real_escape_string(trim($_POST['contact_phone'] ?? ''));
    $message = $conn->real_escape_string(trim($_POST['contact_message']));

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Name, email, and message are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($message) < 10) {
        $error = 'Message must be at least 10 characters.';
    } else {
        $conn->query("INSERT INTO contact_messages (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')");
        $success = 'Thank you, ' . htmlspecialchars($name) . '! Your message has been sent. We\'ll be in touch soon.';
    }
}
?>

<section class="page-hero">
    <h1>Get In Touch</h1>
    <p>We'd love to hear from you — commissions, inquiries, or just say hello</p>
</section>

<div class="container contact-page">

    <?php if ($success): ?>
        <div class="flash success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="flash error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="contact-grid">

        <!-- Left: Info -->
        <div class="contact-info">
            <h3>Let's Connect</h3>
            <p>
                Whether you're looking for a custom commission, want to learn more about a piece, 
                or simply want to chat about art — we're here for every conversation.
            </p>
            <p>
                Our gallery is available for private viewings by appointment. We ship worldwide 
                with careful packaging to ensure your artwork arrives safely.
            </p>
            <div class="contact-detail">
                <i class="fas fa-envelope"></i>
                <span>hello@oliviawilson.art</span>
            </div>
            <div class="contact-detail">
                <i class="fas fa-phone"></i>
                <span>+1 (555) 012-3456</span>
            </div>
            <div class="contact-detail">
                <i class="fas fa-map-marker-alt"></i>
                <span>42 Gallery Row, New York, NY 10001</span>
            </div>
            <div class="contact-detail">
                <i class="fas fa-clock"></i>
                <span>Mon–Fri: 10am – 6pm EST</span>
            </div>

            <div style="margin-top:2rem;">
                <h4 style="font-family:var(--font-display); color:var(--dark-brown); margin-bottom:0.8rem; font-size:1.1rem;">Follow Us</h4>
                <div class="social-links" style="gap:1.2rem;">
                    <a href="#" style="color:var(--caramel); font-size:1.4rem;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color:var(--caramel); font-size:1.4rem;"><i class="fab fa-pinterest"></i></a>
                    <a href="#" style="color:var(--caramel); font-size:1.4rem;"><i class="fab fa-facebook"></i></a>
                </div>
            </div>
        </div>

        <!-- Right: Form -->
        <div class="contact-form-card">
            <h3 style="font-family:var(--font-display); color:var(--dark-brown); margin-bottom:1.5rem; font-size:1.4rem;">Send a Message</h3>
            <form method="POST" onsubmit="return validateContactForm()">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="contact_name" name="contact_name" placeholder="Your name"
                        value="<?= isset($_POST['contact_name']) ? htmlspecialchars($_POST['contact_name']) : '' ?>">
                    <span class="error-text" id="nameError"></span>
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" id="contact_email" name="contact_email" placeholder="your@email.com"
                        value="<?= isset($_POST['contact_email']) ? htmlspecialchars($_POST['contact_email']) : '' ?>">
                    <span class="error-text" id="emailError"></span>
                </div>
                <div class="form-group">
                    <label>Phone (optional)</label>
                    <input type="text" name="contact_phone" placeholder="+1 555 000 0000"
                        value="<?= isset($_POST['contact_phone']) ? htmlspecialchars($_POST['contact_phone']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea id="contact_message" name="contact_message" placeholder="Tell us about your inquiry, interest in a painting, or commission idea..."><?= isset($_POST['contact_message']) ? htmlspecialchars($_POST['contact_message']) : '' ?></textarea>
                    <span class="error-text" id="messageError"></span>
                </div>
                <button type="submit" class="btn-primary" style="width:100%">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
