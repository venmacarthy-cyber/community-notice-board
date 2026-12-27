
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CNBS - Bookmarks</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<div class="dashboard">
<aside class="sidebar">
<h2>CNBS</h2>
<div class="user-info">
<div class="avatar-icon" aria-hidden="true">♙</div>
<span>User</span>
<a href="profile.php">Edit Profile</a>
</div>
<nav>
<a href="../index.php">Home</a>
<a href="my-notices.php">My Notices</a>
<a class="active" href="bookmarks.php">Bookmarks</a>
<a href="../admin/dashboard.php">Admin Portal</a>
</nav>
</aside>
<main class="main-content">
<header class="topbar">
<button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button>
</header>
<section class="bookmarks-page">
<h2>My Bookmarks</h2>
<div class="search-filters">
<select>
<option>All categories</option>
<option>Events</option>
<option>Academic</option>
</select>
<select>
<option>All priorities</option>
<option>High</option>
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
</main>
</div>
<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>
</body>
</html>
