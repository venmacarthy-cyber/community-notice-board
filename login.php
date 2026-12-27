<?php
session_start();
<<<<<<< HEAD
require_once __DIR__ . '/includes/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT user_id, username, email, password
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            header('Location: admin/dashboard.php');
            exit;
        }

        $error = 'Invalid email or password.';
    }
=======
include 'db.php';
$error ="";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username = ? OR email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])
            && $user['status'] == 'active') {

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: admin/dashboard.php");
            exit();

        } else {
            $error = "Incorrect password or inactive account.";
        }

    } else {
        $error = "User not found.";
    }

    $stmt->close();
>>>>>>> origin/feature/authentication
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>User Login</h2>

<<<<<<< HEAD
<?php if ($error !== ''): ?>
    <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form action="login.php" method="POST">
    <label>Email:</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register here</a></p>
=======
<form action="login.php"
method="POST">

<label>Email:</label>
<input type="email"
name="email" required>

<br><br>

<label>Password:</label>
<input type="password"
name="password" required>
password_verify($password, $user['password'])

<br><br>

<button type="submit"
name="login">
    Login
</button>
</form>
<p>Don't have an account?
<a href="register.php">Register here </a></p>
>>>>>>> origin/feature/authentication

</body>
</html>
