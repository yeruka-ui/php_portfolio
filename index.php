<?php
// === CONTROLLER ===
$page_title      = "Lauren's Portfolio";
$nav_brand_jp    = "ローレンのポートフォリオ";
$headline_pre    = "Hi,";
$headline_name   = "I'm Lauren.";
$hero_jp         = "ローレンです。";
$eyebrow_text    = "ポートフォリオ — Portfolio";
$sub_headline    = "Developer in training. Curious by nature. Building one project at a time.";
$cta_text        = "Learn More About Me";
$cta_link        = "about.php";
$hero_photo      = "images/myself_image.png";
$hero_name       = "Lauren Kailey Francisco";
$nav_home        = "Home";
$nav_about       = "About";
$nav_contact     = "Contact";
$nav_admin       = "Admin";
$footer_jp       = "全著作権所有 — All Rights Reserved";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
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

    <main class="hero">

        <!-- ── Background layer: torii + sakura petals ── -->
        <div class="hero-bg" aria-hidden="true">
            <div class="hero-torii">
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
            <div class="sakura-petal sp5"></div>
            <div class="sakura-petal sp6"></div>
            <div class="sakura-petal sp7"></div>
            <div class="sakura-petal sp8"></div>
        </div>

        <!-- ── Decorative corner ornament (top right) ── -->
        <div class="hero-corner-ornament" aria-hidden="true">
            <span>✦</span><span>✦</span><span>✦</span><span>✦</span>
        </div>

        <!-- ── Foreground: 2-column layout ── -->
        <div class="hero-content">

            <!-- Left: text -->
            <div class="hero-text">

                <p class="eyebrow"><?php echo $eyebrow_text; ?></p>

                <h1>
                    <span class="hero-hi"><?php echo $headline_pre; ?></span>
                    <?php echo $headline_name; ?>
                    <span class="hero-jp-text"><?php echo $hero_jp; ?></span>
                </h1>

                <div class="hero-divider" aria-hidden="true">
                    <div class="hero-divider-dot"></div>
                </div>

                <p class="sub"><?php echo $sub_headline; ?></p>

                <div class="hero-dots" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>

                <a href="<?php echo $cta_link; ?>" class="btn btn-ghost"><?php echo $cta_text; ?></a>
            </div>

            <!-- Right: visual cluster (sun + seigaiha circles + photo) -->
            <div class="hero-visual">

                <!-- Rising sun solid circle -->
                <div class="hero-sun"></div>

                <!-- Seigaiha circle 1 — large, lower-right -->
                <svg class="seigaiha-ball sb1" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <pattern id="sg-a" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 0 20 A 20 20 0 0 0 40 20"   fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.2"/>
                            <path d="M -20 40 A 20 20 0 0 0 20 40" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.2"/>
                            <path d="M 20 40 A 20 20 0 0 0 60 40"  fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.2"/>
                        </pattern>
                        <clipPath id="sc-a"><circle cx="150" cy="150" r="148"/></clipPath>
                    </defs>
                    <circle cx="150" cy="150" r="148" fill="#1e3a3a"/>
                    <rect x="0" y="0" width="300" height="300" fill="url(#sg-a)" clip-path="url(#sc-a)"/>
                </svg>

                <!-- Seigaiha circle 2 — small, upper-right -->
                <svg class="seigaiha-ball sb2" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <pattern id="sg-b" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 0 20 A 20 20 0 0 0 40 20"   fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.2"/>
                            <path d="M -20 40 A 20 20 0 0 0 20 40" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.2"/>
                            <path d="M 20 40 A 20 20 0 0 0 60 40"  fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.2"/>
                        </pattern>
                        <clipPath id="sc-b"><circle cx="150" cy="150" r="148"/></clipPath>
                    </defs>
                    <circle cx="150" cy="150" r="148" fill="#1e3a3a"/>
                    <rect x="0" y="0" width="300" height="300" fill="url(#sg-b)" clip-path="url(#sc-b)"/>
                </svg>

                <!-- Lauren's portrait -->
                <img class="hero-photo-img"
                     src="<?php echo $hero_photo; ?>"
                     alt="<?php echo $hero_name; ?>">

            </div><!-- /.hero-visual -->

        </div><!-- /.hero-content -->

    </main>

    <footer>
        <p><?php echo "&copy; " . date("Y") . " " . $page_title; ?></p>
        <span class="footer-jp"><?php echo $footer_jp; ?></span>
    </footer>
<script src="includes/animations.js"></script>
</body>
</html>
