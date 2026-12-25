<?php
session_start();

require_once __DIR__ . '/includes/database.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = "Please enter both email/username and password.";
    } else {
           $sql = "SELECT * FROM users 
                   WHERE username= ? OR email = ? 
                   LIMIT 1";
           $stmt = $pdo->prepare($sql);
        $stmt->execute([$login, $login]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'active') {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: admin/dashboard.php");
            exit();
        }else {
            $error = "Your account is inactive.";
        }
        } else {
            $error = "Invalid username/email or password.";
        }
    }
    
    }
?>



<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>User Login</h2>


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

</body>
</html>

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

</body>
</html>
>>>>>>> 5aab4bf (Implement user login functionality in login.php)
