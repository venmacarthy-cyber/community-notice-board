
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

checkLogin();
requireRole(['admin']);
// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
// ADD USER
if (($_POST['action'] ?? '') === 'add_user') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        die('Invalid request. Please refresh the page.');
    }

    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $role = $_POST['role'] ?? '';

    $allowedRoles = [
        'admin',
        'resident',
        'community_manager'
    ];

    if ($username === '' || $email === '') {
        die('Username and email are required.');

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Please enter a valid email address.');

    } elseif (strlen($password) < 8) {
        die('Password must be at least 8 characters.');

    } elseif ($password !== $confirmPassword) {
        die('Passwords do not match.');

    } elseif (!in_array($role, $allowedRoles, true)) {
        die('Invalid user role.');

    } else {

        $check = $pdo->prepare(
            "SELECT user_id FROM users
             WHERE email = ? OR username = ?
             LIMIT 1"
        );

        $check->execute([$email, $username]);

        if ($check->fetch()) {
            die('Username or email already exists.');
        }

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $pdo->prepare(
            "INSERT INTO users
             (username, email, password, role, status)
             VALUES (?, ?, ?, ?, 'active')"
        );

        $stmt->execute([
            $username,
            $email,
            $hashedPassword,
            $role
        ]);

        header("Location: manage-users.php");
        exit();
    }
}
// Handle user updates and activate/deactivate
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $user_id = (int) ($_POST['user_id'] ?? 0);

    if ($action === 'update_user' && $user_id > 0) {

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? '';
        $status = $_POST['status'] ?? '';

        $allowedRoles = ['admin', 'resident', 'community_manager'];
        $allowedStatuses = ['active', 'inactive'];

        if (
            $username !== '' &&
            filter_var($email, FILTER_VALIDATE_EMAIL) &&
            in_array($role, $allowedRoles, true) &&
            in_array($status, $allowedStatuses, true)
        ) {

            // Prevent changing your own administrator privileges
            if ($user_id === (int) $_SESSION['user_id']) {

                $stmt = $pdo->prepare(
                    "UPDATE users
                     SET username = ?, email = ?
                     WHERE user_id = ?"
                );

                $stmt->execute([$username, $email, $user_id]);

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE users
                     SET username = ?, email = ?, role = ?, status = ?
                     WHERE user_id = ?"
                );

                $stmt->execute([
                    $username,
                    $email,
                    $role,
                    $status,
                    $user_id
                ]);
            }

        } else {
            die("Please enter valid user information.");
        }

    } elseif (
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
// Fetch all users
$users = $pdo->query(
    "SELECT user_id, username, email, role, status, created_at
     FROM users
     ORDER BY user_id ASC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CNBS - Manage Users</title>

<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/responsive.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* PAGE */

.users-main {
    flex: 1;
    min-width: 0;
    padding: 30px;
    background: #fff;
    box-sizing: border-box;
}

.users-heading {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.users-heading h1 {
    font-size: 27px;
    color: #263b60;
    margin: 0;
}

/* FILTERS */

.users-filters {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #ddd;
}

.users-filters select {
    padding: 10px 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background: white;
    color: #444;
    cursor: pointer;
}

/* TABLE CONTAINER */

.users-table-container {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #ddd;
    border-radius: 10px;
    background: white;
}

/* SEARCH AND BUTTON */

.users-table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-bottom: 1px solid #ddd;
}

.users-search {
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 9px 12px;
    width: 260px;
    background: #fff;
}

.users-search i {
    color: #777;
}

.users-search input {
    border: none;
    outline: none;
    width: 100%;
    font-size: 14px;
}

.add-user-btn {
    background: #263b60;
    color: white;
    text-decoration: none;
    padding: 10px 17px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
}

.add-user-btn:hover {
    background: #172944;
}

/* TABLE */

.users-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
    font-size: 13px;
}

.users-table th {
    background: #263b60;
    color: white;
    padding: 14px 12px;
    text-align: left;
    font-weight: 600;
    white-space: nowrap;
}

.users-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #e5e5e5;
    color: #444;
    vertical-align: middle;
}

.users-table tbody tr:hover {
    background: #f5f7fb;
}

