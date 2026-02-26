<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "agrishop";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Agri Shop</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('bg.jpg');
            background-size: cover;
            color: red;
            text-align: center;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(0, 0, 0, 0.7);
            padding: 10px 20px;
            position: fixed;
            top: 0;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1000;
        }

        .navbar img {
            height: 40px;
            margin-right: 20px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-grow: 1;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            font-size: 18px;
        }

        .nav-links a:hover {
            background: green;
            border-radius: 5px;
        }

        .logout-btn {
            background: red;
            position: absolute;
            top: 10px;
            right: 40px;
            padding: 10px 15px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: darkred;
            transform: scale(1.1);
        }

        .content {
            margin-top: 120px;
            flex-grow: 1;
            padding: 50px;
        }

        h1 {
            font-size: 40px;
        }

        .btn {
            background: blue;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        .btn:hover {
            background: darkblue;
        }

        .footer {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 20px;
            margin-top: auto;
        }

        .footer .container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <img src="logo1.jpg" alt="Logo">
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="product1.php">Products</a>
        <a href="order.php">Orders</a>
        <a href="cart.php">Cart</a>
        <a href="contact.php">Contact</a>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>Your one-stop solution for farm products and more.</p>

    <a href="product1.php" class="btn">Explore Products</a>

    <?php
    // ADMIN ONLY BUTTON
    if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin') {
    ?>
        <a href="add_product.php" class="btn">Add Products</a>
    <?php } ?>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div>
            <h5>About Us</h5>
            <p>The customer is very important</p>
        </div>
        <div>
            <h5>Contact Us</h5>
            <p>Phone: 8010326662</p>
            <p>Email: riya777@gmail.com</p>
        </div>
        <div>
            <h5>Follow Us</h5>
            <p>
                <a href="#">Facebook</a> |
                <a href="#">Twitter</a> |
                <a href="#">Instagram</a>
            </p>
        </div>
        <div>
            <h5>Address</h5>
            <p>Baramati</p>
        </div>
    </div>
</footer>

</body>
</html>
