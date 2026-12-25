
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CNBS - Admin Dashboard</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">
</head>
<body>
<div class="dashboard">
<aside class="sidebar">
<h2>CNBS</h2>
<div class="user-info">
<div class="avatar-icon" aria-hidden="true">♙</div>
<span>User</span>
<a href="profile.html">Edit Profile</a>
</div>
<nav>
<a href="index.html">Home</a>
<a href="my-notices.html">My Notices</a>
<a href="bookmarks.html">Bookmarks</a>
<a class="active" href="admin.html">Admin Portal</a>
</nav>
</aside>
<main class="main-content">
<header class="topbar">
<button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button>
</header>
<section class="admin-dashboard">
<h2>Dashboard</h2>
<div class="admin-grid">
<a href="manage-notices.html" class="admin-card">
<h3>▤</h3>
<p>Manage Notices</p>
</a>
<a href="manage-user.html" class="admin-card">
<h3>♟</h3>
<p>Manage Users</p>
</a>
<div class="admin-card">
<h3>▢</h3>
<p>Total Bookmarks</p>
<strong>120</strong>
</div>
<div class="admin-card">
<h3>▦</h3>
<p>Upcoming Events</p>
<strong>8</strong>
</div>
</div>
<h2>Recent Notices</h2>
<article class="notice-card">
<div class="notice-image"></div>
<div>
<h3>Notice Title</h3>
<small>Date and Time Here</small>
</div>
<a href="notice.html">›</a>
</article>
<article class="notice-card">
<div class="notice-image"></div>
<div>
<h3>Notice Title</h3>
<small>Date and Time Here</small>
</div>
<a href="notice.html">›</a>
</article>
</section>
</main>
</div>
<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>
</body>
</html>