.users-table tbody tr:last-child td {
    border-bottom: none;
}

/* ROLE */

.role-label {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 5px;
    background: #edf1f8;
    color: #263b60;
    font-size: 12px;
    font-weight: 600;
}

/* STATUS */

.status-label {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status-active {
    background: #e5f5e9;
    color: #258044;
}

.status-inactive {
    background: #fdeaea;
    color: #c0392b;
}

/* ACTION BUTTONS */

.user-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.edit-user-btn,
.status-action-btn {
    border: none;
    border-radius: 6px;
    padding: 8px 10px;
    font-size: 12px;
    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;
}

.edit-user-btn {
    background: #e8eef8;
    color: #263b60;
}

.edit-user-btn:hover {
    background: #d6e1f3;
}

.status-action-btn {
    background: #f0f0f0;
    color: #444;
}

.status-action-btn:hover {
    background: #ddd;
}

.protected-text {
    color: #888;
    font-size: 12px;
}

.no-users {
    text-align: center;
    padding: 30px !important;
    color: #777 !important;
}

/* RESPONSIVE */

@media (max-width: 768px) {

    .users-main {
        padding: 18px;
    }

    .users-filters {
        flex-wrap: wrap;
    }

    .users-table-toolbar {
        flex-wrap: wrap;
    }

    .users-search {
        width: 100%;
        box-sizing: border-box;
    }

    .add-user-btn {
        width: 100%;
        text-align: center;
        box-sizing: border-box;
    }
}
/* EDIT USER MODAL */

.edit-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.edit-modal-content {
    background: white;
    width: 100%;
    max-width: 450px;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.2);
}

.edit-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.edit-modal-header h2 {
    color: #263b60;
    font-size: 21px;
    margin: 0;
}

.close-modal {
    border: none;
    background: none;
    font-size: 28px;
    cursor: pointer;
    color: #777;
}

.edit-modal-content label {
    display: block;
    margin: 13px 0 6px;
    font-size: 14px;
    font-weight: 600;
    color: #444;
}

.edit-modal-content input,
.edit-modal-content select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
    font-size: 14px;
}

.edit-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.cancel-btn,
.save-btn {
    padding: 10px 16px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    font-weight: 600;
}

.cancel-btn {
    background: #eee;
    color: #444;
}

.save-btn {
    background: #263b60;
    color: white;
}

.save-btn:hover {
    background: #172944;
}
</style>
</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->

<aside class="sidebar">

    <img src="../assets/images/cnbs-logo.jpeg"
         alt="CNBS Logo"
         class="sidebar-logo">

    <div class="user-info">
        <a href="../user/profile.php" class="user-profile-link">
            <i class="fa-regular fa-user"></i>
            <span>
                <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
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

<!-- MAIN CONTENT -->

<main class="users-main">

    <!-- PAGE HEADING -->

    <header class="users-heading">

        <button class="menu-btn"
                type="button"
                aria-label="Toggle sidebar"
                aria-expanded="true">
            ☰
        </button>

        <h1>Manage Users</h1>

    </header>

    <!-- FILTERS -->

    <div class="users-filters">

        <select id="dateFilter">
            <option value="all">Select Date</option>
            <option value="today">Today</option>
            <option value="7">Last 7 Days</option>
            <option value="30">Last 30 Days</option>
        </select>

        <select id="sortUsers">
            <option value="default">Sort: Default</option>
            <option value="newest">Newest First</option>
            <option value="oldest">Oldest First</option>
            <option value="name">Username A-Z</option>
        </select>

    </div>

    <!-- USER TABLE -->

    <div class="users-table-container">

        <!-- SEARCH -->

        <div class="users-table-toolbar">

            <div class="users-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="searchUsers"
                    placeholder="Search users..."
                    aria-label="Search users">

            </div>

           <button type="button"
        class="add-user-btn"
        onclick="openAddUser()">
    <i class="fa-solid fa-plus"></i>
    Add User
