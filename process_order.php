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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    // Get posted data
    $product_id = intval($_POST['product_id']);
    $price = floatval($_POST['price']);
    $customer_name = $conn->real_escape_string(trim($_POST['customer_name']));
    $customer_email = $conn->real_escape_string(trim($_POST['customer_email']));
    $customer_address = $conn->real_escape_string(trim($_POST['customer_address']));
    $payment_method = $conn->real_escape_string(trim($_POST['payment_method']));
    
    // For simplicity, we assume quantity is 1 per "Buy Now" purchase.
    $total_amount = $price;
    
    // Insert the order into the orders table
    $sql = "INSERT INTO orders (product_id, customer_name, customer_email, customer_address, total_amount, payment_method, status) 
            VALUES ($product_id, '$customer_name', '$customer_email', '$customer_address', $total_amount, '$payment_method', 'Pending')";
    
    if ($conn->query($sql) === TRUE) {
        $order_id = $conn->insert_id;
        echo "<script>alert('Order placed successfully! Order ID: $order_id'); window.location='order.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid Request.";
}

$conn->close();
?>
