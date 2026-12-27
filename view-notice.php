<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$noticeId = (int) ($_GET['id'] ?? 0);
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
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>CNBS</h2>

        <div class="user-info">
            <div class="avatar-icon" aria-hidden="true">♙</div>
            <span>User</span>
            <a href="user/profile.php">Edit Profile</a>
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="user/my-notices.php">My Notices</a>
            <a href="user/bookmarks.php">Bookmarks</a>
            <a href="admin/dashboard.php">Admin Portal</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button>
            <input type="search" placeholder="Search">
        </header>

        <a href="index.php" class="back-link">← Back to Notices</a>

        <section class="notice-detail">

            <div class="notice-heading">
                <div>
                    <h1>Notice Title</h1>
                    <small>Date and Time Here</small>
                </div>

                <button type="button">♧ Bookmark</button>
            </div>

            <div class="notice-body">

                <div class="notice-photo">
                    <img src="images/notice-placeholder.jpg"
                         alt="Notice image">
                </div>

                <p>
                    Notice description here.
                    Add the full announcement details here.
                </p>

            </div>

            <section class="comments">

                <h2>Comments</h2>

                <p id="commentMessage" class="comment-message" role="status"></p>

                <div id="commentsList"></div>

                <?php if (isset($_SESSION['user_id'])): ?>
                <form id="commentForm"
                      data-endpoint="includes/comments.php?notice_id=<?= $noticeId ?>">
                    <input type="text" id="commentInput" maxlength="1000"
                           placeholder="Add a comment..." aria-label="Add a comment">
                    <button type="submit">Post</button>
                </form>
                <?php else: ?>
                <p><a href="login.php">Log in</a> to post a comment.</p>
                <!-- Hidden form so comments still load for visitors -->
                <form id="commentForm" hidden
                      data-endpoint="includes/comments.php?notice_id=<?= $noticeId ?>">
                    <input type="text" id="commentInput">
                </form>
                <?php endif; ?>

            </section>

        </section>

    </main>
</div>

<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
