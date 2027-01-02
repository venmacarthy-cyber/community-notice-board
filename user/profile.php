
<?php
require_once '../includes/auth.php';
require_once '../includes/database.php';

checkLogin();

$userId = $_SESSION['user_id'];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $newUsername = trim($_POST['username'] ?? '');
    $newEmail = trim($_POST['email'] ?? '');

    if ($newUsername === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid username and email.';
        $messageType = 'error';

    } else {
        try {
            // Check whether another user already uses this email
            $checkEmail = $pdo->prepare(
                "SELECT user_id FROM users
                 WHERE email = :email AND user_id != :id"
            );

            $checkEmail->execute([
                ':email' => $newEmail,
                ':id' => $userId
            ]);

            if ($checkEmail->fetch()) {
                $message = 'This email is already in use.';
                $messageType = 'error';

            } else {
                // Update the logged-in user's profile
                $update = $pdo->prepare(
                    "UPDATE users
                     SET username = :username, email = :email
                     WHERE user_id = :id"
                );

                $update->execute([
                    ':username' => $newUsername,
                    ':email' => $newEmail,
                    ':id' => $userId
                ]);

                // Update the login session
                $_SESSION['username'] = $newUsername;

                $message = 'Profile updated successfully!';
                $messageType = 'success';
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $message = 'Unable to update your profile. Please try again.';
            $messageType = 'error';
        }
    }
}

// Retrieve the latest saved profile information
$stmt = $pdo->prepare(
    "SELECT username, email, role FROM users WHERE user_id = :id"
);

$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    die('User profile not found.');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">


    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
        <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
    </a>
</div>

<nav>
    <a href="../index.php">Home</a>

    <?php if (in_array($_SESSION['role'] ?? '', ['community_manager', 'admin'], true)): ?>
        <a href="my-notices.php">My Notices</a>
    <?php endif; ?>

    <a href="bookmarks.php">Bookmarks</a>

    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="../admin/dashboard.php">Admin Portal</a>
    <?php endif; ?>
</nav>
</aside>

    <main class="main-content">

       <section class="profile-container">


    <div class="profile-layout">

       <form id="profileForm" class="profile-form" method="POST">

    <label>Username</label>
    <input
        type="text"
        name="username"
        value="<?php echo htmlspecialchars($user['username']); ?>"
        required
    >

    <label>Email</label>
    <input
        type="email"
        name="email"
        value="<?php echo htmlspecialchars($user['email']); ?>"
        required
    >
   <label>Role</label>
<input
    type="text"
    value="<?php echo htmlspecialchars($_SESSION['role'] ?? ''); ?>"
    readonly
    style="background-color: #f0f0f0; cursor: not-allowed;"
>


    <button type="submit">Update Profile</button>

</form>

        <div class="profile-picture">
            <p>Profile Picture</p>

            <?php
$username = trim($user['username']);

$parts = preg_split('/\s+/', $username);

if (count($parts) >= 2) {
    $initials = strtoupper(
        substr($parts[0], 0, 1) .
        substr($parts[count($parts) - 1], 0, 1)
    );
} else {
    $initials = strtoupper(substr($username, 0, 2));
}
?>

<div class="profile-placeholder">
    <?php
    $nameParts = preg_split('/\s+/', trim($user['username']));

    $initials = strtoupper(substr($nameParts[0], 0, 1));

    if (count($nameParts) > 1) {
        $initials .= strtoupper(substr(end($nameParts), 0, 1));
    }

    echo htmlspecialchars($initials);
    ?>
</div>

            <input
    type="file"
    id="profileUpload"
    accept="image/*"
    hidden
>

<button type="button" class="secondary"
        onclick="document.getElementById('profileUpload').click()">
    ✎ Edit
</button>

            <a href="../logout.php" class="profile-logout">Logout</a>
        </div>

    </div>

</section>
    </main>

</div>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/ajax.js"></script>

</body>
</html>
