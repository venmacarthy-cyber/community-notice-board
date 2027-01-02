<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . '/../includes/database.php';
requireRole(['community_manager', 'admin']);

$error = "";

// Add notice
if (isset($_POST['add_notice'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $priority = $_POST['priority'] ?? 'Medium';
    $user_id = (int) $_SESSION['user_id'];

    $validPriorities = ['High', 'Medium', 'Low'];

    $categoryStmt = $pdo->prepare(
        "SELECT category_id FROM categories WHERE category_id = ?"
    );
   
    $categoryStmt->execute([$category_id]);

    $categoryExists = $categoryStmt->fetch(PDO::FETCH_ASSOC);

    if (
        $title === '' ||
        $content === '' ||
        strlen($title) > 150 ||
        !in_array($priority, $validPriorities, true) ||
        !$categoryExists
    ) {
        $error = "Please enter valid notice information.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO notices
             (title, content, category_id, priority, user_id)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $title,
            $content,
            $category_id,
            $priority,
            $user_id
        ]);


        header("Location: manage-notices.php");
        exit();
    }
}

// Delete notice
if (isset($_POST['delete_notice'])) {
    $notice_id = (int) ($_POST['notice_id'] ?? 0);

    if ($notice_id > 0) {
        $stmt = $pdo->prepare(
            "DELETE FROM notices WHERE notice_id = ?"
        );

        $stmt->execute([$notice_id]);
    }

    header("Location: manage-notices.php");
    exit();
}

// Get categories
$categories = $pdo->query(
    "SELECT category_id, name FROM categories ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

// Get notices
$notices = $pdo->query(
    "SELECT n.notice_id, n.title, n.content, n.priority,
            n.created_at, c.name AS category
     FROM notices n
     JOIN categories c ON n.category_id = c.category_id
     ORDER BY n.created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Notices</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
<div class="admin-layout">
<aside class="sidebar">

    <img src="../assets/images/cnbs-logo.jpeg"
     alt="CNBS Logo"
     class="sidebar-logo">

    <div class="user-info">
        <a href="../user/profile.php" class="user-profile-link">
            <i class="fa-regular fa-user"></i>
            <span>
                <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
            </span>
        </a>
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

<div class="main-content manage-notices">
    <div class="page-header">
    <button class="menu-btn" type="button"
        aria-label="Toggle sidebar"
        aria-expanded="true">
        ☰
    </button>

    <h1>Manage Notices</h1>
</div>
<div class="notice-filter">
    <a href="manage-notices.php?filter=Approved"
       class="filter-btn">
        Approved
    </a>

    <a href="manage-notices.php?filter=Archived"
       class="filter-btn">
        Archived
    </a>

    <a href="manage-notices.php"
       class="filter-btn">
        All Notices
    </a>
</div>


    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>


  <table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Priority</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($notices as $row): ?>
    <tr>
        <td><?php echo $row['notice_id']; ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['category']); ?></td>
        <td><?php echo htmlspecialchars($row['priority']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
     <td class="action-buttons">

    <button type="button" class="approve-btn">
        Approve
    </button>

    <button type="button" class="archive-btn">
        Archive
    </button>

    <form method="POST" class="inline-form"
          onsubmit="return confirm('Delete this notice?');">

        <input type="hidden" name="notice_id"
               value="<?php echo $row['notice_id']; ?>">

        <button type="submit" name="delete_notice"
                class="delete-btn">
            Delete
        </button>
    </form>

    <a href="comments.php?notice_id=<?php echo $row['notice_id']; ?>"
       class="view-comments-btn">
        View Comments
    </a>

</td>
    </tr>
    <?php endforeach; ?>
</table>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuBtn = document.querySelector('.menu-btn');
    const adminLayout = document.querySelector('.admin-layout');

    if (menuBtn && adminLayout) {

        menuBtn.addEventListener('click', function () {

            adminLayout.classList.toggle('sidebar-collapsed');

            const isCollapsed =
                adminLayout.classList.contains('sidebar-collapsed');

            menuBtn.setAttribute('aria-expanded', !isCollapsed);
        });

    }

});
</script>
</body>
</html>
