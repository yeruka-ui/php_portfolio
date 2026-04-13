<?php
// === CONTROLLER ===
$page_title   = "Lauren's Portfolio";
$nav_brand_jp = "ローレンのポートフォリオ";
$nav_home     = "Home";
$nav_about    = "About";
$nav_contact  = "Contact";
$nav_admin    = "Admin";

// Left panel
$left_heading    = "Say Hello";
$left_heading_jp = "こんにちは";
$left_desc       = "Whether you have a project in mind, a question, or just want to connect — I'd love to hear from you.";
$left_location   = "Angeles City, Philippines";
$left_avail      = "Open to opportunities";
$email           = "laurcodes19@gmail.com";
$facebook_url    = "https://web.facebook.com/laurenkailey.francisco/";
$instagram_url   = "https://www.instagram.com/laurkai_/";
$linkedin_url    = "https://www.linkedin.com/in/lauren-kailey-francisco-692574324/";

// Right panel / form
$form_heading      = "Get In Touch";
$form_heading_jp   = "お問い合わせ";
$label_name        = "Your Name";
$label_email       = "Your Email";
$label_message     = "Your Message";
$btn_submit        = "Send Message";
$placeholder_name  = "e.g. Juan dela Cruz";
$placeholder_email = "e.g. juan@email.com";
$placeholder_msg   = "Write your message here...";

$thankyou_heading  = "Message Sent!";
$thankyou_message  = "Thank you for reaching out. I will get back to you as soon as possible.";
$thankyou_back     = "Send Another Message";
$label_based_in    = "Based in &middot; 所在地";
$label_avail_title = "Availability &middot; 状況";
$label_captcha     = "Security Check";
$captcha_prompt    = "Click the";
$error_captcha     = "Wrong symbol selected. Please try again.";
$footer_jp         = "全著作権所有 — All Rights Reserved";

session_start();

// Symbol CAPTCHA pool
$captcha_symbols = [
    'star'     => '★',
    'heart'    => '♥',
    'diamond'  => '◆',
    'moon'     => '☽',
    'sun'      => '☀',
    'flower'   => '✿',
    'bolt'     => '⚡',
    'cloud'    => '☁',
    'music'    => '♪',
    'crown'    => '♛',
];

// Generate a new CAPTCHA if none exists
if (empty($_SESSION['captcha_target'])) {
    $keys = array_keys($captcha_symbols);
    shuffle($keys);
    $_SESSION['captcha_target']  = $keys[0];
    $_SESSION['captcha_display'] = array_slice($keys, 0, 6);
    shuffle($_SESSION['captcha_display']);
}

$error_msg = "";
$submitted = false;

