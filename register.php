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
