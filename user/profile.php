<?php
require_once '../includes/auth.php';

checkLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CNBS - Edit Profile</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>CNBS</h2>

        <div class="user-info">
            <div class="avatar-icon" aria-hidden="true">♙</div>

            <span>
                <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
            </span>

            <a href="profile.php">Edit Profile</a>
        </div>

        <nav>
            <a href="../index.php">Home</a>
            <a href="my-notices.php">My Notices</a>
            <a href="bookmarks.php">Bookmarks</a>
            <a href="../admin/dashboard.php">Admin Portal</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <button type="button" class="menu-btn"
                    aria-label="Toggle navigation">☰</button>
        </header>

        <section class="profile-container">

            <h2>Edit Profile</h2>

            <p>Welcome to your profile!</p>

            <p>
                User ID:
                <?= htmlspecialchars((string) $_SESSION['user_id']) ?>
            </p>

            <form id="profileForm">

                <label>Username</label>
                <input type="text" name="username"
                       placeholder="Username">

                <label>Email</label>
                <input type="email" name="email"
                       placeholder="Email">

                <label>Bio</label>
                <textarea name="bio"></textarea>

                <button type="submit">Update Profile</button>

            </form>

            <div class="profile-picture">
                <div class="profile-placeholder"
                     aria-label="Profile picture placeholder">●</div>

                <button type="button" class="secondary">✎ Edit</button>
            </div>

            <a href="../logout.php">Logout</a>

        </section>

    </main>

</div>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/ajax.js"></script>

</body>
</html>