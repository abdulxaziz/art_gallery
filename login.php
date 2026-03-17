<?php
/**
 * login.php — Login & Register Page
 * Handles both login and registration via tabs.
 */
$pageTitle = 'Login — Olivia Wilson';
require_once 'includes/auth.php';
require_once 'includes/db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$loginError = '';
$registerSuccess = '';
$registerError   = '';

/* ── Handle LOGIN ── */
if (isset($_POST['login'])) {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = md5(trim($_POST['password'])); // Simple MD5 (ok for student projects)

    $result = $conn->query("SELECT * FROM users WHERE (username='$username' OR email='$username') AND password='$password' LIMIT 1");
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        header("Location: index.php");
        exit();
    } else {
        $loginError = 'Invalid username or password.';
    }
}

/* ── Handle REGISTER ── */
if (isset($_POST['register'])) {
    $username = $conn->real_escape_string(trim($_POST['reg_username']));
    $email    = $conn->real_escape_string(trim($_POST['reg_email']));
    $password = md5(trim($_POST['reg_password']));
    $confirm  = md5(trim($_POST['reg_confirm']));

    if ($password !== $confirm) {
        $registerError = 'Passwords do not match.';
    } elseif (strlen($username) < 3) {
        $registerError = 'Username must be at least 3 characters.';
    } else {
        $check = $conn->query("SELECT id FROM users WHERE username='$username' OR email='$email'");
        if ($check->num_rows > 0) {
            $registerError = 'Username or email already exists.';
        } else {
            $conn->query("INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'user')");
            $registerSuccess = 'Account created! Please login.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-box">
        <!-- Logo -->
        <div class="auth-logo" style="padding: 2rem 2rem 0;">Olivia Wilson</div>

        <!-- Tabs -->
        <div class="auth-tabs">
            <button class="auth-tab active" id="tab-login"    onclick="switchTab('login')">Login</button>
            <button class="auth-tab"         id="tab-register" onclick="switchTab('register')">Register</button>
        </div>

        <!-- LOGIN PANEL -->
        <div class="auth-form auth-form-panel" id="panel-login">
            <?php if ($loginError): ?>
                <div class="flash error"><?= htmlspecialchars($loginError) ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['msg'])): ?>
                <div class="flash info"><?= htmlspecialchars($_GET['msg']) ?></div>
            <?php endif; ?>

            <form method="POST" onsubmit="return validateLoginForm()">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" autocomplete="username">
                    <span class="error-text" id="usernameError"></span>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password">
                    <span class="error-text" id="passwordError"></span>
                </div>
                <button type="submit" name="login" class="btn-primary" style="width:100%">Login</button>
            </form>
            <!-- <p style="text-align:center; margin-top:1rem; font-size:0.82rem; color:var(--text-light);">
                Default admin: <strong>admin</strong> / <strong>admin123</strong>
            </p> -->
        </div>

        <!-- REGISTER PANEL -->
        <div class="auth-form auth-form-panel" id="panel-register" style="display:none;">
            <?php if ($registerError): ?>
                <div class="flash error"><?= htmlspecialchars($registerError) ?></div>
            <?php endif; ?>
            <?php if ($registerSuccess): ?>
                <div class="flash success"><?= htmlspecialchars($registerSuccess) ?></div>
            <?php endif; ?>

            <form method="POST" onsubmit="return validateRegisterForm()">
                <div class="form-group">
                    <label for="reg_username">Username</label>
                    <input type="text" id="reg_username" name="reg_username" placeholder="Choose a username">
                    <span class="error-text" id="regUsernameError"></span>
                </div>
                <div class="form-group">
                    <label for="reg_email">Email</label>
                    <input type="email" id="reg_email" name="reg_email" placeholder="your@email.com">
                    <span class="error-text" id="regEmailError"></span>
                </div>
                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <input type="password" id="reg_password" name="reg_password" placeholder="Minimum 6 characters">
                    <span class="error-text" id="regPasswordError"></span>
                </div>
                <div class="form-group">
                    <label for="reg_confirm">Confirm Password</label>
                    <input type="password" id="reg_confirm" name="reg_confirm" placeholder="Repeat password">
                    <span class="error-text" id="regConfirmError"></span>
                </div>
                <button type="submit" name="register" class="btn-primary" style="width:100%">Create Account</button>
            </form>
        </div>

        <p style="text-align:center; padding: 1rem; font-size:0.8rem; color:var(--text-light);">
            <a href="index.php" style="color:var(--caramel);">← Back to Gallery</a>
        </p>
    </div>
</div>

<script src="js/main.js"></script>
</body>
</html>