</button>

        </div>

        <!-- TABLE -->

        <table class="users-table" id="usersTable">

            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Edit User</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($users as $row): ?>

                <tr
                    data-date="<?php echo htmlspecialchars($row['created_at']); ?>"
                    data-name="<?php echo htmlspecialchars(strtolower($row['username'])); ?>">

                    <td>
                        <?php echo (int)$row['user_id']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['username']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <span class="role-label">
                            <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $row['role']))); ?>
                        </span>
                    </td>

                    <td>
                        <span class="status-label <?php echo $row['status'] === 'active' ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                        </span>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['created_at']); ?>
                    </td>

                    <td>

                        <div class="user-actions">

                           <button
    type="button"
    class="edit-user-btn"
    onclick="openEditUser(this)"
    data-id="<?php echo (int)$row['user_id']; ?>"
    data-username="<?php echo htmlspecialchars($row['username'], ENT_QUOTES); ?>"
    data-email="<?php echo htmlspecialchars($row['email'], ENT_QUOTES); ?>"
    data-role="<?php echo htmlspecialchars($row['role'], ENT_QUOTES); ?>"
    data-status="<?php echo htmlspecialchars($row['status'], ENT_QUOTES); ?>">

    <i class="fa-solid fa-pen"></i>
    Edit

</button>

                            <?php if ($row['role'] === 'resident' && (int)$row['user_id'] !== (int)$_SESSION['user_id']): ?>

                                <form method="POST">

                                    <input type="hidden"
                                           name="user_id"
                                           value="<?php echo (int)$row['user_id']; ?>">

                                    <?php if ($row['status'] === 'active'): ?>

                                        <button
                                            type="submit"
                                            name="action"
                                            value="deactivate"
                                            class="status-action-btn">
                                            Deactivate
                                        </button>

                                    <?php else: ?>

                                        <button
                                            type="submit"
                                            name="action"
                                            value="activate"
                                            class="status-action-btn">
                                            Activate
                                        </button>

                                    <?php endif; ?>

                                </form>

                            <?php endif; ?>

                        </div>

                    </td>

                </tr>

                <?php endforeach; ?>

                <tr id="noResults" style="display:none;">
                    <td colspan="7" class="no-users">
                        No users found.
                    </td>
                </tr>

            </tbody>

        </table>

    </div>
    <!-- EDIT USER MODAL -->

<div id="editUserModal" class="edit-modal">

    <div class="edit-modal-content">

        <div class="edit-modal-header">

            <h2>Edit User</h2>

            <button type="button"
                    class="close-modal"
                    onclick="closeEditUser()">
                &times;
            </button>

        </div>

        <form method="POST" action="manage-users.php">

            <input type="hidden"
                   name="action"
                   value="update_user">

            <input type="hidden"
                   name="user_id"
                   id="editUserId">

            <label>Username</label>

            <input type="text"
                   name="username"
                   id="editUsername"
                   required>

            <label>Email</label>

            <input type="email"
                   name="email"
                   id="editEmail"
                   required>

            <label>Role</label>

            <select name="role" id="editRole" required>
                <option value="admin">Admin</option>
                <option value="resident">Resident</option>
                <option value="community_manager">
                    Community Manager
                </option>
            </select>

            <label>Status</label>

            <select name="status" id="editStatus" required>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>

            <div class="edit-modal-actions">

                <button type="button"
                        class="cancel-btn"
                        onclick="closeEditUser()">
                    Cancel
                </button>

                <button type="submit"
                        class="save-btn">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>
<!-- ADD USER MODAL -->

<div id="addUserModal" class="edit-modal">

    <div class="edit-modal-content">

        <div class="edit-modal-header">

            <h2>Add New User</h2>

            <button type="button"
                    class="close-modal"
                    onclick="closeAddUser()">
                &times;
            </button>

        </div>

        <form method="POST" action="manage-users.php">

            <input type="hidden"
                   name="action"
                   value="add_user">

            <input type="hidden"
                   name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <label>Username</label>
            <input type="text"
                   name="username"
                   required>

            <label>Email</label>
            <input type="email"
                   name="email"
                   required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   minlength="8"
                   required>

            <label>Confirm Password</label>
            <input type="password"
                   name="confirmPassword"
                   minlength="8"
                   required>

            <label>User Role</label>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="resident">Resident</option>
                <option value="community_manager">
                    Community Manager
                </option>
            </select>

            <div class="edit-modal-actions">

                <button type="button"
                        class="cancel-btn"
                        onclick="closeAddUser()">
                    Cancel
                </button>

                <button type="submit"
                        class="save-btn">
                    Create User
                </button>

            </div>

        </form>

    </div>

