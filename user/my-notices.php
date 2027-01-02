<?php
require_once '../includes/auth.php';
require_once '../includes/database.php';

checkLogin();

// Only Community Managers and Admins can access My Notices
requireRole(['community_manager', 'admin']);

$userId = (int) $_SESSION['user_id'];

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$error = '';

// Load categories
$categoryStmt = $pdo->query(
    "SELECT category_id, name FROM categories ORDER BY category_id ASC"
);
$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

// Handle publishing, updating and deleting
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('Invalid security token. Please refresh the page and try again.');
    }

    $action = $_POST['action'] ?? '';

    try {

        // Publish a new notice
        if ($action === 'publish') {

            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $categoryId = (int) ($_POST['category_id'] ?? 0);

            if ($title === '' || $content === '') {
                $error = 'Please enter both the title and content.';
            } elseif (strlen($title) > 150) {
                $error = 'The title cannot exceed 150 characters.';
            } else {

                $validCategory = false;

                foreach ($categories as $category) {
                    if ((int) $category['category_id'] === $categoryId) {
                        $validCategory = true;
                        break;
                    }
                }

                if (!$validCategory) {
                    $error = 'Please select a valid category.';
                } else {
                    $stmt = $pdo->prepare(
                        "INSERT INTO notices
                        (title, content, category_id, priority, user_id, expiry_date)
                        VALUES
                        (:title, :content, :category_id, 'Medium', :user_id, NULL)"
                    );

                    $stmt->execute([
                        'title' => $title,
                        'content' => $content,
                        'category_id' => $categoryId,
                        'user_id' => $userId
                    ]);

                    header('Location: my-notices.php');
                    exit;
                }
            }
        }

        // Update an existing notice
        elseif ($action === 'update') {

            $noticeId = (int) ($_POST['notice_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $categoryId = (int) ($_POST['category_id'] ?? 0);

            if ($title === '' || $content === '') {
                $error = 'Please enter both the title and content.';
            } elseif (strlen($title) > 150) {
                $error = 'The title cannot exceed 150 characters.';
            } else {

                $validCategory = false;

                foreach ($categories as $category) {
                    if ((int) $category['category_id'] === $categoryId) {
                        $validCategory = true;
                        break;
                    }
                }

                if (!$validCategory) {
                    $error = 'Please select a valid category.';
                } else {
                    $stmt = $pdo->prepare(
                        "UPDATE notices
                         SET title = :title,
                             content = :content,
                             category_id = :category_id
                         WHERE notice_id = :notice_id
                         AND user_id = :user_id"
                    );

                    $stmt->execute([
                        'title' => $title,
                        'content' => $content,
                        'category_id' => $categoryId,
                        'notice_id' => $noticeId,
                        'user_id' => $userId
                    ]);

                    header('Location: my-notices.php');
                    exit;
                }
            }
        }

        // Delete a notice
        elseif ($action === 'delete') {

            $noticeId = (int) ($_POST['notice_id'] ?? 0);

            $stmt = $pdo->prepare(
                "DELETE FROM notices
                 WHERE notice_id = :notice_id
                 AND user_id = :user_id"
            );

            $stmt->execute([
                'notice_id' => $noticeId,
                'user_id' => $userId
            ]);

            header('Location: my-notices.php');
            exit;
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'Something went wrong while saving your notice. Please try again.';
    }
}

// Load notice selected for editing
$editNotice = null;

if (isset($_GET['edit_id'])) {

    $editId = (int) $_GET['edit_id'];

    $stmt = $pdo->prepare(
        "SELECT * FROM notices
         WHERE notice_id = :notice_id
         AND user_id = :user_id"
    );

    $stmt->execute([
        'notice_id' => $editId,
        'user_id' => $userId
    ]);

    $editNotice = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Retrieve all notices belonging to this user
$sql = "SELECT n.*, c.name AS category_name
        FROM notices n
        LEFT JOIN categories c
        ON n.category_id = c.category_id
        WHERE n.user_id = :user_id
        ORDER BY n.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['user_id' => $userId]);
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CNBS - My Notices</title>

<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.my-notices {
    padding: 25px;
    width: 100%;
}

.my-notices h2 {
    margin-bottom: 25px;
}

.notice-form {
    max-width: 750px;
    margin: 0 auto 40px;
}

.notice-form label {
    display: block;
    margin: 15px 0 7px;
    font-weight: 600;
}

.notice-form input,
.notice-form textarea,
.notice-form select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 7px;
    font: inherit;
    box-sizing: border-box;
}

.notice-form textarea {
    min-height: 150px;
    resize: vertical;
}

.publish-btn {
    display: block;
    width: 100%;
    margin-top: 20px;
    padding: 13px;
    border: none;
    border-radius: 7px;
    background: #263f70;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.cancel-edit {
    display: inline-block;
    margin-top: 12px;
    color: #263f70;
}

.notices-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.notices-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.notices-table th {
    background: #263f70;
    color: white;
    padding: 13px;
    text-align: left;
}

.notices-table td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
}

