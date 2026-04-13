<?php
// === CONTROLLER ===
$page_title   = "Lauren's Portfolio";
$nav_brand_jp = "ローレンのポートフォリオ";
$nav_home     = "Home";
$nav_about    = "About";
$nav_contact  = "Contact";
$nav_admin    = "Admin";

// Identity
$full_name    = "Lauren Kailey A. Francisco";
$full_name_jp = "フランシスコ ローレン・ケイリー";
$tagline      = "Computer Science Student &middot; ACM Chapter Chair &middot; Scholar";
$eyebrow_text = "ポートフォリオ — About Me";

$biography = "I am a passionate and curious student pursuing a Bachelor of Science in Computer Science "
           . "at Angeles University Foundation. I enjoy turning ideas into working software and love the "
           . "satisfaction of solving a tricky bug. My focus is on mobile development — particularly Flutter "
           . "and React Native — and I love how they let me build beautiful, cross-platform apps from a single "
           . "codebase. Outside of coding, I spend time exploring new technologies, gaming, and learning how "
           . "things work under the hood. My goal is to become a skilled mobile developer who can build "
           . "meaningful, user-friendly applications that make everyday life easier.";

// Socials
$email         = "laurcodes19@gmail.com";
$github_url    = "https://github.com/yeruka-ui";
$linkedin_url  = "https://www.linkedin.com/in/lauren-kailey-francisco-692574324/";
$instagram_url = "https://www.instagram.com/laurkai_/";
$facebook_url  = "https://web.facebook.com/laurenkailey.francisco/";

// Skills
$skills = ["PHP", "HTML & CSS", "JavaScript", "MySQL", "Flutter", "React Native", "Git & GitHub", "Problem Solving"];
$section_skills    = "My Skills";
$section_skills_jp = "スキル";

// Education
$education = [
    [
        "school"  => "Angeles University Foundation",
        "degree"  => "Bachelor of Science in Computer Science",
        "year"    => "2nd Year · In Progress · Expected Graduation: 2028",
        "badge"   => "Currently Enrolled",
        "level"   => "College",
    ],
    [
        "school"  => "TESOL International Association",
        "degree"  => "Teaching English to Speakers of Other Languages (TESOL) Certificate",
        "year"    => "In Progress",
        "badge"   => "Attending",
        "level"   => "Certificate",
    ],
    [
        "school"  => "Angeles University Foundation Integrated School",
        "degree"  => "Senior High School",
        "year"    => "Graduated",
        "badge"   => "High School",
        "level"   => "High School",
    ],
    [
        "school"  => "Springhill Montessori School",
        "degree"  => "Elementary Education",
        "year"    => "Graduated",
        "badge"   => "Elementary",
        "level"   => "Elementary",
    ],
];
$section_edu    = "Education";
$section_edu_jp = "学歴";

// Academic honors
$honors = [
    "Highest Honors",
    "Consistent Academic Achiever",
    "University Scholar",
    "Barbara Yap Angeles Scholar",
];
$section_honors    = "Academic Honors";
$section_honors_jp = "学業優秀";

// Leadership
$leadership = [
    [
        "role" => "Main Chair",
        "org"  => "Association for Computing Machinery (ACM) – AUF Chapter · 2025",
        "desc" => "Lead the AUF ACM student chapter, organizing tech events, workshops, and competitions to foster a computing community on campus.",
    ],
    [
        "role" => "Treasurer",
        "org"  => "Student Council · 2025–2026",
        "desc" => "Manage the council's budget, track expenditures, and ensure transparent financial reporting for all student-led initiatives.",
    ],
    [
        "role" => "Events Head",
        "org"  => "Student Council · 2024–2025",
        "desc" => "Planned and executed school-wide events, coordinating logistics, volunteers, and schedules to deliver memorable student experiences.",
    ],
    [
        "role" => "Class President",
        "org"  => "2024–2025",
        "desc" => "Represented classmates' interests, facilitated communication between students and faculty, and promoted a positive class culture.",
    ],
    [
        "role" => "Volunteer",
        "org"  => "DEVCON · Since 2024",
        "desc" => "Active volunteer at DEVCON, helping lead DEVCON Kids — an initiative that introduces programming and technology concepts to young learners.",
    ],
];
$section_leadership    = "Leadership &amp; Involvement";
$section_leadership_jp = "リーダーシップ";

