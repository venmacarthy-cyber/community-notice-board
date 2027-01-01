
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

requireRole(['admin']);

$totalUsers = $pdo->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch(PDO::FETCH_ASSOC)['total'];

$totalNotices = $pdo->query(
    "SELECT COUNT(*) AS total FROM notices"
)->fetch(PDO::FETCH_ASSOC)['total'];

$totalComments = $pdo->query(
    "SELECT COUNT(*) AS total FROM comments"
)->fetch(PDO::FETCH_ASSOC)['total'];

$pendingComments = $pdo->query(
    "SELECT COUNT(*) AS total
     FROM comments WHERE status = 'pending'"
)->fetch(PDO::FETCH_ASSOC)['total'];
$totalViews = $pdo->query(
    "SELECT COALESCE(SUM(views), 0) AS total
     FROM notices"
)->fetch(PDO::FETCH_ASSOC)['total'];

$activeUsers = $pdo->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE status = 'active'"
)->fetch(PDO::FETCH_ASSOC)['total'];

$recentComments = $pdo->query(
    "SELECT c.comment_id, c.content, c.status, c.created_at,
            u.username, n.title
     FROM comments c
     JOIN users u ON c.user_id = u.user_id
     JOIN notices n ON c.notice_id = n.notice_id
     ORDER BY c.created_at DESC
     LIMIT 5"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNBS - Admin Dashboard</title>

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
    <a href="../user/profile.php" class="user-profile-link">
        <i class="fa-regular fa-user"></i>
        <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
    </a>
</div>

<nav>
<a href="../index.php">Home</a>
<a href="../user/my-notices.php">My Notices</a>
<a href="../user/bookmarks.php">Bookmarks</a>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="../admin/dashboard.php">Admin Portal</a>
<?php endif; ?>
</nav>
</aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <button class="menu-btn" type="button"
        aria-label="Toggle sidebar"
        aria-expanded="true">
    ☰
</button>
            <h1>Admin Dashboard</h1>
    
        </header>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>!
        </p>

        <!-- ADMIN NAVIGATION CARDS -->
        <section class="admin-navigation">

            <h2>Admin Management</h2>

            <div class="cards">

                <a href="manage-notices.php" class="card">
                    <i class="fa-solid fa-bullhorn"></i>
                    <h3>Manage Notices</h3>
                    <p>Create and manage community notices.</p>
                </a>

                <a href="manage-categories.php" class="card">
                    <i class="fa-solid fa-folder"></i>
                    <h3>Manage Categories</h3>
                    <p>Organise notice categories.</p>
                </a>

                <a href="manage-users.php" class="card">
                    <i class="fa-solid fa-users"></i>
                    <h3>Manage Users</h3>
                    <p>View and manage user accounts.</p>
                </a>

                <a href="../includes/comments.php" class="card">
                    <i class="fa-solid fa-comments"></i>
                    <h3>Manage Comments</h3>
                    <p>Review and manage comments.</p>
                </a>

                
                <a href="backup-restore.php" class="card">
    <i class="fas fa-database"></i>
    <h3>Database Backup & Restore</h3>
    <p>Export a database backup or restore a saved database.</p>
</a>
<div class="card analytics-toggle" onclick="toggleAnalytics()">
    <i class="fas fa-chart-line"></i>
    <h3>Analytics Overview</h3>
    <p>View system statistics and activity</p>
    <span id="analytics-arrow">▼</span>
</div>

            </div>

        </section>

        <!-- STATISTICS -->
        <section class="dashboard-statistics">

            <h2>Analytics Overview</h2>

            <div id="analytics-content" style="display: none;">

                <div class="card">
                    <h3>Total Users</h3>
                    <h2><?php echo $totalUsers; ?></h2>
                </div>

                <div class="card">
                    <h3>Total Notices</h3>
                    <h2><?php echo $totalNotices; ?></h2>
                </div>

                <div class="card">
                    <h3>Total Comments</h3>
                    <h2><?php echo $totalComments; ?></h2>
                </div>

                <div class="card">
                    <h3>Pending Comments</h3>
                    <h2><?php echo $pendingComments; ?></h2>
                </div>
                <div class="card">
    <h3>Notice Views</h3>
    <h2><?php echo $totalViews; ?></h2>
</div>

<div class="card">
    <h3>Active Users</h3>
    <h2><?php echo $activeUsers; ?></h2>
</div>

            </div>

        </section>

        <!-- RECENT COMMENTS -->
        <section class="recent-comments">

            <h2>Recent Comments</h2>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Notice</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($recentComments as $row): ?>

                        <tr>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['content']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>

            </div>

        </section>

    </main>

</div>

<script src="../assets/js/main.js"></script>
<script>
function toggleAnalytics() {
    const content = document.getElementById('analytics-content');
    const arrow = document.getElementById('analytics-arrow');

    if (content.style.display === 'none') {
        content.style.display = 'block';
        arrow.textContent = '▲';
    } else {
        content.style.display = 'none';
        arrow.textContent = '▼';
    }
}
</script>
</body>
</html>
