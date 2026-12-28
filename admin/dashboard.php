<?php
require_once "auth.php";

$totalUsers = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc()['total'];

$totalNotices = $conn->query(
    "SELECT COUNT(*) AS total FROM notices"
)->fetch_assoc()['total'];

$totalComments = $conn->query(
    "SELECT COUNT(*) AS total FROM comments"
)->fetch_assoc()['total'];

$pendingComments = $conn->query(
    "SELECT COUNT(*) AS total
     FROM comments WHERE status = 'pending'"
)->fetch_assoc()['total'];

$recentComments = $conn->query(
    "SELECT c.comment_id, c.content, c.status, c.created_at,
            u.username, n.title
     FROM comments c
     JOIN users u ON c.user_id = u.user_id
     JOIN notices n ON c.notice_id = n.notice_id
     ORDER BY c.created_at DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>CNBS Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage-notices.php">Manage Notices</a>
    <a href="manage-users.php">Manage Users</a>
    <a href="manage-comments.php">Manage Comments</a>
    <a href="notices.php">View Notice Board</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($admin['username']); ?>!</p>

    <div class="cards">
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
    </div>

    <h2>Recent Comments</h2>

    <table>
        <tr>
            <th>Username</th>
            <th>Notice</th>
            <th>Comment</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while ($row = $recentComments->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['content']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
