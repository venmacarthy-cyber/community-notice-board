<?php
require_once "auth.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int) ($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if (
        $user_id > 0 &&
        $user_id !== (int) $_SESSION['user_id'] &&
        in_array($action, ['activate', 'deactivate'], true)
    ) {
        $status = $action === 'activate' ? 'active' : 'inactive';

        $stmt = $conn->prepare(
            "UPDATE users
             SET status = ?
             WHERE user_id = ? AND role = 'resident'"
        );

        $stmt->bind_param("si", $status, $user_id);
        $stmt->execute();
    }

    header("Location: manage-users.php");
    exit();
}

$users = $conn->query(
    "SELECT user_id, username, email, role, status, created_at
     FROM users ORDER BY user_id ASC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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
    <h1>Manage Users</h1>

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

        <?php while ($row = $users->fetch_assoc()): ?>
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
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
