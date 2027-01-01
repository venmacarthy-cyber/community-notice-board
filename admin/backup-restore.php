
<?php
require_once '../includes/database.php';
require_once '../includes/auth.php';

checkLogin();
requireRole(['admin']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Backup & Restore</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    

    <style>
        .backup-container {
            max-width: 1000px;
            margin: 30px auto;
        }

        .backup-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .backup-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
        }

        .backup-card h2 {
            margin-bottom: 12px;
        }

        .backup-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .backup-button {
            display: inline-block;
            padding: 12px 22px;
            background: #263b60;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .backup-button:hover {
            background: #172944;
        }

        .backup-warning {
            margin-top: 25px;
            padding: 15px;
            background: #fff4df;
            border-radius: 8px;
            color: #795300;
        }

        @media (max-width: 650px) {
            .backup-cards {
                grid-template-columns: 1fr;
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

<main class="main-content">

    <div class="backup-container">

        <button class="menu-btn" type="button"
                aria-label="Toggle sidebar"
                aria-expanded="true">
            ☰
        </button>

        <h1>Database Backup & Restore</h1>

        <p>
            Manage your Community Notice Board database backups.
        </p>

        <div class="backup-cards">

            <div class="backup-card">
                <h2>Database Backup</h2>

                <p>
                    Export and save a copy of the CNBS database
                    to protect your project data.
                </p>

                <a
                    href="/phpmyadmin/index.php?route=/database/export&db=cnbs_db"
                    target="_blank"
                    class="backup-button">
                    Export Database
                </a>
            </div>

            <div class="backup-card">
                <h2>Database Restore</h2>

                <p>
                    Import a previously saved SQL backup
                    to restore your database.
                </p>

                <a
                    href="/phpmyadmin/index.php?route=/database/import&db=cnbs_db"
                    target="_blank"
                    class="backup-button">
                    Import Database
                </a>
            </div>

        </div>

        <div class="backup-warning">
            <strong>Important:</strong>
            Always keep a separate copy of your SQL backup.
            Restoring a database can replace existing data.
        </div>

    </div> <!-- backup-container -->

</main>

</div> <!-- dashboard -->

<script src="../assets/js/main.js"></script>

</body>
</html>