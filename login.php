<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CNBS - Login</title>

   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/responsive.css">
</head>

<body class="auth-page">

    <header class="auth-header">

        <h2>CNBS</h2>

        <p>
            Don't have an account?
            <a href="register.html">Register here</a>
        </p>

    </header>


    <main class="auth-container">

        <h1>Welcome Back!</h1>

        <p>Log in to your account</p>

        <form id="loginForm">

            <input
                type="text"
                name="username"
                placeholder="Email / Username"
                required>

            <input
                type="password"
                name="password"
                placeholder="Password"
                required>

            <div class="form-options">

                <label>
                    <input type="checkbox"
                           name="remember">
                    Remember me
                </label>

                <a href="#">Forgot Password?</a>

            </div>

            <button type="submit">
                Log in
            </button>

        </form>

        <p>Or</p>

        <button class="google-btn" type="button">
            Continue with Google
        </button>

    </main>
<script src="assets/js/ajax.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
