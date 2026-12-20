<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CNBS - Notice Details</title>

   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/responsive.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <h2>CNBS</h2>

        <div class="user-info">
            <img src="images/default-profile.png"
                 alt="User Profile">
            <span>User</span>
        </div>

        <nav>
            <a href="index.html">Home</a>
            <a href="my-notices.html">My Notices</a>
            <a href="bookmarks.html">Bookmarks</a>
        </nav>

    </aside>


    <main class="main-content">

        <header class="topbar">
            <button class="menu-btn">☰</button>
        </header>

        <a href="index.html">← Back to Notices</a>

        <section class="notice-detail">

            <div class="notice-heading">

                <div>
                    <h1>Notice Title</h1>
                    <small>Date and Time Here</small>
                </div>

                <button id="bookmarkBtn">
                    ☆ Bookmark
                </button>

            </div>

            <div class="notice-body">

                <div class="notice-photo">
                    <img src="images/notice.jpg"
                         alt="Notice Image">
                </div>

                <p>
                    Notice description goes here.
                    This section displays the complete
                    announcement information.
                </p>

            </div>

        </section>


        <!-- Comments -->
        <section class="comments">

            <h2>Comments</h2>

            <div class="comment">
                <strong>User 1</strong>
                <p>Comment goes here.</p>
            </div>

            <div class="comment">
                <strong>User 2</strong>
                <p>Another comment goes here.</p>
            </div>

            <form id="commentForm">

                <input
                    type="text"
                    name="comment"
                    placeholder="Add a comment..."
                    required>

                <button type="submit">
                    Send
                </button>

            </form>

        </section>

    </main>

</div>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