.notice-status {
    color: #287a45;
    font-weight: 600;
}

.notice-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.notice-actions a,
.notice-actions button {
    padding: 7px 12px;
    border-radius: 5px;
    border: 1px solid #ccc;
    text-decoration: none;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
}

.notice-actions a {
    color: #263f70;
    background: white;
}

.notice-actions button {
    background: #dc3545;
    color: white;
    border: none;
}

.notice-error {
    color: #b42318;
    margin-bottom: 15px;
}

@media (max-width: 700px) {
    .my-notices {
        padding: 15px;
    }

    .notices-table {
        min-width: 600px;
    }
}
</style>
</head>

<body>

<div class="dashboard">

<aside class="sidebar">

   <img src="../assets/images/cnbs-logo.jpeg"
     alt="CNBS Logo"
     class="sidebar-logo">

    <div class="user-info">
        <a href="profile.php" class="user-profile-link">
            <i class="fa-regular fa-user"></i>
            <span>
                <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
            </span>
        </a>
    </div>

    <nav>
        <a href="../index.php">Home</a>
        <a href="my-notices.php"
   class="<?= basename($_SERVER['PHP_SELF']) === 'my-notices.php' ? 'active' : '' ?>">
   My Notices
</a>
        <a href="bookmarks.php">Bookmarks</a>

        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="../admin/dashboard.php">Admin Portal</a>
        <?php endif; ?>
    </nav>

</aside>

<main class="main-content">

    <header class="topbar">
        <button class="menu-btn" type="button"
        aria-label="Toggle navigation">☰</button>
    </header>

    <section class="my-notices">

        <h2>My Notices</h2>

        <?php if ($error !== ''): ?>
            <p class="notice-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <!-- Notice creation and editing form -->
        <form class="notice-form" method="POST" action="my-notices.php">

            <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <input type="hidden" name="action"
            value="<?= $editNotice ? 'update' : 'publish' ?>">

            <?php if ($editNotice): ?>
                <input type="hidden" name="notice_id"
                value="<?= (int) $editNotice['notice_id'] ?>">
            <?php endif; ?>

            <label for="title">Title</label>

            <input
                type="text"
                id="title"
                name="title"
                maxlength="150"
                placeholder="Enter notice title"
                required
                value="<?= htmlspecialchars(
                    $editNotice['title'] ?? ''
                ) ?>"
            >

            <label for="category_id">Category</label>

            <select id="category_id" name="category_id" required>

                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int) $category['category_id'] ?>"
                        <?= (
                            isset($editNotice['category_id']) &&
                            (int) $editNotice['category_id'] ===
                            (int) $category['category_id']
                        ) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label for="content">Content</label>

            <textarea
                id="content"
                name="content"
                placeholder="Enter notice content"
                required
            ><?= htmlspecialchars($editNotice['content'] ?? '') ?></textarea>

            <button type="submit" class="publish-btn">
                <?= $editNotice ? 'Update Notice' : 'Publish' ?>
            </button>

            <?php if ($editNotice): ?>
                <a href="my-notices.php" class="cancel-edit">
                    Cancel Editing
                </a>
            <?php endif; ?>

        </form>

        <!-- Existing notices table -->
        <h2>My Notices</h2>

        <div class="notices-table-wrapper">

            <table class="notices-table">

                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($notices)): ?>

                    <?php foreach ($notices as $row): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($row['title']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    date('d M Y', strtotime($row['created_at']))
                                ) ?>
                            </td>

                            <td>
                                <span class="notice-status">Published</span>
                            </td>

                            <td>

                                <div class="notice-actions">

                                    <a href="my-notices.php?edit_id=<?= (int) $row['notice_id'] ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                    action="my-notices.php"
                                    onsubmit="return confirm('Are you sure you want to delete this notice?');">

                                        <input type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                        <input type="hidden"
                                        name="action"
                                        value="delete">

                                        <input type="hidden"
                                        name="notice_id"
                                        value="<?= (int) $row['notice_id'] ?>">

                                        <button type="submit">
                                            Remove
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">You have not published any notices yet.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>
</div>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/ajax.js"></script>

</body>
</html>