require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name           = trim($_POST["name"] ?? "");
    $email          = trim($_POST["email"] ?? "");
    $message        = trim($_POST["message"] ?? "");
    $captcha_input  = trim($_POST["captcha"] ?? "");

    if ($name === "" || $email === "" || $message === "") {
        $error_msg = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } elseif ($captcha_input !== ($_SESSION['captcha_target'] ?? '')) {
        $error_msg = $error_captcha;
        // Regenerate on wrong answer
        $keys = array_keys($captcha_symbols);
        shuffle($keys);
        $_SESSION['captcha_target']  = $keys[0];
        $_SESSION['captcha_display'] = array_slice($keys, 0, 6);
        shuffle($_SESSION['captcha_display']);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)"
        );
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':message' => $message,
        ]);
        unset($_SESSION['captcha_target'], $_SESSION['captcha_display']);
        $submitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo "Contact - " . $page_title; ?></title>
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
            <li><a href="login.php" class="nav-admin-link"><?php echo $nav_admin; ?></a></li>
        </ul>
    </nav>

    <main class="contact-page">

        <!-- ===== LEFT PANEL ===== -->
        <div class="contact-left">

            <!-- Decorative layer -->
            <div class="contact-left-deco" aria-hidden="true">
                <div class="contact-left-torii">
                    <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M 2 74 Q 100 40 198 74 L 195 85 Q 100 52 5 85 Z" fill="currentColor"/>
                        <path d="M 18 70 Q 100 48 182 70 L 180 75 Q 100 54 20 75 Z" fill="currentColor" opacity="0.5"/>
                        <rect x="34" y="106" width="132" height="13" rx="3" fill="currentColor"/>
                        <rect x="42"  y="79" width="17" height="121" rx="4" fill="currentColor"/>
                        <rect x="141" y="79" width="17" height="121" rx="4" fill="currentColor"/>
                    </svg>
                </div>
                <div class="sakura-petal sp1"></div>
                <div class="sakura-petal sp2"></div>
                <div class="sakura-petal sp3"></div>
                <div class="sakura-petal sp4"></div>
            </div>

            <!-- Content -->
            <div class="contact-left-content">
                <h2>
                    <?php echo $left_heading; ?>
                    <span class="jp-sub"><?php echo $left_heading_jp; ?></span>
                </h2>

                <p class="contact-desc"><?php echo $left_desc; ?></p>

                <!-- Email -->
                <a href="mailto:<?php echo $email; ?>" class="contact-email-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                    <?php echo $email; ?>
                </a>

                <!-- Social icons -->
                <div class="social-links">
                    <a href="<?php echo $linkedin_url; ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                            <rect x="2" y="9" width="4" height="12"/>
                            <circle cx="4" cy="4" r="2"/>
                        </svg>
                        LinkedIn
                    </a>
                    <a href="<?php echo $instagram_url; ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                        Instagram
                    </a>
                    <a href="<?php echo $facebook_url; ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                        </svg>
                        Facebook
                    </a>
                </div>

                <!-- Location & availability -->
                <div class="contact-details contact-details-mt">
                    <div class="contact-detail">
                        <span class="detail-label"><?php echo $label_based_in; ?></span>
                        <span><?php echo $left_location; ?></span>
                    </div>
                    <div class="contact-detail">
                        <span class="detail-label"><?php echo $label_avail_title; ?></span>
                        <span><?php echo $left_avail; ?></span>
                    </div>
                </div>
            </div>

        </div>

        <!-- ===== RIGHT PANEL ===== -->
        <div class="contact-right">

            <?php if ($submitted): ?>

                <section class="thankyou">
                    <h1><?php echo $thankyou_heading; ?></h1>
                    <p><?php echo $thankyou_message; ?></p>
                    <a href="contact.php" class="btn"><?php echo $thankyou_back; ?></a>
                </section>

            <?php else: ?>

                <h1><?php echo $form_heading; ?></h1>
                <span class="jp-sub"><?php echo $form_heading_jp; ?></span>

                <?php if ($error_msg !== ""): ?>
                    <p class="error error-mt"><?php echo htmlspecialchars($error_msg); ?></p>
                <?php endif; ?>

                <form method="POST" action="contact.php" class="contact-form">
                    <div class="form-group">
                        <label for="name"><?php echo $label_name; ?></label>
                        <input type="text" id="name" name="name"
                               placeholder="<?php echo $placeholder_name; ?>"
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="email"><?php echo $label_email; ?></label>
                        <input type="email" id="email" name="email"
                               placeholder="<?php echo $placeholder_email; ?>"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="message"><?php echo $label_message; ?></label>
                        <textarea id="message" name="message"
                                  placeholder="<?php echo $placeholder_msg; ?>"
                                  rows="6"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>

                    <!-- Step 1: Send Message triggers captcha -->
                    <button type="button" class="btn" id="btn-show-captcha"
                            onclick="showCaptcha()"><?php echo $btn_submit; ?></button>

                    <!-- Step 2: CAPTCHA (hidden until Send is clicked) -->
                    <div class="captcha-step" id="captcha-step"
                         <?php if ($error_msg === '' || strpos($error_msg, 'symbol') === false): ?>style="display:none"<?php endif; ?>>
                        <div class="form-group captcha-group">
                            <label><?php echo $label_captcha; ?></label>
                            <p class="captcha-instruction">
                                <?php echo $captcha_prompt; ?>
                                <strong class="captcha-target-name"><?php echo $_SESSION['captcha_target']; ?></strong>
                            </p>
                            <div class="captcha-symbols">
                                <?php foreach ($_SESSION['captcha_display'] as $key): ?>
                                    <button type="button"
                                            class="captcha-symbol-btn"
                                            data-key="<?php echo $key; ?>"
                                            title="<?php echo ucfirst($key); ?>"
                                            onclick="selectCaptcha(this)">
                                        <?php echo $captcha_symbols[$key]; ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="captcha" name="captcha" value="">
                        </div>
                        <button type="submit" class="btn btn-confirm"><?php echo $btn_submit; ?></button>
                    </div>
                </form>

            <?php endif; ?>

        </div>

    </main>

    <footer>
        <p><?php echo "&copy; " . date("Y") . " " . $page_title; ?></p>
        <span class="footer-jp"><?php echo $footer_jp; ?></span>
    </footer>
    <script>
        function showCaptcha() {
            const name    = document.getElementById('name').value.trim();
            const email   = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!name || !email || !message) {
                alert('Please fill in all fields before proceeding.');
                return;
            }
            if (!emailRe.test(email)) {
                alert('Please enter a valid email address.');
                return;
            }

            document.getElementById('btn-show-captcha').style.display = 'none';
            const step = document.getElementById('captcha-step');
            step.style.display = 'block';
            step.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function selectCaptcha(btn) {
            document.querySelectorAll('.captcha-symbol-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            document.getElementById('captcha').value = btn.dataset.key;
        }
    </script>
<script src="includes/animations.js"></script>
</body>
</html>
