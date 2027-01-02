<?php
/* ============================================================================
   CNBS HOMEPAGE + NOTICE CRUD + SEARCH AND FILTER
============================================================================ */

require_once 'includes/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = !empty($_SESSION['user_id']);
$isAdmin = $isLoggedIn && (($_SESSION['role'] ?? '') === 'admin');

$message = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* ============================================================================
   LOAD CATEGORIES
============================================================================ */

$categories = [];

$catSql = "SELECT category_id, name FROM categories ORDER BY name ASC";
$catResult = $pdo->query($catSql);

if ($catResult) {
    while ($catRow = $catResult->fetch(PDO::FETCH_ASSOC)) {
        $categories[] = $catRow;
    }
}

/* ============================================================================
   SEARCH AND FILTER VALUES
============================================================================ */

$searchKeyword = trim($_GET['q'] ?? '');

$selectedCategory = (
    isset($_GET['category_id']) && $_GET['category_id'] !== ''
) ? (int) $_GET['category_id'] : '';

$selectedPriority = $_GET['priority'] ?? '';

$allowedPriorities = ['High', 'Medium', 'Low'];

if (!in_array($selectedPriority, $allowedPriorities, true)) {
    $selectedPriority = '';
}

$fromDate = trim($_GET['from_date'] ?? '');
$toDate = trim($_GET['to_date'] ?? '');

$datePattern = '/^\d{4}-\d{2}-\d{2}$/';

if ($fromDate !== '' && !preg_match($datePattern, $fromDate)) {
    $fromDate = '';
}

if ($toDate !== '' && !preg_match($datePattern, $toDate)) {
    $toDate = '';
}

/* ============================================================================
   CREATE, UPDATE AND DELETE NOTICES
============================================================================ */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        $message = 'Invalid security token. Please refresh the page.';

    } elseif (!$isLoggedIn || ($_SESSION['role'] ?? '') !== 'admin') {
        $message = 'Only administrators can manage notices.';

    } else {

        /* DELETE NOTICE */
        if (isset($_POST['delete_id'])) {

            $deleteId = (int) $_POST['delete_id'];

            if ($deleteId > 0) {
                $stmt = $pdo->prepare(
                    "DELETE FROM notices WHERE notice_id = ?"
                );

                if ($stmt->execute([$deleteId])) {
                    header("Location: index.php");
                    exit;
                } else {
                    $message = "Could not delete notice.";
                }
            }

        /* UPDATE NOTICE */
        } elseif (isset($_POST['update_id'])) {

            $updateId = (int) $_POST['update_id'];
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $priority = $_POST['priority'] ?? 'Medium';

            if (!in_array($priority, $allowedPriorities, true)) {
                $priority = 'Medium';
            }

            if ($updateId <= 0 || $title === '' || $content === '') {
                $message = 'Please fill in both a title and content.';

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE notices
                     SET title = ?, content = ?, priority = ?
                     WHERE notice_id = ?"
                );

                if ($stmt->execute([
                    $title,
                    $content,
                    $priority,
                    $updateId
                ])) {
                    header("Location: index.php");
                    exit;
                } else {
                    $message = "Could not update notice.";
                }
            }

        /* CREATE NOTICE */
        } else {

            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $priority = $_POST['priority'] ?? 'Medium';

            if (!in_array($priority, $allowedPriorities, true)) {
                $priority = 'Medium';
            }

            if ($title === '' || $content === '') {
                $message = 'Please fill in both a title and content.';

            } else {

                $categoryId = 4;
                $userId = (int) $_SESSION['user_id'];

                $stmt = $pdo->prepare(
                    "INSERT INTO notices
                     (title, content, category_id, priority, user_id)
                     VALUES (?, ?, ?, ?, ?)"
                );

                if ($stmt->execute([
                    $title,
                    $content,
                    $categoryId,
                    $priority,
                    $userId
                ])) {
                    header("Location: index.php");
                    exit;
                } else {
                    $message = "Could not save notice.";
                }
            }
        }
    }
}

