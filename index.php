<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CNBS - Homepage</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>CNBS</h2>

        <div class="user-info">
            <img src="images/default-profile.png"
                 alt="User Profile">
            <span>User</span>
            <a href="profile.html">Edit Profile</a>
        </div>

        <nav>
            <a class="active" href="index.html">Home</a>
            <a href="my-notices.html">My Notices</a>
            <a href="bookmarks.html">Bookmarks</a>
            <a href="admin.html">Admin Panel</a>
        </nav>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <!-- Top Navigation -->
        <header class="topbar">

            <button class="menu-btn">☰</button>

            <input type="search"
                   placeholder="Search">

        </header>


        <!-- Emergency Banner -->
        <section class="emergency-banner">

            <span>⚠</span>

            <div>
                <h3>Emergency Announcement</h3>
                <p>Important emergency information here.</p>
            </div>

        </section>


        <!-- Dashboard Content -->
        <div class="dashboard-grid">

            <section class="notices">

                <h2>Latest Notices</h2>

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

                <article class="notice-card">
                    <div class="notice-image"></div>

                    <div>
                        <h3>Notice Title</h3>
                        <small>Date and Time Here</small>
                    </div>

                    <a href="notice.html">›</a>
                </article>

            </section>


            <!-- Calendar -->
            <section class="calendar">

                <h2>Calendar</h2>

                <p>Upcoming Events</p>

                <div id="calendar-content">
                    Calendar information here.
                </div>

            </section>

        </div>

    </main>

</div>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
