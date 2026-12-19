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
