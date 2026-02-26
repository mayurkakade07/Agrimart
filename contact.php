<?php
session_start();

// Display messages
$successMessage = $_SESSION['successMessage'] ?? "";
$errorMessage = $_SESSION['errorMessage'] ?? "";

// Clear messages
unset($_SESSION['successMessage'], $_SESSION['errorMessage']);

// Database connection
$conn = new mysqli("localhost", "root", "root", "agrishop");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    if ($name && $email && $message) {
        $stmt = $conn->prepare("INSERT INTO messages (name,email,message) VALUES (?,?,?)");
        $stmt->bind_param("sss",$name,$email,$message);
        if($stmt->execute()){ $_SESSION['successMessage']="Message successfully sent!"; }
        else { $_SESSION['errorMessage']="Error sending message. Please try again."; }
        $stmt->close();
    } else { $_SESSION['errorMessage']="All fields are required!"; }

    $conn->close();
    header("Location: contact.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - AgriShop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body {
    font-family: Arial,sans-serif;
    margin:0; padding:0;
    background-image: url('contact1.jpg');
    background-size: cover;
    min-height: 100vh;
    color:white;
    display:flex;
    flex-direction:column;
}
h1{
    background-color: #fa8435ff;
    padding: 10px;
    width: 90%;
    border-radius: 10px;
}
/* Navbar exactly like index.php */
.navbar {
    background: rgba(0,0,0,0.7);
    padding:10px 20px;
    position: fixed;
    top:0; width:100%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    z-index:1000;
}
.navbar img { height:40px; margin-right:20px; }
.nav-links {
    display:flex;
    align-items:center;
}
.nav-links a {
    color:white; text-decoration:none;
    padding:14px 20px; font-size:18px;
}
.nav-links a:hover { background:green; border-radius:5px; }
.logout-btn {
    background:red; color:white;
    padding:10px 15px; border-radius:8px;
    font-weight:bold; text-decoration:none;
}

/* Main content */
.container { margin-top:120px; flex-grow:1; padding:50px; }
.form-container {
    background: rgba(0,0,0,0.6); padding:40px; border-radius:10px;
    max-width:600px; margin:auto; box-shadow:0px 10px 30px rgba(0,0,0,0.4);
}
.form-container input, .form-container textarea {
    width:100%; padding:12px; margin:10px 0;
    border:none; border-radius:5px;
    background: rgba(255,255,255,0.2);
    color:white; font-size:16px;
}
.form-container button {
    width:100%; padding:12px;
    background:#f56b2a; color:white; font-size:18px;
    border-radius:5px; cursor:pointer; transition:0.3s;
}
.form-container button:hover { background:#f39c12; transform:scale(1.05); }

.success-message, .error-message {
    font-weight:bold; margin-bottom:20px;
    padding:10px; border-radius:5px; text-align:center;
}
.success-message { background:green; color:white; }
.error-message { background:red; color:white; }
</style>
</head>
<body>

<!-- Navbar like index.php -->
<div class="navbar">
    <div style="display:flex; align-items:center;">
        <img src="logo1.jpg" alt="Logo">
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="product1.php">Products</a>
            <a href="order.php">Orders</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- Contact Form -->
<div class="container">
    <center><h1>Contact Us</h1></center>
    <?php if ($successMessage): ?>
        <div class="success-message"><?php echo htmlspecialchars($successMessage); ?></div>
    <?php elseif ($errorMessage): ?>
        <div class="error-message"><?php echo htmlspecialchars($errorMessage); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <h2>We'd love to hear from you!</h2>
        <form method="POST" action="contact.php">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</div>

</body>
</html>
