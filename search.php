<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CNBS - Search</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <h2>CNBS</h2>

        <div class="user-info">
            <img src="images/default-profile.png"
                 alt="User">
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


        <section class="search-container">

            <div class="search-bar">

                <input
                    type="search"
                    placeholder="Search notices..."
                    name="keyword">

                <button type="button">⌕</button>

            </div>


            <div class="search-filters">

                <select name="category">
                    <option>All Categories</option>
                    <option>Events</option>
                    <option>Academic</option>
                    <option>Announcements</option>
                </select>

                <select name="priority">
                    <option>All Priorities</option>
                    <option>High</option>
                    <option>Medium</option>
                    <option>Low</option>
                </select>

            </div>


            <h3>Search Results</h3>

            <div class="search-results">

                <article class="notice-card">
                    <div>
                        <h3>Notice Title</h3>
                        <small>Date and Time Here</small>
                    </div>

                    <a href="notice.html">View →</a>
                </article>

                <article class="notice-card">
                    <div>
                        <h3>Notice Title</h3>
                        <small>Date and Time Here</small>
                    </div>

                    <a href="notice.html">View →</a>
                </article>

                <article class="notice-card">
                    <div>
                        <h3>Notice Title</h3>
                        <small>Date and Time Here</small>
                    </div>

                    <a href="notice.html">View →</a>
                </article>

            </div>

        </section>

    </main>

</div>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
