<?php
require_once '../includes/auth.php';
checkLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CNBS - Bookmarks</title>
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
<a href="my-notices.php">My Notices</a>
<a class="active" href="bookmarks.php">Bookmarks</a>
<?php if (isset($_SESSION['role']) && strtolower(trim($_SESSION['role'])) === 'admin'): ?>
    <a href="../admin/dashboard.php">Admin Portal</a>
<?php endif; ?>
</nav>
</aside>
<main class="main-content">
<header class="topbar">
<button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button>
</header>
<section class="bookmarks-page">
<h2>My Bookmarks</h2>
<div class="search-filters">
<select name="category">
    <option value="all">All Categories</option>
    <option value="Events">Events</option>
    <option value="General">General</option>
    <option value="Maintenance">Maintenance</option>
    <option value="Security">Security</option>
</select>
<select>
<option>All priorities</option>
<option>High</option>
<option>Medium</option>
<option>Low</option>

</select>
<input type="search" placeholder="Search">
</div>
<article class="bookmark-card">
<div>
<h3>Notice Title</h3>
<small>Date and Time Here</small>
</div>
<div class="countdown">Countdown</div>
</article>
<article class="bookmark-card">
<div>
<h3>Notice Title</h3>
<small>Date and Time Here</small>
</div>
<div class="countdown">Countdown</div>
</article>
</section>
<div class="bookmark-footer">

    <a href="profile.php" class="bookmark-footer-btn">
        My Profile
    </a>

    <a href="bookmarks.php" class="bookmark-footer-btn">
        My Bookmarks
    </a>

    <a href="../index.php" class="add-bookmark-btn" title="Find more notices">
        +
    </a>

</div>
</main>
</div>
<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>
</body>
</html>