// Projects
$projects = [
    [
        "title" => "Alalay.ph",
        "desc"  => "A mobile application designed for senior citizens to manage medical appointments and medication schedules, improving healthcare accessibility and medication adherence.",
    ],
    [
        "title" => "BantayBayan",
        "desc"  => "A flood detection and monitoring application providing real-time early warnings to enhance disaster preparedness and community safety.",
    ],
    [
        "title" => "Agri.fy",
        "desc"  => "A farm management system deployed in Pakistan, helping farmers track resources, manage daily operations, and improve overall agricultural productivity.",
    ],
];
$section_projects    = "Projects";
$section_projects_jp = "プロジェクト";

// Achievements (text callouts)
$achievements = [
    ["title" => "Hackathon Winner", "org" => "Alibaba Group &amp; Google Developer Groups"],
    ["title" => "Research Paper Competition Winner", "org" => "Magnus RDLead"],
];
$section_achievements    = "Achievements &amp; Certificates";
$section_achievements_jp = "実績";
$section_certs           = "Certificates";
$section_certs_jp        = "証明書";
$cert_zoom_hint          = "Click to enlarge";
$about_photo             = "images/myself_image.png";
$footer_jp               = "全著作権所有 — All Rights Reserved";

// Certificate images
$certificates = [
    [
        "file"  => "images/2026_GDG-Loyola_Best Architecture Certificate.png",
        "title" => "Best Architecture Award",
        "sub"   => "GDG Loyola · Cache Me If You Can! · 2026",
    ],
    [
        "file"  => "images/2026_GDG-Loyola_Cache Me If You Can!.png",
        "title" => "Certificate of Participation",
        "sub"   => "GDG Loyola · Cache Me If You Can! · 2026",
    ],
    [
        "file"  => "images/2025_Straits Interactive_Certificate.png",
        "title" => "National AI Prompt Design Challenge",
        "sub"   => "Straits Interactive · NAIPDC · 2025",
    ],
    [
        "file"  => "images/2025_HONSOC QuizBee_2nd Place.png",
        "title" => "2nd Place – Into the Quizverse",
        "sub"   => "HonSoc × JPCS Quiz Bee · AUF · 2025",
    ],
    [
        "file"  => "images/2025_HONSOC QuizBee_Certificate.png",
        "title" => "Certificate of Appreciation",
        "sub"   => "HonSoc × JPCS Quiz Bee · AUF · 2025",
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo "About - " . $page_title; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=15">
</head>
<body>
<?php include 'includes/scroll.php'; ?>
<?php include 'includes/loader.php'; ?>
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

    <main class="about-page">

        <!-- ══════════════════════════════════════
             INTRO
        ══════════════════════════════════════ -->
        <section class="about-intro reveal-left">
            <div class="about-intro-text">
                <p class="eyebrow"><?php echo $eyebrow_text; ?></p>
                <h1><?php echo $full_name; ?></h1>
                <p class="about-tagline"><?php echo $tagline; ?></p>
                <p class="jp-reading"><?php echo $full_name_jp; ?></p>
                <p class="bio"><?php echo $biography; ?></p>

                <div class="social-links">
                    <a href="mailto:<?php echo $email; ?>" class="social-link" aria-label="Email">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        Email
                    </a>
                    <a href="<?php echo $github_url; ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="GitHub">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844a9.59 9.59 0 0 1 2.504.337c1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0 0 22 12.017C22 6.484 17.522 2 12 2z"/></svg>
                        GitHub
                    </a>
                    <a href="<?php echo $linkedin_url; ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                        LinkedIn
                    </a>
                    <a href="<?php echo $instagram_url; ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        Instagram
                    </a>
                    <a href="<?php echo $facebook_url; ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        Facebook
                    </a>
                </div>
            </div>

            <!-- Portrait photo -->
            <div class="about-intro-photo">
                <img class="about-photo"
                     src="<?php echo $about_photo; ?>"
                     alt="<?php echo $full_name; ?>">
            </div>
        </section>

        <!-- ══════════════════════════════════════
             SKILLS
        ══════════════════════════════════════ -->
        <section class="about-skills reveal">
            <h2>
                <?php echo $section_skills; ?>
                <span class="jp-label"><?php echo $section_skills_jp; ?></span>
            </h2>
            <ul class="skills-grid">
                <?php foreach ($skills as $skill): ?>
                    <li class="skill-card"><?php echo $skill; ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <div class="diamond-divider" aria-hidden="true"><div class="diamond-divider-gem"></div></div>

        <!-- ══════════════════════════════════════
             EDUCATION + ACADEMIC HONORS
        ══════════════════════════════════════ -->
        <section class="about-edu reveal">
            <h2>
                <?php echo $section_edu; ?>
                <span class="jp-label"><?php echo $section_edu_jp; ?></span>
            </h2>
            <div class="edu-grid">
                <?php foreach ($education as $edu): ?>
                <div class="edu-card">
                    <div class="edu-card-level"><?php echo $edu['level']; ?></div>
                    <h3><?php echo $edu['school']; ?></h3>
                    <p><?php echo $edu['degree']; ?></p>
                    <p><?php echo $edu['year']; ?></p>
                    <span class="edu-badge"><?php echo $edu['badge']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <h3 class="section-sub-heading">
                <?php echo $section_honors; ?>
                <span class="jp-label"><?php echo $section_honors_jp; ?></span>
            </h3>
            <div class="honor-badges">
                <?php foreach ($honors as $honor): ?>
                    <span class="honor-badge"><?php echo $honor; ?></span>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="diamond-divider" aria-hidden="true"><div class="diamond-divider-gem"></div></div>

        <!-- ══════════════════════════════════════
             LEADERSHIP
        ══════════════════════════════════════ -->
        <section class="about-leadership reveal">
            <h2>
                <?php echo $section_leadership; ?>
                <span class="jp-label"><?php echo $section_leadership_jp; ?></span>
            </h2>
            <ul class="leadership-list">
                <?php foreach ($leadership as $item): ?>
                    <li class="leadership-item">
                        <span class="leadership-role"><?php echo $item['role']; ?></span>
                        <span class="leadership-org"><?php echo $item['org']; ?></span>
                        <span class="leadership-desc"><?php echo $item['desc']; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <div class="diamond-divider" aria-hidden="true"><div class="diamond-divider-gem"></div></div>

        <!-- ══════════════════════════════════════
             PROJECTS
        ══════════════════════════════════════ -->
        <section class="about-projects reveal">
            <h2>
                <?php echo $section_projects; ?>
                <span class="jp-label"><?php echo $section_projects_jp; ?></span>
            </h2>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <h3><?php echo $project['title']; ?></h3>
                        <p><?php echo $project['desc']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="diamond-divider" aria-hidden="true"><div class="diamond-divider-gem"></div></div>

        <!-- ══════════════════════════════════════
             ACHIEVEMENTS & CERTIFICATES
        ══════════════════════════════════════ -->
        <section class="about-achievements reveal">
            <h2>
                <?php echo $section_achievements; ?>
                <span class="jp-label"><?php echo $section_achievements_jp; ?></span>
            </h2>

            <!-- Highlighted achievement callouts -->
            <div class="achievement-callouts">
                <?php foreach ($achievements as $ach): ?>
                    <div class="achievement-callout">
                        <strong><?php echo $ach['title']; ?></strong>
                        <span><?php echo $ach['org']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Certificate image gallery -->
            <h3 class="cert-gallery-heading">
                <?php echo $section_certs; ?>
                <span class="jp-label"><?php echo $section_certs_jp; ?></span>
            </h3>
            <div class="cert-gallery">
                <?php foreach ($certificates as $cert): ?>
                    <div class="cert-item" onclick="openLightbox('<?php echo htmlspecialchars($cert['file']); ?>','<?php echo htmlspecialchars($cert['title']); ?>')">
                        <img src="<?php echo htmlspecialchars($cert['file']); ?>"
                             alt="<?php echo htmlspecialchars($cert['title']); ?>"
                             loading="lazy">
                        <div class="cert-label">
                            <strong><?php echo $cert['title']; ?></strong>
                            <span><?php echo $cert['sub']; ?></span>
                        </div>
                        <div class="cert-zoom-hint"><?php echo $cert_zoom_hint; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </main>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <img class="lightbox-img" id="lightbox-img" src="" alt="">
        <p class="lightbox-caption" id="lightbox-caption"></p>
    </div>

    <script>
        function openLightbox(src, caption) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox-caption').textContent = caption;
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>

    <script>
        const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(el => observer.observe(el));
    </script>

    <footer>
        <p><?php echo "&copy; " . date("Y") . " " . $page_title; ?></p>
        <span class="footer-jp"><?php echo $footer_jp; ?></span>
    </footer>
<script src="includes/animations.js"></script>
</body>
</html>
