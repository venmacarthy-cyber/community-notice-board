
<?php

session_start();

// Check whether user is logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit;
    }
}

// Check whether user has an authorised role
function requireRole($allowedRoles) {
    checkLogin();

    if (!in_array($_SESSION['role'] ?? '', $allowedRoles, true)) {
        header("Location: ../index.php");
        exit;
    }
}

// Logout function
function logoutUser() {
    session_unset();
    session_destroy();

    header("Location: ../login.php");
    exit;
}