/* ============================================================================
   LOAD NOTICE FOR EDITING
============================================================================ */

$editingNotice = null;

if (isset($_GET['edit_id'])) {

    $editId = (int) $_GET['edit_id'];

    if ($editId > 0) {

        $stmt = $pdo->prepare(
            "SELECT notice_id, title, content, priority
             FROM notices
             WHERE notice_id = ?"
        );

        $stmt->execute([$editId]);
        $editingNotice = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt->closeCursor();
    }
}

/* ============================================================================
   SEARCH AND FILTER NOTICES
============================================================================ */

$whereClauses = [];
$paramTypes = '';
$params = [];

if ($searchKeyword !== '') {
    $whereClauses[] = "(n.title LIKE ? OR n.content LIKE ?)";

    $likeKeyword = '%' . $searchKeyword . '%';

    $paramTypes .= 'ss';
    $params[] = $likeKeyword;
    $params[] = $likeKeyword;
}

if ($selectedCategory > 0) {
    $whereClauses[] = "n.category_id = ?";

    $paramTypes .= 'i';
    $params[] = $selectedCategory;
}

if ($selectedPriority !== '') {
    $whereClauses[] = "n.priority = ?";

    $paramTypes .= 's';
    $params[] = $selectedPriority;
}

if ($fromDate !== '') {
    $whereClauses[] = "DATE(n.created_at) >= ?";

    $paramTypes .= 's';
    $params[] = $fromDate;
}

if ($toDate !== '') {
    $whereClauses[] = "DATE(n.created_at) <= ?";

    $paramTypes .= 's';
    $params[] = $toDate;
}

$sql = "SELECT
            n.notice_id,
            n.title,
            n.content,
            n.priority,
            n.created_at,
            c.name AS category_name
        FROM notices n
        LEFT JOIN categories c
            ON n.category_id = c.category_id";

if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

$sql .= " ORDER BY n.created_at DESC";

echo "<pre>";
echo "</pre>";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CNBS - Homepage</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="dashboard">

    
    <aside class="sidebar">
<img src="assets/images/cnbs-logo.jpeg"
     alt="CNBS Logo"
     class="sidebar-logo">

<div class="user-info">
    <a href="/community-notice-board/user/profile.php" class="user-profile-link">
        <i class="fa-regular fa-user"></i>
     <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
    </a>
</div>

<nav>
    <a href="index.php">Home</a>

    <?php if (in_array($_SESSION['role'] ?? '', ['community_manager', 'admin'], true)): ?>
        <a href="my-notices.php">My Notices</a>
    <?php endif; ?>

    <a href="user/bookmarks.php">Bookmarks</a>

    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="../admin/dashboard.php">Admin Portal</a>
    <?php endif; ?>
</nav>
</aside>

    <main class="main-content">

<!-- TOP SEARCH BAR -->
<header class="topbar">
   <button class="menu-btn" type="button"
        aria-label="Toggle sidebar"
        aria-expanded="true">
    ☰
</button> <form id="searchForm" class="topbar-search" method="GET" action="index.php">

    <!-- Search input -->
    <i class="fas fa-search"></i>

    <input
        type="search"
        name="q"
        placeholder="Search notices..."
        value="<?php echo htmlspecialchars($searchKeyword, ENT_QUOTES, 'UTF-8'); ?>"
    >

    <button type="submit" class="search-btn">Search</button>

<a href="index.php" class="reset-btn">Reset</a>

    <!-- Category and Priority dropdowns go here -->
     <?php if ($searchKeyword !== ''): ?>
                        
