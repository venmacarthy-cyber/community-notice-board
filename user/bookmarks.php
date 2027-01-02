
<?php
require_once '../includes/auth.php';
checkLogin();

require_once '../includes/database.php';

// Get logged-in user's ID
$userId = (int)($_SESSION['user_id'] ?? 0);

if ($userId < 1) {
    header('Location: ../login.php');
    exit;
}

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = '';

// Handle removing a bookmark
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'remove_bookmark') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Invalid request. Please refresh the page.';
    } else {

        $bookmarkId = (int)($_POST['bookmark_id'] ?? 0);

        try {
            $stmt = $pdo->prepare("
                DELETE FROM bookmarks
                WHERE bookmark_id = ?
                AND user_id = ?
            ");

            $stmt->execute([$bookmarkId, $userId]);

            header('Location: bookmarks.php?removed=1');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Unable to remove bookmark.';
        }
    }
}

if (isset($_GET['removed'])) {
    $success = 'Bookmark removed successfully.';
}

// Search and filters
$search = trim($_GET['search'] ?? '');
$categoryId = (int)($_GET['category'] ?? 0);
$priority = $_GET['priority'] ?? 'all';

$allowedPriorities = ['High', 'Medium', 'Low'];

if (!in_array($priority, $allowedPriorities, true)) {
    $priority = 'all';
}

