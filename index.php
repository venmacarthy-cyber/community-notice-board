<?php
/* ============================================================================
 * READ (INITIAL LOAD) - Session, Auth Flags, CSRF Token & Notices Query
 * ============================================================================ */
require_once 'includes/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Temporary local test session for admin_master (user_id = 1, role = 'admin')
// Remove these two lines once login.php sets $_SESSION['user_id'] and $_SESSION['role']
$_SESSION['user_id'] = $_SESSION['user_id'] ?? 1;
$_SESSION['role'] = $_SESSION['role'] ?? 'admin';

$isLoggedIn = !empty($_SESSION['user_id']);
$isAdmin = $isLoggedIn && (($_SESSION['role'] ?? '') === 'admin');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$sql = "SELECT notice_id, title, content, priority, created_at FROM notices ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Community Notice Board</title>
</head>
<body>
    <?php
    /* ========================================================================
     * FORM SUBMISSION HANDLER (DELETE / UPDATE / CREATE)
     * Checks admin permission and CSRF token via POST before running SQL.
     * ======================================================================== */
    $message = '';

    if (!$isAdmin && ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['delete_id']))) {
        $message = 'Administrator access is required to create, update, or delete notices.';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($isAdmin) {
            $submittedToken = $_POST['csrf_token'] ?? '';
            $sessionToken = $_SESSION['csrf_token'] ?? '';

            if (!is_string($submittedToken) || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
                $message = 'Invalid security token. Please refresh the page and try again.';
            } else {
                // DELETE: Removes a notice by its notice_id when the Delete button is clicked
                if (isset($_POST['delete_id'])) {
                    $deleteId = (int) $_POST['delete_id'];

                    if ($deleteId > 0) {
                        $stmt = $conn->prepare("DELETE FROM notices WHERE notice_id = ?");
                        $stmt->bind_param("i", $deleteId);

                        if ($stmt->execute()) {
                            header("Location: index.php");
                            exit;
                        } else {
                            $message = 'Could not delete notice: ' . htmlspecialchars($stmt->error);
                        }
                        $stmt->close();
                    }

                // UPDATE: Saves edits to an existing notice using its hidden update_id
                } elseif (isset($_POST['update_id'])) {
                    $updateId = (int) $_POST['update_id'];
                    $title = trim($_POST['title'] ?? '');
                    $priority = $_POST['priority'] ?? 'Medium';
                    $content = trim($_POST['content'] ?? '');

                    // Restrict priority to allowed enum values
                    $allowedPriorities = ['High', 'Medium', 'Low'];
                    if (!in_array($priority, $allowedPriorities, true)) {
                        $priority = 'Medium';
                    }

                    if ($updateId <= 0 || $title === '' || $content === '') {
                        $message = 'Please fill in both a title and content.';
                    } else {
                        $stmt = $conn->prepare("UPDATE notices SET title = ?, content = ?, priority = ? WHERE notice_id = ?");
                        $stmt->bind_param("sssi", $title, $content, $priority, $updateId);

                        if ($stmt->execute()) {
                            header("Location: index.php");
                            exit;
                        } else {
                            $message = 'Could not update notice: ' . htmlspecialchars($stmt->error);
                        }
                        $stmt->close();
                    }

                // CREATE: Inserts a brand-new notice into the notices table
                } else {
                    $title = trim($_POST['title'] ?? '');
                    $priority = $_POST['priority'] ?? 'Medium';
                    $content = trim($_POST['content'] ?? '');

                    // Restrict priority to allowed enum values
                    $allowedPriorities = ['High', 'Medium', 'Low'];
                    if (!in_array($priority, $allowedPriorities, true)) {
                        $priority = 'Medium';
                    }

                    if ($title === '' || $content === '') {
                        $message = 'Please fill in both a title and content.';
                    } else {
                        $category_id = 4; // 'General' (valid category_id = 4 from categories table)
                        $userid = (int) ($_SESSION['user_id'] ?? 1);

                        $stmt = $conn->prepare("INSERT INTO notices (title, content, category_id, priority, user_id) VALUES (?, ?, ?, ?, ?)");
                        $stmt->bind_param("ssisi", $title, $content, $category_id, $priority, $userid);

                        if ($stmt->execute()) {
                            header("Location: index.php");
                            exit;
                        } else {
                            $message = 'Could not save notice: ' . htmlspecialchars($stmt->error);
                        }
                        $stmt->close();
                    }
                }
            }
        }
    }

    /* ========================================================================
     * LOAD NOTICE FOR EDITING (UPDATE FORM PREFILL)
     * Fetches a single notice when ?edit_id=... is in the URL so the form fills in.
     * ======================================================================== */
    $editingNotice = null;
    if (isset($_GET['edit_id'])) {
        $editId = (int) $_GET['edit_id'];
        if ($editId > 0) {
            $stmt = $conn->prepare("SELECT notice_id, title, content, priority FROM notices WHERE notice_id = ?");
            $stmt->bind_param("i", $editId);
            $stmt->execute();
            $res = $stmt->get_result();
            $editingNotice = $res->fetch_assoc();
            $stmt->close();
        }
    }

    /* ========================================================================
     * REFRESH NOTICES LIST (READ)
     * Re-queries notices so the page displays the latest database records.
     * ======================================================================== */
    $sql = "SELECT notice_id, title, content, priority, created_at FROM notices ORDER BY created_at DESC";
    $result = $conn->query($sql);
    ?>
    <h1>Community Notices</h1>

    <!-- Feedback / Error Message Area -->
    <?php if ($message !== ''): ?>
        <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <!-- CREATE / UPDATE FORM: Handles both publishing a new notice and saving edits -->
    <form method="POST" action="index.php" style="margin-bottom: 24px; padding: 12px; border: 1px solid #ddd;">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        <?php if ($editingNotice): ?>
            <input type="hidden" name="update_id" value="<?php echo (int) $editingNotice['notice_id']; ?>">
        <?php endif; ?>
        <h3><?php echo $editingNotice ? 'Edit Notice' : 'Post a New Notice'; ?></h3>
        <p>
            <label>Title:</label><br>
            <input type="text" name="title" value="<?php echo htmlspecialchars($editingNotice['title'] ?? ''); ?>" required style="width: 100%; max-width: 400px;">
        </p>
        <p>
            <label>Priority:</label><br>
            <?php $currentPriority = $editingNotice['priority'] ?? 'Medium'; ?>
            <select name="priority">
                <option value="Low" <?php echo $currentPriority === 'Low' ? 'selected' : ''; ?>>Low</option>
                <option value="Medium" <?php echo $currentPriority === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                <option value="High" <?php echo $currentPriority === 'High' ? 'selected' : ''; ?>>High</option>
            </select>
        </p>
        <p>
            <label>Content:</label><br>
            <textarea name="content" rows="4" required style="width: 100%; max-width: 400px;"><?php echo htmlspecialchars($editingNotice['content'] ?? ''); ?></textarea>
        </p>
        <button type="submit"><?php echo $editingNotice ? 'Save Changes' : 'Publish Notice'; ?></button>
        <?php if ($editingNotice): ?>
            <a href="index.php" style="margin-left: 10px;">Cancel</a>
        <?php endif; ?>
    </form>

    <!-- READ & ACTION CONTROLS: Loops through notices and provides Edit / Delete actions -->
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 12px;">
                <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                <p><strong>Priority:</strong> <?php echo htmlspecialchars($row['priority']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                <small>Posted: <?php echo htmlspecialchars($row['created_at']); ?></small>

                <div style="margin-top: 8px; display: flex; gap: 10px; align-items: center;">
                    <!-- Edit link: reloads page with ?edit_id= so the form above loads this notice -->
                    <a href="index.php?edit_id=<?php echo (int) $row['notice_id']; ?>">Edit</a>

                    <!-- Delete form: sends notice_id via POST to remove this notice -->
                    <form method="POST" action="index.php" style="margin: 0;" onsubmit="return confirm('Delete this notice?');">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="delete_id" value="<?php echo (int) $row['notice_id']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No notices found yet.</p>
    <?php endif; ?>
</body>
</html> 