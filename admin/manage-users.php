<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

checkLogin();
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int) ($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if (
        $user_id > 0 &&
        $user_id !== (int) $_SESSION['user_id'] &&
        in_array($action, ['activate', 'deactivate'], true)
    ) {
        $status = $action === 'activate' ? 'active' : 'inactive';

        $stmt = $pdo->prepare(
            "UPDATE users
             SET status = ?
             WHERE user_id = ? AND role = 'resident'"
        );

        $stmt->execute([$status, $user_id]);
    }

    header("Location: manage-users.php");
    exit();
}

$users = $pdo->query(
    "SELECT user_id, username, email, role, status, created_at
     FROM users ORDER BY user_id ASC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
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
<div class="main-content">
    <button class="menu-btn" type="button"
        aria-label="Toggle sidebar"
        aria-expanded="true">
    ☰
</button><h1>Manage Users</h1>

    <table>
        <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Registered</th>
            <th>Action</th>
        </tr>

        <?php foreach ($users as $row): ?>
        <tr>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['role']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td>
                <?php if ($row['role'] === 'resident'): ?>
                    <form method="POST">
                        <input type="hidden" name="user_id"
                               value="<?php echo $row['user_id']; ?>">

                        <?php if ($row['status'] === 'active'): ?>
                            <button name="action" value="deactivate">
                                Deactivate
                            </button>
                        <?php else: ?>
                            <button name="action" value="activate">
                                Activate
                            </button>
                        <?php endif; ?>
                    </form>
                <?php else: ?>
                    Protected
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
