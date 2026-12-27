
<?php
/* ============================================================================
 * READ (INITIAL LOAD) - Session, Auth Flags, CSRF Token & Notices Query
 * ============================================================================ */
require_once 'includes/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



$isLoggedIn = !empty($_SESSION['user_id']);
$isAdmin = $isLoggedIn && (($_SESSION['role'] ?? '') === 'admin');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$sql = "SELECT notice_id, title, content, priority, created_at FROM notices ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNBS - Homepage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>CNBS</h2>

        <div class="user-info">
            <div class="avatar-icon" aria-hidden="true">♙</div>
            <span>User</span>
            <a href="user/profile.php">Edit Profile</a>
        </div>

        <nav>
            <a class="active" href="index.php">Home</a>
            <a href="user/my-notices.php">My Notices</a>
            <a href="user/bookmarks.php">Bookmarks</a>
            <a href="admin/dashboard.php">Admin Portal</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <button class="menu-btn" type="button" aria-label="Toggle navigation">☰</button>
            <input type="search" placeholder="Search" aria-label="Search">
        </header>

        <section class="emergency-banner">
            <span>⚠</span>
            <div>
                <h3>Emergency text</h3>
                <p>Important emergency information here.</p>
            </div>
        </section>

        <div class="dashboard-grid">

            <section class="notices">
                <h2>
                    Latest Notices
                    <a href="search.html" style="float:right;font-size:10px">
                        View All →
                    </a>
                </h2>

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

                <article class="notice-card">
                    <div class="notice-image"></div>
                    <div>
                        <h3>Notice Title</h3>
                        <small>Date and Time Here</small>
                    </div>
                    <a href="notice.html">›</a>
                </article>
            </section>

            <section class="calendar">
                <h2>Calendar</h2>

                <div class="calendar-head">
                    <span>‹</span>
                    <span>December 2026</span>
                    <span>›</span>
                </div>

                <div class="calendar-grid">
                    <span>S</span><span>M</span><span>T</span>
                    <span>W</span><span>T</span><span>F</span>
                    <span>S</span>
                    <span>1</span><span>2</span><span>3</span>
                    <span>4</span><span>5</span><span>6</span>
                    <span>7</span><span>8</span><span>9</span>
                    <span>10</span><span>11</span><span>12</span>
                    <span>13</span><span>14</span><span>15</span>
                    <span>16</span><span>17</span><span>18</span>
                    <span>19</span><span>20</span><span>21</span>
                    <span>22</span><span>23</span><span>24</span>
                    <span>25</span><span>26</span><span>27</span>
                    <span>28</span><span>29</span><span>30</span>
                    <span>31</span>
                </div>
            </section>

        </div>
    </main>
</div>

    <script src="assets/js/ajax.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
