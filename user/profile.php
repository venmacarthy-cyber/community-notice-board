<?php

require_once '../includes/auth.php';

checkLogin();

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
</head>
<body>

<h2>My Profile</h2>

<p>Welcome to your profile!</p>

<p>User ID:
<?php echo
htmlspecialchars($_SESSION['user_id']); ?>
</p>
<a href="../logout.php">Logout</a>

</body>
</html>
