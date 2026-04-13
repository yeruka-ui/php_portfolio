<?php
// === CONTROLLER ===
$page_title          = "Lauren's Portfolio";
$nav_brand_jp        = "ローレンのポートフォリオ";
$nav_home            = "Home";
$nav_about           = "About";
$nav_contact         = "Contact";
$login_eyebrow       = "管理パネル — Admin Panel";
$login_heading       = "Admin Login";
$login_sub           = "Sign in to manage contact records.";
$label_username      = "Username";
$label_password      = "Password";
$placeholder_user    = "Enter username";
$placeholder_pass    = "Enter password";
$btn_signin          = "Sign In";
$error_invalid       = "Invalid username or password.";
$footer_jp           = "全著作権所有 — All Rights Reserved";

// Admin credentials
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');

session_start();

// Already logged in → go straight to records
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: records.php');
    exit;
}

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === ADMIN_USER && $password === ADMIN_PASS) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: records.php');
        exit;
    } else {
        $error_msg = $error_invalid;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo $page_title; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=15">
</head>
<body>
<?php include 'includes/scroll.php'; ?>
    <nav>
        <div class="nav-brand">
            <?php echo $page_title; ?>
            <span class="nav-brand-jp"><?php echo $nav_brand_jp; ?></span>
        </div>
        <ul>
            <li><a href="index.php"><?php echo $nav_home; ?></a></li>
            <li><a href="about.php"><?php echo $nav_about; ?></a></li>
            <li><a href="contact.php"><?php echo $nav_contact; ?></a></li>
        </ul>
    </nav>

    <main class="login-page">

        <div class="login-card">

            <!-- Decorative top bar -->
            <div class="login-card-bar" aria-hidden="true"></div>

            <div class="login-card-inner">

                <p class="eyebrow login-eyebrow"><?php echo $login_eyebrow; ?></p>
                <h1 class="login-heading"><?php echo $login_heading; ?></h1>
                <p class="login-sub"><?php echo $login_sub; ?></p>

                <?php if ($error_msg !== ''): ?>
                    <p class="login-error"><?php echo htmlspecialchars($error_msg); ?></p>
                <?php endif; ?>

                <form method="POST" action="login.php" class="login-form">
                    <div class="form-group">
                        <label for="username"><?php echo $label_username; ?></label>
                        <input type="text" id="username" name="username"
                               placeholder="<?php echo $placeholder_user; ?>"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               autocomplete="username">
                    </div>
                    <div class="form-group">
                        <label for="password"><?php echo $label_password; ?></label>
                        <input type="password" id="password" name="password"
                               placeholder="<?php echo $placeholder_pass; ?>"
                               autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn login-btn"><?php echo $btn_signin; ?></button>
                </form>

            </div>
        </div>

    </main>

    <footer>
        <p><?php echo "&copy; " . date("Y") . " " . $page_title; ?></p>
        <span class="footer-jp"><?php echo $footer_jp; ?></span>
    </footer>
<script src="includes/animations.js"></script>
</body>
</html>
