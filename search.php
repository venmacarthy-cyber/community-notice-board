
<?php
session_start();

require_once __DIR__ . '/includes/database.php';

// Handle AJAX search requests
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {

    header('Content-Type: application/json');

    try {
        $keyword = trim($_GET['keyword'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $priority = trim($_GET['priority'] ?? '');

        // Base SQL query
        $sql = "SELECT
                    n.notice_id,
                    n.title,
                    n.content,
                    n.priority,
                    n.expiry_date,
                    n.views,
                    n.created_at,
                    c.name AS category_name
                FROM notices n
                LEFT JOIN categories c
                    ON n.category_id = c.category_id
                WHERE 1=1";

        $params = [];

        // Search by title and content
        if ($keyword !== '') {
            $sql .= " AND (n.title LIKE ? OR n.content LIKE ?)";

            $searchTerm = '%' . $keyword . '%';

            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Filter by category
        if ($category !== '' && strtolower($category) !== 'all') {
            $sql .= " AND c.name = ?";
            $params[] = $category;
        }

        // Filter by priority
        if ($priority !== '' && strtolower($priority) !== 'all') {
            $sql .= " AND n.priority = ?";
            $params[] = $priority;
        }

        // Display newest notices first
        $sql .= " ORDER BY n.created_at DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => $notices
        ]);

    } catch (PDOException $e) {

        error_log($e->getMessage());

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Unable to retrieve notices.'
        ]);
    }

    exit;
}

// Retrieve categories for the dropdown
$stmt = $pdo->query(
    "SELECT name FROM categories ORDER BY name"
);

$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CNBS - Search</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <img
            src="assets/images/cnbs-logo.jpeg"
            alt="CNBS Logo"
            class="sidebar-logo"
        >

        <div class="user-info">

            <div class="avatar-icon" aria-hidden="true">♙</div>

            <span>
                <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
            </span>

            <a href="user/profile.php">Edit Profile</a>

        </div>

        <nav>
            <a class="active" href="index.php">Home</a>
            <a href="user/my-notices.php">My Notices</a>
            <a href="user/bookmarks.php">Bookmarks</a>
            <a href="admin/dashboard.php">Admin Portal</a>
        </nav>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">
            <button
                class="menu-btn"
                type="button"
                aria-label="Toggle navigation"
            >
                ☰
            </button>
        </header>

        <section class="search-container">

            <!-- Search Bar -->
            <div class="search-bar">

                <input
                    type="search"
                    name="keyword"
                    id="keyword"
                    placeholder="Search notices..."
                >

                <button type="button" id="searchBtn">
                    Search
                </button>

            </div>

            <!-- Search Filters -->
            <div class="search-filters">

                <select name="category" id="category">

                    <option value="all">All Categories</option>

                    <?php foreach ($categories as $name): ?>

                        <option value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <select name="priority" id="priority">

                    <option value="all">All Priorities</option>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>

                </select>

            </div>

            <!-- Search Results -->
            <h3>Search Results</h3>

            <div
                class="search-results"
                id="searchResults"
                aria-live="polite"
            ></div>

        </section>

    </main>

</div>

<!-- JavaScript Files -->
<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const keywordInput = document.getElementById('keyword');
    const categorySelect = document.getElementById('category');
    const prioritySelect = document.getElementById('priority');
    const searchButton = document.getElementById('searchBtn');
    const resultsContainer = document.getElementById('searchResults');

    let latestRequest = 0;
    let typingTimer;

    // Escape HTML to prevent unsafe output
    function escapeHTML(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];

        });

    }

    // Search notices using AJAX
    async function searchNotices() {

        clearTimeout(typingTimer);

        const requestId = ++latestRequest;

        const keyword = keywordInput.value.trim();
        const category = categorySelect.value;
        const priority = prioritySelect.value;

        const params = new URLSearchParams({
            ajax: '1',
            keyword: keyword,
            category: category,
            priority: priority
        });

        resultsContainer.innerHTML = '<p>Searching notices...</p>';

        try {

            const response = await window.CNBSAjax.get(
                'search.php?' + params.toString()
            );

            // Ignore outdated search responses
            if (requestId !== latestRequest) return;

            if (!response || response.success !== true) {
                throw new Error(response?.message || 'Search failed.');
            }

            const notices = response.data;

            if (!Array.isArray(notices) || notices.length === 0) {

                resultsContainer.innerHTML =
                    '<p>No matching notices found.</p>';

                return;
            }

            // Display matching notices
            resultsContainer.innerHTML = notices.map(notice => `

                <article class="notice-card">

                    <div class="notice-content">

                        <h3>${escapeHTML(notice.title)}</h3>

                        <p>
                            ${escapeHTML(
                                String(notice.content ?? '').slice(0, 150)
                            )}
                        </p>

                        <p>
                            Category:
                            ${escapeHTML(notice.category_name || 'Uncategorised')}
                        </p>

                        <p>
                            Priority:
                            ${escapeHTML(notice.priority)}
                        </p>

                        <small>
                            ${escapeHTML(notice.created_at)}
                        </small>

                        <p>
                            Views: ${escapeHTML(notice.views)}
                        </p>

                        <a href="view-notice.php?id=${encodeURIComponent(notice.notice_id)}">
                            View Notice
                        </a>

                    </div>

                </article>

            `).join('');

        } catch (error) {

            if (requestId !== latestRequest) return;

            console.error('Search error:', error);

            resultsContainer.innerHTML =
                '<p>Unable to retrieve notices. Please try again.</p>';

        }

    }

    // Search button
    searchButton.addEventListener('click', searchNotices);

    // Search when Enter is pressed
    keywordInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {

            event.preventDefault();
            searchNotices();

        }

    });

    // Search while typing
    keywordInput.addEventListener('input', function () {

        clearTimeout(typingTimer);

        typingTimer = setTimeout(searchNotices, 300);

    });

    // Category filter
    categorySelect.addEventListener('change', searchNotices);

    // Priority filter
    prioritySelect.addEventListener('change', searchNotices);

    // Load all notices when the page opens
    searchNotices();

});

</script>

</body>
</html>
