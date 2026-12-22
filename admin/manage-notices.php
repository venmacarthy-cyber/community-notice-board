<?php
require_once "auth.php";

$error = "";

// Add notice
if (isset($_POST['add_notice'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $priority = $_POST['priority'] ?? 'Medium';
    $user_id = (int) $_SESSION['user_id'];

    $validPriorities = ['High', 'Medium', 'Low'];

    $categoryStmt = $conn->prepare(
        "SELECT category_id FROM categories WHERE category_id = ?"
    );
    $categoryStmt->bind_param("i", $category_id);
    $categoryStmt->execute();
    $categoryExists = $categoryStmt->get_result()->fetch_assoc();

    if (
        $title === '' ||
        $content === '' ||
        strlen($title) > 150 ||
        !in_array($priority, $validPriorities, true) ||
        !$categoryExists
    ) {
        $error = "Please enter valid notice information.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO notices
             (title, content, category_id, priority, user_id)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssisi",
            $title,
            $content,
            $category_id,
            $priority,
            $user_id
        );

        $stmt->execute();

        header("Location: manage-notices.php");
        exit();
    }
}

// Delete notice
if (isset($_POST['delete_notice'])) {
    $notice_id = (int) ($_POST['notice_id'] ?? 0);

    if ($notice_id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM notices WHERE notice_id = ?"
        );

        $stmt->bind_param("i", $notice_id);
        $stmt->execute();
    }

    header("Location: manage-notices.php");
    exit();
}

// Get categories
$categories = $conn->query(
    "SELECT category_id, name FROM categories ORDER BY name"
);

// Get notices
$notices = $conn->query(
    "SELECT n.notice_id, n.title, n.content, n.priority,
            n.created_at, c.name AS category
     FROM notices n
     JOIN categories c ON n.category_id = c.category_id
     ORDER BY n.created_at DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Notices</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>CNBS Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage-notices.php">Manage Notices</a>
    <a href="manage-users.php">Manage Users</a>
    <a href="manage-comments.php">Manage Comments</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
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
