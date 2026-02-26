<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "agrishop";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add to Cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fertilizer_id'])) {
    $id = $_POST['fertilizer_id'];
    $sql = "SELECT * FROM fertilizers WHERE id = $id";
    $result = $conn->query($sql);
    if ($row = $result->fetch_assoc()) {
        $_SESSION['cart'][$id] = ['name' => $row['name'], 'price' => $row['price']];
    }
}

$sql = "SELECT * FROM fertilizers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fertilizers</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            text-align: center;
        }

        .navbar {
            background: #2c3e50;
            padding: 10px 0;
            text-align: left;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            display: inline-block;
            font-size: 18px;
        }

        .navbar a:hover {
            background: #16a085;
            border-radius: 5px;
        }

        .fertilizers-container {
            margin-top: 80px;
            padding: 20px;
        }

        .fertilizer-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .fertilizer-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 250px;
        }

        .fertilizer-card img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .fertilizer-card h3 {
            margin: 10px 0;
        }

        .fertilizer-card p {
            color: #16a085;
            font-size: 18px;
            font-weight: bold;
        }

        .fertilizer-card button {
            background: #16a085;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 16px;
        }

        .fertilizer-card button:hover {
            background: #1abc9c;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="fertilizers.php">Fertilizers</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">Orders</a>
        <a href="contact.php">Contact</a>
    </div>

    <div class="fertilizers-container">
        <h2>Our Fertilizers</h2>
        <div class="fertilizer-grid">
            <?php
            while ($row = $result->fetch_assoc()) {
                echo "<div class='fertilizer-card'>
                        <img src='" . $row['image'] . "' alt='" . $row['name'] . "'>
                        <h3>" . $row['name'] . "</h3>
                        <p>$" . $row['price'] . "</p>
                        <form action='fertilizers.php' method='POST'>
                            <input type='hidden' name='fertilizer_id' value='" . $row['id'] . "'>
                            <button type='submit'>Add to Cart</button>
                        </form>
                        <form action='checkout.php' method='POST'>
                            <input type='hidden' name='fertilizer_id' value='" . $row['id'] . "'>
                            <input type='hidden' name='fertilizer_name' value='" . $row['name'] . "'>
                            <input type='hidden' name='fertilizer_price' value='" . $row['price'] . "'>
                            <button type='submit' class='buy-now-btn'>Buy Now</button>
                        </form>
                      </div>";
            }
            ?>
        </div>
    </div>

</body>
</html>

<?php $conn->close(); ?>