// Get categories
$categoryStmt = $pdo->query("
    SELECT category_id, name
    FROM categories
    ORDER BY name ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

// Get resident's bookmarked notices
$sql = "
    SELECT
        b.bookmark_id,
        b.created_at AS bookmarked_at,
        n.notice_id,
        n.title,
        n.content,
        n.priority,
        n.expiry_date,
        n.created_at,
        c.name AS category_name

    FROM bookmarks b

    INNER JOIN notices n
        ON b.notice_id = n.notice_id

    LEFT JOIN categories c
        ON n.category_id = c.category_id

    WHERE b.user_id = ?
";

$params = [$userId];

// Search title and content
if ($search !== '') {
    $sql .= " AND (n.title LIKE ? OR n.content LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Category filter
if ($categoryId > 0) {
    $sql .= " AND n.category_id = ?";
    $params[] = $categoryId;
}

// Priority filter
if ($priority !== 'all') {
    $sql .= " AND n.priority = ?";
    $params[] = $priority;
}

$sql .= " ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$bookmarks = $stmt->fetchAll(PDO::FETCH_ASSOC);

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CNBS - My Bookmarks</title>

<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <img src="../assets/images/cnbs-logo.jpeg"
             alt="CNBS Logo"
             class="sidebar-logo">

        <div class="user-info">

            <a href="profile.php" class="user-profile-link">

                <i class="fa-regular fa-user"></i>

                <span>
                    <?= escape($_SESSION['username'] ?? 'User') ?>
                </span>

            </a>

        </div>

       <nav>
    <a href="../index.php">Home</a>

    <?php if (in_array($_SESSION['role'] ?? '', ['community_manager', 'admin'], true)): ?>
        <a href="my-notices.php">My Notices</a>
    <?php endif; ?>

    <a href="bookmarks.php">Bookmarks</a>

    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="../admin/dashboard.php">Admin Portal</a>
    <?php endif; ?>
</nav>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">

            <button class="menu-btn"
                    type="button"
                    aria-label="Toggle navigation">
                ☰
            </button>

        </header>


        <section class="bookmarks-page">

            <h2>My Bookmarks</h2>

            

            <?php if ($success): ?>
                <p class="success-message">
                    <?= escape($success) ?>
                </p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p class="error-message">
                    <?= escape($error) ?>
                </p>
            <?php endif; ?>


            <!-- SEARCH AND FILTER -->
            <form method="GET" action="bookmarks.php"
                  class="search-filters">

                <input
                    type="search"
                    name="search"
                    placeholder="Search bookmarked notices..."
                    value="<?= escape($search) ?>"
                >

                <select name="category">

                    <option value="0">All Categories</option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?= (int)$category['category_id'] ?>"
                            <?= $categoryId === (int)$category['category_id']
                                ? 'selected' : '' ?>
                        >
                            <?= escape($category['name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>


                <select name="priority">

                    <option value="all">All Priorities</option>

                    <option value="High"
                        <?= $priority === 'High' ? 'selected' : '' ?>>
                        High
                    </option>

                    <option value="Medium"
                        <?= $priority === 'Medium' ? 'selected' : '' ?>>
                        Medium
                    </option>

                    <option value="Low"
                        <?= $priority === 'Low' ? 'selected' : '' ?>>
                        Low
                    </option>

                </select>

                <button type="submit">
                    <i class="fa-solid fa-filter"></i>
                    Filter
                </button>

                <a href="bookmarks.php">Clear</a>

            </form>

<!-- BOOKMARK LIST -->
<div class="bookmark-list">

    <?php if (!empty($bookmarks)): ?>

        <?php foreach ($bookmarks as $bookmark): ?>

            <?php
            $expiryTimestamp = !empty($bookmark['expiry_date'])
                ? strtotime($bookmark['expiry_date'])
                : false;
            ?>

            <article class="bookmark-card">

                <!-- NOTICE INFORMATION -->
                <div class="bookmark-details">

                    <h3>
                        <?= escape($bookmark['title']) ?>
                    </h3>

                    <small>
                        <?= escape(date(
                            'd M Y, h:i A',
                            strtotime($bookmark['created_at'])
                        )) ?>
                    </small>

                    <p>
                        <strong>Category:</strong>
                        <?= escape($bookmark['category_name'] ?? 'Uncategorized') ?>
                    </p>

                    <p>
                        <strong>Priority:</strong>
                        <?= escape($bookmark['priority']) ?>
                    </p>

                </div>

                <!-- COUNTDOWN PANEL -->
                <div class="bookmark-countdown">

                    <span>Countdown</span>

                    <strong
                        class="countdown-timer"
                        data-expiry="<?= $expiryTimestamp !== false
                            ? $expiryTimestamp * 1000
                            : '' ?>"
                    >
                        <?php if ($expiryTimestamp === false): ?>
                            No expiry date
                        <?php else: ?>
                            Calculating...
                        <?php endif; ?>
                    </strong>

                </div>

                <!-- NOTICE ACTIONS -->
                <div class="bookmark-actions">

                    <a
                        href="http://localhost/community-notice-board/view-notice.php?id=9"
                        class="view-notice-btn"
                    >
                        <i class="fa-regular fa-eye"></i>
                        View Notice
                    </a>

                    <form method="POST" action="bookmarks.php">

                        <input type="hidden"
                               name="action"
                               value="remove_bookmark">

                        <input type="hidden"
                               name="bookmark_id"
                               value="<?= (int)$bookmark['bookmark_id'] ?>">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape($_SESSION['csrf_token']) ?>">

                        <button type="submit"
                                class="remove-bookmark-btn"
                                onclick="return confirm('Remove this bookmark?')">

                            <i class="fa-solid fa-trash"></i>
                            Remove

                        </button>

                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty-bookmarks">

            <i class="fa-regular fa-bookmark"></i>

            <h3>No Bookmarks Found</h3>

            <p>
                You have not bookmarked any notices yet,
                or no notices match your search.
            </p>

            <a href="../index.php">
                Browse Notices
            </a>

        </div>

    <?php endif; ?>

</div>

        </section>


        <!-- FOOTER -->
        <div class="bookmark-footer">

            <a href="profile.php" class="bookmark-footer-btn">
                My Profile
            </a>

            <a href="../index.php"
               class="add-bookmark-btn"
               title="Find more notices">
                +
            </a>

        </div>

    </main>

</div>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/ajax.js"></script>
<script>
function updateBookmarkCountdowns() {

    const timers = document.querySelectorAll('.countdown-timer');

    timers.forEach(timer => {

        const expiry = Number(timer.dataset.expiry);

        if (!expiry) {
            timer.textContent = 'No expiry date';
            return;
        }

        const remaining = expiry - Date.now();

        if (remaining <= 0) {
            timer.textContent = 'Expired';
            timer.classList.add('expired');
            return;
        }

        const days = Math.floor(remaining / 86400000);

        const hours = Math.floor(
            (remaining % 86400000) / 3600000
        );

        const minutes = Math.floor(
            (remaining % 3600000) / 60000
        );

        const seconds = Math.floor(
            (remaining % 60000) / 1000
        );

        timer.textContent =
            `${days}d ${hours}h ${minutes}m ${seconds}s`;

    });

}

updateBookmarkCountdowns();

setInterval(updateBookmarkCountdowns, 1000);
</script>

</body>
</html>
