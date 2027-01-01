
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
// Handle bookmark button
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bookmark_action'])) {

    $userId = (int) ($_SESSION['user_id'] ?? 0);

    if ($userId <= 0) {
        die("Please log in to bookmark notices.");
    }

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        die("Invalid security token. Please refresh the page.");
    }

    // Check whether this notice is already bookmarked
    $stmt = $pdo->prepare(
        "SELECT bookmark_id FROM bookmarks
         WHERE user_id = ? AND notice_id = ?"
    );

    $stmt->execute([$userId, $noticeId]);
    $existingBookmark = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingBookmark) {

        // Remove bookmark
        $stmt = $pdo->prepare(
            "DELETE FROM bookmarks
             WHERE user_id = ? AND notice_id = ?"
        );

        $stmt->execute([$userId, $noticeId]);

    } else {

        // Save bookmark
        $stmt = $pdo->prepare(
            "INSERT INTO bookmarks (user_id, notice_id)
             VALUES (?, ?)"
        );

        $stmt->execute([$userId, $noticeId]);
    }

    header("Location: view-notice.php?id=" . $noticeId);
    exit;
}

// Check current bookmark status
$userId = (int) ($_SESSION['user_id'] ?? 0);
$isBookmarked = false;

if ($userId > 0) {

    $stmt = $pdo->prepare(
        "SELECT bookmark_id FROM bookmarks
         WHERE user_id = ? AND notice_id = ?"
    );

    $stmt->execute([$userId, $noticeId]);

    $isBookmarked = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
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

    <aside class="sidebar" id="sidebar">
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

   <button class="menu-btn"
        type="button"
        aria-label="Toggle sidebar"
        aria-expanded="true"
        aria-controls="sidebar">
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

            <?php if ($userId > 0): ?>

    <form method="POST"
          action="view-notice.php?id=<?= $noticeId ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="hidden"
               name="bookmark_action"
               value="toggle">

        <button type="submit" class="bookmark-btn">

            <i class="<?= $isBookmarked ? 'fa-solid' : 'fa-regular' ?> fa-bookmark"></i>

            <?= $isBookmarked ? 'Bookmarked' : 'Bookmark' ?>

        </button>

    </form>

<?php else: ?>

    <p>Please log in to bookmark this notice.</p>

<?php endif; ?>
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
      action="includes/comments.php?notice_id=<?= urlencode((string)$noticeId) ?>"
      method="POST"
      data-endpoint="includes/comments.php?notice_id=<?= urlencode((string)$noticeId) ?>">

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

<?php endif; ?>
    </section>

</main>

</div>

<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
