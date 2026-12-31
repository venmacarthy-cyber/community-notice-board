<?php
session_start();

require_once __DIR__ . '/includes/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {

        $error = 'Please enter both email and password.';

    } else {

        $stmt = $pdo->prepare(
    "SELECT user_id, username, email, password, role, status
     FROM users
     WHERE email = ? OR username = ?
     LIMIT 1"
);

$stmt->execute([$login, $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = 'Invalid email or password.';

        } elseif ($user['status'] !== 'active') {
            $error = 'Your account is inactive.';

        } elseif (!password_verify($password, $user['password'])) {
            $error = 'Invalid email or password.';

        } else {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            $stmt->closeCursor();

            if ($user['role'] === 'admin') {
                header("Location: /community-notice-board/admin/dashboard.php");
            } else {
                header("Location: /community-notice-board/index.php");
            }

            exit;
        }

        $stmt->closeCursor();
    }
}
?>
    

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CNBS - Login</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>

<body class="auth-page">

    <header class="auth-header">

       <div class="auth-logo">
    <img src="assets/images/cnbs-logo.jpeg"
         alt="CNBS Logo"
         class="auth-page-logo">
</div>

        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </header>

    <main class="auth-container">

        <h1>Welcome Back!</h1>

        <p>Log into your account</p>

        <?php if ($error !== ''): ?>
            <p style="color: red;">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form id="loginForm" action="login.php" method="POST">

            <input
    type="text"
    name="email"
    placeholder="Email / Username"
    autocomplete="username"
    required
>
            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <div class="form-options">

    <label>
        <input type="checkbox" name="remember">
        Remember me
    </label>

    <a href="#" class="forgot-password">
        Forgot Password?
    </a>

</div>



            <button type="submit" name="login">
                Log in
            </button>

        </form>

       <div class="login-divider">
    <span>OR</span>
</div>

    </main>

    <script src="assets/js/ajax.js"></script>
    <script src="assets/js/main.js"></script>

</body>
</html>