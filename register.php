<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CNBS - Register</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body class="auth-page">

    <header class="auth-header">

        <h2>CNBS</h2>

        <p>
            Already have an account?
            <a href="login.html">Log In</a>
        </p>

    </header>


    <main class="auth-container">

        <h1>Create Account</h1>

        <p>Join our Community!</p>

        <form id="registerForm">

            <input
                type="text"
                name="username"
                placeholder="Username"
                required>

            <input
                type="email"
                name="email"
                placeholder="Email"
                required>

            <input
                type="password"
                name="password"
                placeholder="Password"
                required>

            <input
                type="password"
                name="confirmPassword"
                placeholder="Confirm Password"
                required>

            <button type="submit">
                Register
            </button>

        </form>

    </main>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
