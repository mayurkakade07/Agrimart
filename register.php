<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Default role
    $role = 'user';

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO users (name, role, email, password) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $name, $role, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Email already exists or error occurred');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <form action="register.php" method="POST">
        <h2>Register</h2>

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>

        <p style="margin-top:10px;">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </form>

</body>
</html>
