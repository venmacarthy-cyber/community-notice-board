
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

requireRole(['admin']);

// Create a CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';

// Handle administrator actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        die('Invalid security token. Please refresh the page.');
    }

    $action = $_POST['action'] ?? '';
    $commentId = (int) ($_POST['comment_id'] ?? 0);

    if ($commentId > 0) {

        if ($action === 'approve') {

            $stmt = $pdo->prepare(
                "UPDATE comments
                 SET status = 'approved'
                 WHERE comment_id = ?"
            );

            $stmt->execute([$commentId]);

            $message = 'Comment approved successfully.';

        } elseif ($action === 'delete') {

            $stmt = $pdo->prepare(
                "DELETE FROM comments
                 WHERE comment_id = ?"
            );

            $stmt->execute([$commentId]);

            $message = 'Comment deleted successfully.';
        }
    }
}

// Retrieve all comments
$stmt = $pdo->query(
    "SELECT
        c.comment_id,
        c.content,
        c.status,
        c.created_at,
        u.username,
        n.title
     FROM comments c
     JOIN users u ON c.user_id = u.user_id
     JOIN notices n ON c.notice_id = n.notice_id
     ORDER BY c.created_at DESC"
);

$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CNBS - Manage Comments</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <img src="../assets/images/cnbs-logo.jpeg"
             alt="CNBS Logo"
             class="sidebar-logo">

        <div class="user-info">
            <i class="fa-regular fa-user"></i>

            <span>
                <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
            </span>
        </div>

       <nav>
    <a href="dashboard.php">Admin Portal</a>

    <a href="manage-notices.php">Manage Notices</a>

    <a href="manage-categories.php">Manage Categories</a>

    <a href="manage-users.php">Manage Users</a>

    <a href="comments.php">Manage Comments</a>

    <a href="backup-restore.php">Database Backup & Restore</a>
</nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">

            <button class="menu-btn" type="button"
                    aria-label="Toggle sidebar">
                ☰
            </button>

            <h1>Manage Comments</h1>

        </header>

        <section class="comments-management">

            <h2>All Comments</h2>

            <?php if ($message !== ''): ?>

                <p class="success-message">
                    <?= htmlspecialchars($message) ?>
                </p>

            <?php endif; ?>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Notice</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($comments)): ?>

                        <tr>
                            <td colspan="6">No comments found.</td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($comments as $row): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row['username']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['title']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['content']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['status']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['created_at']) ?>
                                </td>

                                <td>

                                    <?php if ($row['status'] === 'pending'): ?>

                                        <form method="POST" style="display:inline;">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                            <input type="hidden"
                                                   name="comment_id"
                                                   value="<?= (int) $row['comment_id'] ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="approve">

                                            <button type="submit">
                                                Approve
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                    <form method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Delete this comment?');">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                        <input type="hidden"
                                               name="comment_id"
                                               value="<?= (int) $row['comment_id'] ?>">

                                        <input type="hidden"
                                               name="action"
                                               value="delete">

                                        <button type="submit">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<script src="../assets/js/main.js"></script>

</body>
</html>
