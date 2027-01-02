<?php
session_start();

require_once __DIR__ . '/includes/database.php';

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);

// Process registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $role = $_POST['role'] ?? 'resident';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $message = 'Invalid request. Please refresh the page.';
    } elseif ($username === '' || $email === '') {
        $message = 'Username and email are required.';
   } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = 'Please enter a valid email address.';
} elseif (!in_array($role, ['resident', 'community_manager'], true)) {
    $message = 'Invalid role selected.';
} elseif (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $message = 'Passwords do not match.';
    } else {
        try {
            $check = $pdo->prepare(
                'SELECT user_id FROM users WHERE email = ? LIMIT 1'
            );
            $check->execute([$email]);

            if ($check->fetch()) {
                $message = 'Email is already registered.';
            } else {
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
    'INSERT INTO users (username, email, password, role)
     VALUES (?, ?, ?, ?)'
);

$stmt->execute([
    $username,
    $email,
    $hashedPassword,
    $role
]);

                $_SESSION['flash_message'] =
                    'Registration successful! You can now log in.';

                header('Location: register.php');
                exit;
            }

        } catch (PDOException $e) {
            $message = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CNBS - Register</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <style>
        #role {
            width: 100%;
            padding: 14px 12px;
            font-size: 16px;
            min-height: 48px;
            border-radius: 6px;
            box-sizing: border-box;
        }
    </style>
</head>

<body class="auth-page">

    <header class="auth-header">

   <div class="auth-logo">
    <img src="assets/images/cnbs-logo.jpeg"
         alt="CNBS Logo"
         class="auth-page-logo">
</div>
        <p>
            Already have an account?
            <a href="login.php">Log In</a>
        </p>

    </header>

    <main class="auth-container">

        <h1>Create Account</h1>

        <p>Join our Community!</p>

        <?php if ($message !== ''): ?>
            <p>
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form id="registerForm"
              action="register.php"
              method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <input
                type="text"
                name="username"
                placeholder="Username"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <input
                type="password"
                name="confirmPassword"
                placeholder="Confirm Password"
                required
            >
            <label for="role">Select Your Role</label>

<select name="role" id="role" required>
    <option value="resident">Resident</option>
    <option value="community_manager">Community Manager</option>
</select>

            <button type="submit" name="register">
                Register
            </button>

        </form>

    </main>

    <script src="assets/js/ajax.js"></script>
    <script src="assets/js/main.js"></script>

</body>
</html>