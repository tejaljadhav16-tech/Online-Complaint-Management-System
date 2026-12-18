
<?php
require_once "auth.php";

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['email'] == "admin@gmail.com") {
        header("Location: admin.php");
    } else {
        header("Location: complaint.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Complaint Management System</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<div class="container">
    <h1>Online Complaint Management System</h1>
    <p class="subtitle">Register or login to manage your complaints.</p>

    <div class="forms">
        <div class="form-box">
            <h2>User Registration</h2>

            <form method="POST" action="auth.php" onsubmit="return validateRegister()">
                <input type="text" name="name" id="name"
                       placeholder="Full Name" required>

                <input type="email" name="email"
                       placeholder="Email Address" required>

                <input type="password" name="password" id="regpassword"
                       placeholder="Password (minimum 6 characters)" required>

                <button type="submit" name="register">Register</button>
            </form>
        </div>

        <div class="form-box">
            <h2>User Login</h2>

            <form method="POST" action="auth.php">
                <input type="email" name="email"
                       placeholder="Email Address" required>

                <input type="password" name="password"
                       placeholder="Password" required>

                <button type="submit" name="login">Login</button>
            </form>
        </div>
    </div>

    <p>Admin Login: Use the admin credentials provided in the project.</p>
</div>

</body>
</html>