</div>
</main>

</div>

<script src="../assets/js/main.js"></script>

<script>

// SEARCH USERS

const searchInput = document.getElementById('searchUsers');
const dateFilter = document.getElementById('dateFilter');
const sortUsers = document.getElementById('sortUsers');
const usersTable = document.getElementById('usersTable');
const noResults = document.getElementById('noResults');

function filterUsers() {

    const searchValue = searchInput.value.toLowerCase().trim();
    const dateValue = dateFilter.value;

    const rows = Array.from(
        usersTable.querySelectorAll('tbody tr[data-date]')
    );

    let visibleCount = 0;

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    rows.forEach(row => {

        const rowText = row.innerText.toLowerCase();

        const registeredDate = new Date(row.dataset.date);
        registeredDate.setHours(0, 0, 0, 0);

        let matchesDate = true;

        if (dateValue === 'today') {

            matchesDate =
                registeredDate.getTime() === today.getTime();

        } else if (dateValue !== 'all') {

            const days = Number(dateValue);
            const cutoff = new Date(today);

            cutoff.setDate(today.getDate() - days);

            matchesDate =
                registeredDate >= cutoff &&
                registeredDate <= today;

        }

        const matchesSearch = rowText.includes(searchValue);

        const visible = matchesSearch && matchesDate;

        row.style.display = visible ? '' : 'none';

        if (visible) visibleCount++;

    });

    noResults.style.display =
        visibleCount === 0 ? '' : 'none';
}

searchInput.addEventListener('input', filterUsers);
dateFilter.addEventListener('change', filterUsers);

// SORT USERS

sortUsers.addEventListener('change', function() {

    const tbody = usersTable.querySelector('tbody');

    const rows = Array.from(
        tbody.querySelectorAll('tr[data-date]')
    );

    if (this.value === 'newest') {

        rows.sort((a, b) =>
            new Date(b.dataset.date) - new Date(a.dataset.date)
        );

    } else if (this.value === 'oldest') {

        rows.sort((a, b) =>
            new Date(a.dataset.date) - new Date(b.dataset.date)
        );

    } else if (this.value === 'name') {

        rows.sort((a, b) =>
            a.dataset.name.localeCompare(b.dataset.name)
        );

    } else {

        rows.sort((a, b) =>
            Number(a.cells[0].textContent.trim()) -
            Number(b.cells[0].textContent.trim())
        );

    }

    rows.forEach(row => tbody.insertBefore(row, noResults));

    filterUsers();

});
// OPEN EDIT USER MODAL

const CURRENT_USER_ID = <?php echo (int)$_SESSION['user_id']; ?>;

function openEditUser(button) {

    const modal = document.getElementById('editUserModal');

    document.getElementById('editUserId').value =
        button.dataset.id;

    document.getElementById('editUsername').value =
        button.dataset.username;

    document.getElementById('editEmail').value =
        button.dataset.email;

    document.getElementById('editRole').value =
        button.dataset.role;

    document.getElementById('editStatus').value =
        button.dataset.status;

    // Prevent changing your own admin role or status
    const isCurrentUser =
        Number(button.dataset.id) === CURRENT_USER_ID;

    document.getElementById('editRole').disabled = isCurrentUser;
    document.getElementById('editStatus').disabled = isCurrentUser;

    modal.style.display = 'flex';
}

// CLOSE EDIT USER MODAL

function closeEditUser() {

    document.getElementById('editUserModal').style.display = 'none';

}

// CLOSE WHEN CLICKING OUTSIDE

document.getElementById('editUserModal').addEventListener('click', function(e) {

    if (e.target === this) {
        closeEditUser();
    }

});
// OPEN ADD USER MODAL

function openAddUser() {
    document.getElementById('addUserModal').style.display = 'flex';
}

// CLOSE ADD USER MODAL

function closeAddUser() {
    document.getElementById('addUserModal').style.display = 'none';
}
</script>

</body>
</html>
