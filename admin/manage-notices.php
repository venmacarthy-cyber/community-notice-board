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

    $categoryExists = $categoryStmt->fetch(PDO::FETCH_assoc);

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
    <link rel="stylesheet" href="../assests/css/responsive.css">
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
        <a href="../index.php">Home</a>
        <a href="../user/my-notices.php">My Notices</a>
        <a href="../user/bookmarks.php">Bookmarks</a>

        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="../admin/dashboard.php">Admin Portal</a>
        <?php endif; ?>
    </nav>

</aside>

<div class="main-content">
    <button class="menu-btn" type="button"
        aria-label="Toggle sidebar"
        aria-expanded="true">
    ☰
</button><p style="color: red; font-size: 24px;">MAIN CONTENT TEST</p>
    
    <h1>Manage Notices</h1>

    <h2>Add New Notice</h2>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" class="form-box">
        <label>Notice Title</label>
        <input type="text" name="title" maxlength="150" required>

        <label>Content</label>
        <textarea name="content" rows="5" required></textarea>

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php while ($category = $categories->fetch_assoc()): ?>
                <option value="<?php echo $category['category_id']; ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Priority</label>
        <select name="priority">
            <option value="High">High</option>
            <option value="Medium" selected>Medium</option>
            <option value="Low">Low</option>
        </select>

        <button type="submit" name="add_notice">Add Notice</button>
    </form>

    <h2>Existing Notices</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Priority</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $notices->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['notice_id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td><?php echo htmlspecialchars($row['priority']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td>
                <a href="comments.php?notice_id=<?php echo $row['notice_id']; ?>">
                    View Comments
                </a>

                <form method="POST" class="inline-form"
                      onsubmit="return confirm('Delete this notice?');">
                    <input type="hidden" name="notice_id"
                           value="<?php echo $row['notice_id']; ?>">
                    <button type="submit" name="delete_notice">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
