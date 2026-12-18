
<?php
require_once "config.php";

// Create default admin if it does not exist
$adminEmail = "admin@gmail.com";
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $adminEmail);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    $adminName = "Admin";
    $adminPassword = password_hash("admin123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users(name,email,password) VALUES(?,?,?)"
    );
    $stmt->bind_param("sss", $adminName, $adminEmail, $adminPassword);
    $stmt->execute();
}

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 6) {
        echo "<script>alert('Enter valid details. Password must be 6 characters.');</script>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users(name,email,password) VALUES(?,?,?)"
        );
        $stmt->bind_param("sss", $name, $email, $hash);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful. Please login.');</script>";
        } else {
            echo "<script>alert('Email already registered.');</script>";
        }
    }
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            header("Location: " .
                ($email == "admin@gmail.com" ? "admin.php" : "complaint.php"));
            exit;
        }
    }

    echo "<script>alert('Invalid email or password.');</script>";
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
