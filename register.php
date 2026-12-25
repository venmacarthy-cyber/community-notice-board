<?php
session_start();

require_once 'includes/database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check password length
    if (strlen($password) < 8) {

        $message = "Password must be at least 8 characters.";

    }

    // Check if passwords match
    elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";

    }

    else {

        // Check if email already exists
        $check = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->execute([$email]);

        if ($check->fetch()) {

            $message = "Email is already registered.";

        } else {

            // Hash the password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $sql = "INSERT INTO users
                    (fullname, email, password)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $fullname,
                $email,
                $hashed_password
            ]);

            $message = "Registration successful! You can now login.";

        }

    }

}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Create Account</h2>

<form action="register.php"
method="POST">

<label>Full Name:</label>
<input type="text"
name="fullname" required>

<br><br>

<label>Email:</label>
<input type="email"
name="email" required>

<br><br>

<label>Password:</label>
<input type="password"
name="password" required>

<br><br>

<label>Confirm Password:</label>
<input type="password"
name="confirm_password" required>

<br><br>

<button type="submit"
name="register">
    Register
</button>
</form>

</body>
</html>
