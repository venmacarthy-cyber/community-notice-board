
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CNBS - Manage Users</title>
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
<section class="manage-users">
<h2>Manage Users</h2>
<div class="user-controls">
<select>
<option>Select Date</option>
</select>
<select>
<option>Sort: Default</option>
<option>Newest</option>
<option>Oldest</option>
</select>
<input type="search" placeholder="Search users">
<button>+ Add Role</button>
</div>
<div class="table-wrapper">
<table class="users-table">
<thead>
<tr>
<th>Profile</th>
<th>Contact</th>
<th>Role</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<tr>
<td>◯ User 1</td>
<td>user1@email.com</td>
<td>Visitor</td>
<td>Active</td>
</tr>
<tr>
<td>◯ User 2</td>
<td>user2@email.com</td>
<td>Admin</td>
<td>Active</td>
</tr>
<tr>
<td>◯ User 3</td>
<td>user3@email.com</td>
<td>Visitor</td>
<td>Active</td>
</tr>
<tr>
<td>◯ User 4</td>
<td>user4@email.com</td>
<td>Visitor</td>
<td>Active</td>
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
