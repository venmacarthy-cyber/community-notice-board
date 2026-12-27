
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CNBS - Admin Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .admin-dashboard {
            padding: 25px;
            max-width: 1400px;
            margin: auto;
        }

        .admin-dashboard h2 {
            color: #18345b;
            margin: 25px 0 15px;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .admin-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 5px solid #18345b;
        }

        .admin-card h3 {
            color: #555;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .admin-card strong {
            color: #18345b;
            font-size: 30px;
        }

        .admin-table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        .admin-table th {
            background: #18345b;
            color: white;
            padding: 14px;
            text-align: left;
        }

        .admin-table td {
            padding: 14px;
            border-bottom: 1px solid #eee;
        }

        .admin-table tr:hover {
            background: #f5f7fa;
        }

        .admin-btn {
            border: none;
            padding: 8px 13px;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            margin: 2px;
        }

        .edit-btn {
            background: #2878b5;
        }

        .delete-btn {
            background: #d93636;
        }

        .approve-btn {
            background: #218838;
        }

        .status-pending {
            color: #c47b00;
            font-weight: bold;
        }

        .status-approved {
            color: #218838;
            font-weight: bold;
        }

        @media (max-width: 900px) {
            .admin-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .admin-grid {
                grid-template-columns: 1fr;
            }

            .admin-dashboard {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>CNBS</h2>

        <div class="user-info">
            <div class="profile-icon">👤</div>
            <span>Administrator</span>
        </div>

        <nav>
            <a href="index.html">Home</a>
            <a href="my-notices.html">My Notices</a>
            <a href="bookmarks.html">Bookmarks</a>
            <a href="admin.html" class="active">Admin Panel</a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <h1>Admin Dashboard</h1>
        </header>

        <section class="admin-dashboard">

            <h2>Dashboard Overview</h2>

            <div class="admin-grid">

                <div class="admin-card">
                    <h3>Total Users</h3>
                    <strong>120</strong>
                </div>

                <div class="admin-card">
                    <h3>Total Notices</h3>
                    <strong>45</strong>
                </div>

                <div class="admin-card">
                    <h3>Total Comments</h3>
                    <strong>86</strong>
                </div>

                <div class="admin-card">
                    <h3>Total Bookmarks</h3>
                    <strong>120</strong>
                </div>

            </div>

            <h2>Manage Users</h2>

            <div class="admin-table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>John</td>
                            <td>john@email.com</td>
                            <td>User</td>
                            <td>
                                <button class="admin-btn edit-btn">Edit</button>
                                <button class="admin-btn delete-btn">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Sarah</td>
                            <td>sarah@email.com</td>
                            <td>User</td>
                            <td>
                                <button class="admin-btn edit-btn">Edit</button>
                                <button class="admin-btn delete-btn">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2>Manage Notices</h2>

            <div class="admin-table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Notice ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Campus Announcement</td>
                            <td>General</td>
                            <td class="status-pending">Pending</td>
                            <td>
                                <button class="admin-btn approve-btn">Approve</button>
                                <button class="admin-btn delete-btn">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Sports Day</td>
                            <td>Events</td>
                            <td class="status-approved">Approved</td>
                            <td>
                                <button class="admin-btn edit-btn">Edit</button>
                                <button class="admin-btn delete-btn">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2>Manage Comments</h2>

            <div class="admin-table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Comment ID</th>
                            <th>User</th>
                            <th>Comment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>John</td>
                            <td>Thank you for the information.</td>
                            <td>
                                <button class="admin-btn delete-btn">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Sarah</td>
                            <td>Looking forward to this event.</td>
                            <td>
                                <button class="admin-btn delete-btn">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </main>
</div>

</body>
</html>
