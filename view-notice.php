
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNBS - Notice Details</title>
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
            <a href="admin.html">Admin Portal</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button>
            <input type="search" placeholder="Search">
        </header>

        <a href="index.html" class="back-link">← Back to Notices</a>

        <section class="notice-detail">

            <div class="notice-heading">
                <div>
                    <h1>Notice Title</h1>
                    <small>Date and Time Here</small>
                </div>

                <button type="button">♧ Bookmark</button>
            </div>

            <div class="notice-body">

                <div class="notice-photo">
                    <img src="images/notice-placeholder.jpg"
                         alt="Notice image">
                </div>

                <p>
                    Notice description here.
                    Add the full announcement details here.
                </p>

            </div>

            <section class="comments">

                <h2>Comments</h2>

                <div class="comment">
                    <strong>User 1</strong>
                    <p>Comment here.</p>
                    <small>Date and Time</small>
                </div>

                <div class="comment">
                    <strong>User 2</strong>
                    <p>Comment here.</p>
                    <small>Date and Time</small>
                </div>

                <div class="comment">
                    <strong>User 3</strong>
                    <p>Comment here.</p>
                    <small>Date and Time</small>
                </div>

                <form>
                    <input type="text" placeholder="Add a comment...">
                    <button type="submit">Post</button>
                </form>

            </section>

        </section>

    </main>
</div>

<script src="assets/js/main.js"></script>
<script src="assets/js/ajax.js"></script>
</body>
</html>
