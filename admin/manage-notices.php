
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CNBS - Manage Notices</title>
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
<section class="manage-notices">
<h2>Manage Notices</h2>
<div class="admin-tabs">
<button>Approved</button>
<button>Archived</button>
</div>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>Title</th>
<th>Author</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td>College Event</td>
<td>Student</td>
<td>Pending</td>
<td>
<button>Approve</button>
<button class="secondary">Archive</button>
<button class="danger">Delete</button>
</td>
</tr>
<tr>
<td>Campus Announcement</td>
<td>Admin</td>
<td>Approved</td>
<td>
<button>Approve</button>
<button class="secondary">Archive</button>
<button class="danger">Delete</button>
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
