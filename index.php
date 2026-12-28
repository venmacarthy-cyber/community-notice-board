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
$catResult = $conn->query($catSql);

if ($catResult) {
    while ($catRow = $catResult->fetch_assoc()) {
        $categories[] = $catRow;
    }
}

/* ============================================================================
   SEARCH AND FILTER VALUES
============================================================================ */

$searchKeyword = trim($_GET['q'] ?? '');

$selectedCategory = (
    isset($_GET['category_id']) && $_GET['category_id'] !== ''
) ? (int) $_GET['category_id'] : 0;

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

    } elseif (!$isLoggedIn) {
        $message = 'Please log in before managing notices.';

    } else {

        /* DELETE NOTICE */
        if (isset($_POST['delete_id'])) {

            $deleteId = (int) $_POST['delete_id'];

            if ($deleteId > 0) {
                $stmt = $conn->prepare(
                    "DELETE FROM notices WHERE notice_id = ?"
                );

                $stmt->bind_param("i", $deleteId);

                if ($stmt->execute()) {
                    header("Location: index.php");
                    exit;
                } else {
                    $message = 'Could not delete notice.';
                }

                $stmt->close();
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

                $stmt = $conn->prepare(
                    "UPDATE notices
                     SET title = ?, content = ?, priority = ?
                     WHERE notice_id = ?"
                );

                $stmt->bind_param(
                    "sssi",
                    $title,
                    $content,
                    $priority,
                    $updateId
                );

                if ($stmt->execute()) {
                    header("Location: index.php");
                    exit;
                } else {
                    $message = 'Could not update notice.';
                }

                $stmt->close();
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

                $stmt = $conn->prepare(
                    "INSERT INTO notices
                     (title, content, category_id, priority, user_id)
                     VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "ssisi",
                    $title,
                    $content,
                    $categoryId,
                    $priority,
                    $userId
                );

                if ($stmt->execute()) {
                    header("Location: index.php");
                    exit;
                } else {
                    $message = 'Could not save notice.';
                }

                $stmt->close();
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

        $stmt = $conn->prepare(
            "SELECT notice_id, title, content, priority
             FROM notices
             WHERE notice_id = ?"
        );

        $stmt->bind_param("i", $editId);
        $stmt->execute();

        $res = $stmt->get_result();
        $editingNotice = $res->fetch_assoc();

        $stmt->close();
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

$stmt = $conn->prepare($sql);

$result = false;

if ($stmt) {

    if ($paramTypes !== '') {
        $stmt->bind_param($paramTypes, ...$params);
    }

    $stmt->execute();

    $result = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CNBS - Homepage</title>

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
            <a class="active" href="index.php">Home</a>
            <a href="user/my-notices.php">My Notices</a>
            <a href="user/bookmarks.php">Bookmarks</a>
            <a href="admin/dashboard.php">Admin Portal</a>
        </nav>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <button class="menu-btn" type="button"
                    aria-label="Toggle navigation">☰</button>

            <input type="search"
                   placeholder="Search"
                   aria-label="Search">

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

                <h2>Latest Notices</h2>

                <?php if ($message !== ''): ?>
                    <p style="color: red;">
                        <?php echo htmlspecialchars($message); ?>
                    </p>
                <?php endif; ?>

                <!-- SEARCH AND FILTER FORM -->

                <form method="GET" action="index.php">

                    <h3>Search &amp; Filter Notices</h3>

                    <p>
                        <label>Keyword:</label><br>

                        <input
                            type="text"
                            name="q"
                            value="<?php echo htmlspecialchars($searchKeyword, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Search title or content..."
                        >
                    </p>

                    <p>
                        <label>Category:</label><br>

                        <select name="category_id">

                            <option value="">All Categories</option>

                            <?php foreach ($categories as $cat): ?>

                                <option
                                    value="<?php echo (int) $cat['category_id']; ?>"
                                    <?php echo $selectedCategory === (int) $cat['category_id'] ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </p>

                    <p>
                        <label>Priority:</label><br>

                        <select name="priority">

                            <option value="">All Priorities</option>

                            <option value="Low"
                                <?php echo $selectedPriority === 'Low' ? 'selected' : ''; ?>>
                                Low
                            </option>

                            <option value="Medium"
                                <?php echo $selectedPriority === 'Medium' ? 'selected' : ''; ?>>
                                Medium
                            </option>

                            <option value="High"
                                <?php echo $selectedPriority === 'High' ? 'selected' : ''; ?>>
                                High
                            </option>

                        </select>
                    </p>

                    <p>
                        <label>From Date:</label><br>

                        <input
                            type="date"
                            name="from_date"
                            value="<?php echo htmlspecialchars($fromDate, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </p>

                    <p>
                        <label>To Date:</label><br>

                        <input
                            type="date"
                            name="to_date"
                            value="<?php echo htmlspecialchars($toDate, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                    </p>

                    <button type="submit">Search / Filter</button>

                    <a href="index.php">Reset</a>

                </form>

                <!-- CREATE AND UPDATE FORM -->

                <form method="POST" action="index.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <?php if ($editingNotice): ?>

                        <input
                            type="hidden"
                            name="update_id"
                            value="<?php echo (int) $editingNotice['notice_id']; ?>"
                        >

                    <?php endif; ?>

                    <h3>
                        <?php echo $editingNotice ? 'Edit Notice' : 'Post a New Notice'; ?>
                    </h3>

                    <p>
                        <label>Title:</label><br>

                        <input
                            type="text"
                            name="title"
                            value="<?php echo htmlspecialchars($editingNotice['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                    </p>

                    <p>
                        <label>Priority:</label><br>

                        <?php $currentPriority = $editingNotice['priority'] ?? 'Medium'; ?>

                        <select name="priority">

                            <option value="Low"
                                <?php echo $currentPriority === 'Low' ? 'selected' : ''; ?>>
                                Low
                            </option>

                            <option value="Medium"
                                <?php echo $currentPriority === 'Medium' ? 'selected' : ''; ?>>
                                Medium
                            </option>

                            <option value="High"
                                <?php echo $currentPriority === 'High' ? 'selected' : ''; ?>>
                                High
                            </option>

                        </select>
                    </p>

                    <p>
                        <label>Content:</label><br>

                        <textarea
                            name="content"
                            rows="4"
                            required
                        ><?php echo htmlspecialchars($editingNotice['content'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </p>

                    <button type="submit">
                        <?php echo $editingNotice ? 'Save Changes' : 'Publish Notice'; ?>
                    </button>

                    <?php if ($editingNotice): ?>

                        <a href="index.php">Cancel</a>

                    <?php endif; ?>

                </form>

                <!-- DISPLAY NOTICES -->

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <article class="notice-card">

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

                            <div>

                                <a href="index.php?edit_id=<?php echo (int) $row['notice_id']; ?>">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="index.php"
                                    onsubmit="return confirm('Delete this notice?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="delete_id"
                                        value="<?php echo (int) $row['notice_id']; ?>"
                                    >

                                    <button type="submit">Delete</button>

                                </form>

                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p>No notices available.</p>

                <?php endif; ?>

            </section>

            <!-- CALENDAR -->

            <section class="calendar">

                <h2>Calendar</h2>

                <div class="calendar-head">
                    <span>‹</span>
                    <span>December 2026</span>
                    <span>›</span>
                </div>

                <div class="calendar-grid">

                    <span>S</span><span>M</span><span>T</span>
                    <span>W</span><span>T</span><span>F</span>
                    <span>S</span>

                    <span>1</span><span>2</span><span>3</span>
                    <span>4</span><span>5</span><span>6</span>
                    <span>7</span><span>8</span><span>9</span>
                    <span>10</span><span>11</span><span>12</span>
                    <span>13</span><span>14</span><span>15</span>
                    <span>16</span><span>17</span><span>18</span>
                    <span>19</span><span>20</span><span>21</span>
                    <span>22</span><span>23</span><span>24</span>
                    <span>25</span><span>26</span><span>27</span>
                    <span>28</span><span>29</span><span>30</span>
                    <span>31</span>

                </div>

            </section>

        </div>

    </main>

</div>

<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>