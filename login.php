<?php
session_start();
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
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>User Login</h2>

<form action="login.php"
method="POST">

<label>Email:</label>
<input type="email"
name="email" required>

<br><br>

<label>Password:</label>
<input type="password"
name="password" required>
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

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
