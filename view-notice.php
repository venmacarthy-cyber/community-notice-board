
<?php
session_start();

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get notice ID
$noticeId = (int) ($_GET['id'] ?? 0);

// Connect to database
require_once __DIR__ . '/includes/database.php';

// Retrieve notice and category
$stmt = $pdo->prepare("
    SELECT n.*, c.name AS category_name
    FROM notices n
    LEFT JOIN categories c ON n.category_id = c.category_id
    WHERE n.notice_id = ?
");

$stmt->execute([$noticeId]);
$notice = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether notice exists
if (!$notice) {
    die("Notice not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <title>CNBS - Notice Details</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
<img src="/community-notice-board/assets/images/cnbs-logo.jpeg"
     alt="CNBS Logo"
     class="sidebar-logo">

<div class="user-info">
    <a href="user/profile.php" class="user-profile-link">
        <i class="fa-regular fa-user"></i>
        <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
    </a>
</div>

<nav>
<a href="index.php">Home</a>
<a href="/community-notice-board/user/my-notices.php">My Notices</a>
<a href="/community-notice-board/user/bookmarks.php">Bookmarks</a>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="/community-notice-board/admin/dashboard.php">Admin Portal</a>
<?php endif; ?>
</nav>
</aside>

    
<main class="main-content">

    <!-- Top Navigation -->
   <header class="topbar">

    <button class="menu-btn" type="button" aria-label="Toggle navigation">
        ☰
    </button>

    <form class="topbar-search" method="GET" action="index.php">

        <input
            type="search"
            name="search"
            placeholder="Search notices..."
        >

        <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
        </button>

    </form>

</header>

    <!-- Back Link -->
    <a href="index.php" class="back-link">
        ← Back to Notices
    </a>

    <!-- Notice Details -->
    <section class="notice-detail">

        <div class="notice-heading">
            <div>
                <h1>
                    <?= htmlspecialchars($notice['title']); ?>
                </h1>

                <small>
                    Posted: <?= htmlspecialchars($notice['created_at']); ?>
                </small>
            </div>

            <button type="button" class="bookmark-btn">
                <i class="fa-regular fa-bookmark"></i>
                Bookmark
            </button>
        </div>

        <!-- Notice Information -->
        <div class="notice-info">

    <div class="notice-meta">
        <p>
            <strong>Priority:</strong>
            <?php echo htmlspecialchars($notice['priority']); ?>
        </p>

        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($notice['category_name'] ?? 'Uncategorized'); ?>
        </p>
    </div>

    <div class="notice-body">

        <!-- Notice Image -->
        <div class="notice-photo">
            <i class="fa-regular fa-image"></i>
        </div>

        <!-- Notice Description -->
        <div class="notice-description">
            <?php echo nl2br(htmlspecialchars($notice['content'])); ?>
        </div>

    </div>

</div>

    </section>

    <!-- Comments -->
    <section class="comments">

        <h2>Comments</h2>

        <p id="commentMessage" class="comment-message" role="status"></p>

        <div id="commentsList"></div>

        <?php if (isset($_SESSION['user_id'])): ?>

            <form id="commentForm"
                  data-endpoint="includes/comments.php?notice_id=<?= $noticeId ?>">

                <input type="text"
                       id="commentInput"
                       maxlength="1000"
                       placeholder="Add a comment..."
                       aria-label="Add a comment">

                <button type="submit">Post</button>
            </form>

        <?php else: ?>

            <p>
                <a href="login.php">Log in</a> to post a comment.
            </p>

            <form id="commentForm" hidden
                  data-endpoint="includes/comments.php?notice_id=<?= $noticeId ?>">
                <input type="text" id="commentInput">
            </form>

        <?php endif; ?>

    </section>

</main>

</div>

<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
