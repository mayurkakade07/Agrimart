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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $subtotal = $_POST['subtotal'];
    $tax = $_POST['tax'];
    $total = $_POST['total'];

    // Store order in the database
    foreach ($_POST['products'] as $product) {
        $product_name = $product['name'];
        $product_price = $product['price'];
        $quantity = $product['quantity'];
        $total_price = $product_price * $quantity;

        $sql = "INSERT INTO orders (product_name, product_price, quantity, total_price, customer_name, customer_phone, customer_address, order_date)
                VALUES ('$product_name', '$product_price', '$quantity', '$total_price', '$name', '$phone', '$address', NOW())";
        $conn->query($sql);
    }

    // Clear session cart after storing order
    unset($_SESSION['cart']);

    // Redirect to receipt page
    $_SESSION['receipt'] = [
        'name' => $name,
        'phone' => $phone,
        'address' => $address,
        'total' => $total,
        'products' => $_POST['products']
    ];
    header("Location: receipt.php");
    exit();
} else {
    header("Location: cart.php");
    exit();
}

$conn->close();
?>