<div class="search-filter-options">

    <select name="category_id">
        <option value="">All Categories</option>

        <?php foreach ($categories as $cat): ?>
            <option
                value="<?php echo (int) $cat['category_id']; ?>"
                <?php echo $selectedCategory !== '' && $selectedCategory === (int) $cat['category_id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="priority">
        <option value="">All Priorities</option>

        <option value="Low" <?php echo $selectedPriority === 'Low' ? 'selected' : ''; ?>>Low</option>
        <option value="Medium" <?php echo $selectedPriority === 'Medium' ? 'selected' : ''; ?>>Medium</option>
        <option value="High" <?php echo $selectedPriority === 'High' ? 'selected' : ''; ?>>High</option>
    </select>

</div>

                    <?php endif; ?>


</form>
</header>


        <!-- EMERGENCY BANNER -->

        <section class="emergency-banner">

            <span>⚠</span>

            <div>
                <h3>Emergency text</h3>
                <p>Important emergency information here.</p>
            </div>

        </section>

        <!-- DASHBOARD GRID -->

        <div class="dashboard-grid">

            <section class="notices">

            <div class="home-section-heading">
    <div class="latest-notices-header">
    <h2>Latest Notices</h2>

    
</div>
   
</div>

                <?php if ($message !== ''): ?>
                    <p style="color: red;">
                        <?php echo htmlspecialchars($message); ?>
                    </p>
                <?php endif; ?>

               

                <!-- DISPLAY NOTICES -->

                <?php if (!empty($notices)): ?>

                    <?php
$noticeCount = 0;
foreach ($notices as $row):
    $noticeCount++;
?>

                       <a href="view-notice.php?id=<?php echo (int)$row['notice_id']; ?>"
   class="notice-card home-notice-card <?php echo ($noticeCount > 4) ? 'extra-notice' : ''; ?>">

                       <div class="home-notice-image"></div>
                       <div class="home-notice-info">

                            <h3>
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h3>

                            <p>
                                <strong>Priority:</strong>
                                <?php echo htmlspecialchars($row['priority']); ?>
                            </p>

                            <p>
                                <strong>Category:</strong>
                                <?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?>
                            </p>

                            <p>
                                <?php echo nl2br(htmlspecialchars($row['content'])); ?>
                            </p>

                            <small>
                                Posted:
                                <?php echo htmlspecialchars($row['created_at']); ?>
                            </small>

                    </div>
                    <span class="notice-arrow">›</span>

                    </a>

                    <?php endforeach; ?>
                    <?php if (count($notices) > 4): ?>
    <button type="button" id="viewAllNotices">
        View All →
    </button>
<?php endif; ?>

                <?php else: ?>

                    <p>No notices available.</p>

                <?php endif; ?>

            </section>

            

<!-- CALENDAR -->
<section class="calendar">
    <h2>Calendar</h2>

    <div class="calendar-head">
        <button type="button" id="prev-month"
                aria-label="Previous month">
            &#10094;
        </button>

        <h3 id="calendar-month">Loading...</h3>

        <button type="button" id="next-month"
                aria-label="Next month">
            &#10095;
        </button>
    </div>

    <div class="calendar-grid" id="calendar-grid">
        <!-- JavaScript generates weekdays and dates here -->
    </div>

    <form method="GET" action="index.php" id="calendar-date-form">

    <!-- Preserve existing search filters -->
    <input type="hidden" name="q"
           value="<?= htmlspecialchars($searchKeyword, ENT_QUOTES, 'UTF-8') ?>">

    <input type="hidden" name="category_id"
           value="<?= (int)$selectedCategory ?>">

    <input type="hidden" name="priority"
           value="<?= htmlspecialchars($selectedPriority, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Selected date range -->
    <input type="hidden" name="from_date" id="from-date"
    value="<?= htmlspecialchars($fromDate, ENT_QUOTES, 'UTF-8') ?>">

    <input type="hidden" name="to_date" id="to-date"
    value="<?= htmlspecialchars($toDate, ENT_QUOTES, 'UTF-8') ?>">
    

    <p id="selected-date" class="selected-date">
        Select a starting date, then an ending date.
    </p>

    <button type="submit" id="apply-date-filter">
        Show Notices
    </button>

</form>
</section>



        </div>

    </main>

</div>

<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>