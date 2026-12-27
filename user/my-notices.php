
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CNBS - My Notices</title>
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
<a class="active" href="my-notices.php">My Notices</a>
<a href="bookmarks.php">Bookmarks</a>
<a href="../admin/dashboard.php">Admin Portal</a>
</nav>
</aside>
<main class="main-content">
<header class="topbar">
<button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button>
</header>
<section class="my-notices">
<form id="noticeForm">
<label>Title</label>
<input type="text" name="title" placeholder="Enter notice title" required>
<label>Content</label>
<textarea name="content" placeholder="Enter notice content" required></textarea>
<button type="submit">Publish</button>
</form>
<h2>My Notices</h2>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>Title</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td>Christmas Celebration</td>
<td>18 Dec 2026</td>
<td>Published</td>
<td>
<button class="secondary">Edit</button>
<button class="danger">Remove</button>
</td>
</tr>
<tr>
<td>College Announcement</td>
<td>17 Dec 2026</td>
<td>Draft</td>
<td>
<button class="secondary">Edit</button>
<button class="danger">Remove</button>
</td>
</tr>
</tbody>
</table>
</div>
</section>
</main>
</div>
<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>
</body>
</html>
