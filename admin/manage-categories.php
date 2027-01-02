<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

checkLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['delete_category'])) {

    $categoryId = (int)($_POST['category_id'] ?? 0);

    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM notices WHERE category_id = ?"
    );
    $check->execute([$categoryId]);

    if ($check->fetchColumn() > 0) {
        $_SESSION['category_message'] =
            'Cannot delete this category because notices are using it.';
    } else {
        $delete = $pdo->prepare(
            "DELETE FROM categories WHERE category_id = ?"
        );
        $delete->execute([$categoryId]);

        $_SESSION['category_message'] = 'Category deleted successfully.';
    }

    header('Location: manage-categories.php');
    exit;
}

// Only administrators can access this page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}
// Add a new category
$message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $color_code = trim($_POST['color_code'] ?? '');

    if ($name === '') {
        $message = 'Category name is required.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO categories (name, description, color_code)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$name, $description, $color_code]);

        $message = 'Category added successfully!';
    }
}
// Delete a category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_category'])) {

    $category_id = (int)($_POST['category_id'] ?? 0);

    // Check whether notices use this category
    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM notices WHERE category_id = ?"
    );
    $check->execute([$category_id]);

    if ($check->fetchColumn() > 0) {
        $message = 'Cannot delete this category because notices are using it.';
    } else {
        $delete = $pdo->prepare(
            "DELETE FROM categories WHERE category_id = ?"
        );
        $delete->execute([$category_id]);

        $message = 'Category deleted successfully!';
    }
}
// Get category selected for editing
$editCategory = null;

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];

    $stmt = $pdo->prepare(
        "SELECT category_id, name, description, color_code
         FROM categories
         WHERE category_id = ?"
    );

    $stmt->execute([$editId]);
    $editCategory = $stmt->fetch(PDO::FETCH_ASSOC);
}
// Retrieve all categories
$stmt = $pdo->query(
    "SELECT category_id, name, description, color_code
     FROM categories
     ORDER BY name ASC"
);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Update category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category'])) {
    $categoryId = (int) $_POST['category_id'];
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $colorCode = trim($_POST['color_code'] ?? '');

    if ($name !== '') {
        $stmt = $pdo->prepare(
            "UPDATE categories
             SET name = ?, description = ?, color_code = ?
             WHERE category_id = ?"
        );

        $stmt->execute([$name, $description, $colorCode, $categoryId]);

        header('Location: manage-categories.php');
        exit;
    }
}

// Only administrators can access this page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
    <link rel="stylesheet" href="../assets/css/style.css">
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
   </aside>

<div class="main-content manage-categories">

   <div class="page-heading">

    <button class="menu-btn" type="button"
        aria-label="Toggle sidebar"
        aria-expanded="true">
        ☰
    </button>

    <h1>Manage Categories</h1>

</div>
    

    <?php if ($editCategory): ?>
    <div class="card">
        <h2>Edit Category</h2>

        <form method="POST" action="manage-categories.php">
            <input type="hidden" name="category_id"
                   value="<?= (int)$editCategory['category_id'] ?>">

            <label>Category Name</label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($editCategory['name']) ?>"
                   required>

            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($editCategory['description'] ?? '') ?></textarea>

            <label>Colour Code</label>
            <input type="text" name="color_code"
                   value="<?= htmlspecialchars($editCategory['color_code'] ?? '') ?>">

            <button type="submit" name="update_category">
                Update Category
            </button>

            <a href="manage-categories.php">Cancel</a>
        </form>
    </div>
<?php endif; ?>
<div class="card">
    <h2>Add New Category</h2>

    <form method="POST">
        <label>Category Name</label>
        <input type="text" name="name" required>

        <label>Description</label>
        <input type="text" name="description">

        <label>Colour Code</label>
        <input type="text" name="color_code" placeholder="#000000">

        <button type="submit" class="add-category-btn">
            Add Category
        </button>
    </form>

    <p><?= htmlspecialchars($message) ?></p>
</div>
<div class="main-content">
   

    <div class="card">
        <h2>All Categories</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Colour Code</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($category['category_id']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($category['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($category['description'] ?? '') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($category['color_code'] ?? '') ?>
                            </td>
                            <td>
                                <a href="manage-categories.php?edit=<?= (int)$category['category_id'] ?>">Edit</a>
                                <form method="POST"
      action="manage-categories.php"
      onsubmit="return confirm('Are you sure you want to delete this category?');">

    <input type="hidden" name="delete_category" value="1">

    <input type="hidden" name="category_id"
           value="<?= (int)$category['category_id'] ?>">

    <button type="submit">Delete</button>
</form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No categories found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuBtn = document.querySelector('.menu-btn');
    const sidebar = document.querySelector('.sidebar');

    if (menuBtn && sidebar) {

        menuBtn.addEventListener('click', function () {

            sidebar.classList.toggle('sidebar-hidden');

            const isHidden = sidebar.classList.contains('sidebar-hidden');

            menuBtn.setAttribute('aria-expanded', !isHidden);

        });

    }

});
</script>

</body>
</html>