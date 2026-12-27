<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/includes/database.php';

// Handle AJAX search requests
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {

    header('Content-Type: application/json');

    $keyword = trim($_GET['keyword'] ?? '');
    $category = trim($_GET['category'] ?? '');
    $priority = trim($_GET['priority'] ?? '');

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

    $types = '';
    $params = [];

    // Search title and content
    if ($keyword !== '') {
        $sql .= " AND (n.title LIKE ? OR n.content LIKE ?)";
        $searchTerm = "%$keyword%";
        $types .= 'ss';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    // Filter by category
    if ($category !== '' && strtolower($category) !== 'all') {
        $sql .= " AND c.name = ?";
        $types .= 's';
        $params[] = $category;
    }

    // Filter by priority
    if ($priority !== '' && strtolower($priority) !== 'all') {
        $sql .= " AND n.priority = ?";
        $types .= 's';
        $params[] = $priority;
    }

    $sql .= " ORDER BY n.created_at DESC";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            'success' => false,
            'message' => 'Search query could not be prepared.'
        ]);
        exit;
    }

    if ($types !== '') {
        $bindParams = [$types];

        foreach ($params as $key => $value) {
            $bindParams[] = &$params[$key];
        }

        call_user_func_array(
            [$stmt, 'bind_param'],
            $bindParams
        );
    }

    if (!$stmt->execute()) {
        echo json_encode([
            'success' => false,
            'message' => 'Search failed.'
        ]);
        exit;
    }

    $result = $stmt->get_result();
    $notices = [];

    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }

    echo json_encode([
        'success' => true,
        'data' => $notices
    ]);

    $stmt->close();
    exit;
}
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
<aside class="sidebar">
<h2>CNBS</h2>
<div class="user-info"><div class="avatar-icon" aria-hidden="true">♙</div><span>User</span><a href="profile.html">Edit Profile</a></div>
<nav><a class="active" href="index.html">Home</a>
<a href="my-notices.html">My Notices</a>
<a href="bookmarks.html">Bookmarks</a>
<a href="admin.html">Admin Portal</a>
</nav>
</aside>
<main class="main-content">
<header class="topbar"><button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button></header>
<section class="search-container">
<div class="search-bar">
<input type="search" name="keyword" id="keyword" placeholder="Search notices...">
<button type="button" id="searchBtn">Search</button>
</div>
<div class="search-filters">
<select name="category" id="category">
<option value="all">All Categories</option>
<option value="Events">Events</option>
<option value="Academic">Academic</option>
<option value="Announcements">Announcements</option>
</select>
<select name="priority" id= "priority">
<option value="all">All Priorities</option>
<option value="High">High</option>
<option value="Medium">Medium</option>
<option value="Low">Low</option>
</select>
</div>
<h3>Search Results</h3>
<div class="search-results" id="searchResults">
<article class="notice-card">
<div class="notice-image"></div>
<div><h3>Notice Title</h3><small>Date and Time Here</small></div>
<a href="notice.html">›</a>
</article>
<article class="notice-card">
<div class="notice-image"></div>
<div><h3>Notice Title</h3><small>Date and Time Here</small></div>
<a href="notice.html">›</a>
</article>
<article class="notice-card">
<div class="notice-image"></div>
<div><h3>Notice Title</h3><small>Date and Time Here</small></div>
<a href="notice.html">›</a>
</article>
</div>
</section>
</main>
</div>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const keywordInput = document.getElementById('keyword');
    const categorySelect = document.getElementById('category');
    const prioritySelect = document.getElementById('priority');
    const searchButton = document.getElementById('searchBtn');
    const resultsContainer = document.getElementById('searchResults');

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
async function searchNotices() {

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

            if (!response || response.success !== true) {
                throw new Error(response?.message || 'Search failed.');
            }

            const notices = response.data;

            if (!notices || notices.length === 0) {
                resultsContainer.innerHTML =
                    '<p>No matching notices found.</p>';
                return;
            }

            resultsContainer.innerHTML = notices.map(notice => `
                <article class="notice-card">

                    <div class="notice-content">

                        <h3>${escapeHTML(notice.title)}</h3>

                        <p>${escapeHTML(notice.content)}</p>

                        <p>Category:
                            ${escapeHTML(notice.category_name || 'Uncategorised')}
                        </p>

                        <p>Priority:
                            ${escapeHTML(notice.priority)}
                        </p>

                        <small>
                            ${escapeHTML(notice.created_at)}
                        </small>

                        <p>Views: ${escapeHTML(notice.views)}</p>

                        <a href="view-notice.php?id=${encodeURIComponent(notice.notice_id)}">
                            View Notice
                        </a>

                    </div>

                </article>
            `).join('');

        } catch (error) {

            console.error('Search error:', error);

            resultsContainer.innerHTML =
                '<p>Unable to retrieve notices. Please try again.</p>';
        }
    }

    searchButton.addEventListener('click', searchNotices);

    keywordInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchNotices();
        }
    });

    categorySelect.addEventListener('change', searchNotices);
    prioritySelect.addEventListener('change', searchNotices);

    // Load all notices when the page opens
    searchNotices();

});
</script>
</body>
</html>
