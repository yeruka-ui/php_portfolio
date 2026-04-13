<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// === CONTROLLER ===
$page_title    = "Lauren's Portfolio";
$nav_brand_jp  = "ローレンのポートフォリオ";
$page_heading  = "Contact Records";
$eyebrow_text  = "管理パネル — Admin Panel";
$banner_sub    = "Messages received through your portfolio site.";
$col_name      = "Name";
$col_email     = "Email";
$col_message   = "Message";
$col_date      = "Date";
$col_actions   = "Actions";
$btn_reply     = "Reply";
$btn_view      = "View";
$btn_delete    = "Delete";
$no_records    = "No contact messages yet.";
$back_link          = "Back to Site";
$btn_logout         = "Logout";
$btn_back_records   = "Back to Records";
$reply_subject      = "Re: Your message";
$confirm_del        = "Are you sure you want to delete this record?";
$footer_jp          = "全著作権所有 — All Rights Reserved";

require_once 'db.php';

// Handle delete
if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: records.php");
    exit;
}

// Handle reply (open email client)
if (isset($_GET["reply"])) {
    $id   = (int) $_GET["reply"];
    $stmt = $pdo->prepare("SELECT name, email FROM contacts WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row  = $stmt->fetch();
    if ($row) {
        $reply_subject = urlencode("Re: Your message from " . $row["name"]);
        header("Location: mailto:" . $row["email"] . "?subject=" . $reply_subject);
        exit;
    }
}

// Handle view
$view_record = null;
if (isset($_GET["view"])) {
    $id   = (int) $_GET["view"];
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $view_record = $stmt->fetch() ?: null;
}

// Fetch all contacts (newest first)
$contacts = $pdo->query("SELECT * FROM contacts ORDER BY date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_heading . " - " . $page_title; ?></title>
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
            <li><a href="index.php"><?php echo $back_link; ?></a></li>
            <li><a href="logout.php" class="nav-admin-link"><?php echo $btn_logout; ?></a></li>
        </ul>
    </nav>

    <main class="records-page">

        <!-- ===== BANNER ===== -->
        <div class="records-banner">
            <div class="records-banner-text">
                <p class="eyebrow"><?php echo $eyebrow_text; ?></p>
                <h1><?php echo $page_heading; ?></h1>
                <p class="banner-sub"><?php echo $banner_sub; ?></p>
            </div>
            <div class="records-banner-deco" aria-hidden="true">
                <div class="sakura-petal sp1"></div>
                <div class="sakura-petal sp2"></div>
                <div class="sakura-petal sp3"></div>
            </div>
        </div>

        <!-- ===== CONTENT ===== -->
        <div class="records-content">

            <?php if ($view_record): ?>

                <section class="view-record">
                    <h2><?php echo htmlspecialchars($view_record["name"]); ?></h2>
                    <p><strong><?php echo $col_email; ?>:</strong> <?php echo htmlspecialchars($view_record["email"]); ?></p>
                    <p><strong><?php echo $col_date; ?>:</strong> <?php echo htmlspecialchars($view_record["date"]); ?></p>
                    <p><strong><?php echo $col_message; ?>:</strong></p>
                    <blockquote><?php echo nl2br(htmlspecialchars($view_record["message"])); ?></blockquote>
                    <div class="actions">
                        <a href="records.php" class="btn"><?php echo $btn_back_records; ?></a>
                        <a href="mailto:<?php echo htmlspecialchars($view_record['email']); ?>?subject=<?php echo urlencode($reply_subject); ?>"
                           class="btn btn-reply"><?php echo $btn_reply; ?></a>
                    </div>
                </section>

            <?php elseif (empty($contacts)): ?>

                <p class="no-records"><?php echo $no_records; ?></p>

            <?php else: ?>

                <table class="records-table">
                    <thead>
                        <tr>
                            <th><?php echo $col_name; ?></th>
                            <th><?php echo $col_email; ?></th>
                            <th><?php echo $col_message; ?></th>
                            <th><?php echo $col_date; ?></th>
                            <th><?php echo $col_actions; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $contact): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($contact["name"]); ?></td>
                                <td><?php echo htmlspecialchars($contact["email"]); ?></td>
                                <td><?php echo htmlspecialchars(substr($contact["message"], 0, 60)) . (strlen($contact["message"]) > 60 ? "..." : ""); ?></td>
                                <td><?php echo htmlspecialchars($contact["date"]); ?></td>
                                <td class="actions">
                                    <a href="records.php?view=<?php echo urlencode($contact['id']); ?>"
                                       class="btn btn-sm"><?php echo $btn_view; ?></a>
                                    <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>?subject=<?php echo urlencode($reply_subject); ?>"
                                       class="btn btn-sm btn-reply"><?php echo $btn_reply; ?></a>
                                    <a href="records.php?delete=<?php echo urlencode($contact['id']); ?>"
                                       class="btn btn-sm btn-delete"
                                       onclick="return confirm('<?php echo $confirm_del; ?>')"><?php echo $btn_delete; ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

        </div>

    </main>

    <footer>
        <p><?php echo "&copy; " . date("Y") . " " . $page_title; ?></p>
        <span class="footer-jp"><?php echo $footer_jp; ?></span>
    </footer>
<script src="includes/animations.js"></script>
</body>
</html>
