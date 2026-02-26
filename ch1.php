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

// Ensure cart session is set
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location.href='product1.php';</script>";
    exit();
}

// Fetch cart items from session
$cartItems = $_SESSION['cart'];
$totalAmount = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AgriShop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            padding: 20px;
            margin-bottom: 20px;
        }
        .btn-primary {
            background: green;
            border: none;
        }
        .btn-primary:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center my-4">Checkout</h2>

    <!-- Cart Summary -->
    <div class="card">
        <h4>Your Order Summary</h4>
        <ul class="list-group">
            <?php foreach ($cartItems as $id => $quantity):
                $productQuery = $conn->query("SELECT * FROM products WHERE id = $id");
                if ($productRow = $productQuery->fetch_assoc()):
                    $subtotal = $productRow['price'] * $quantity;
                    $totalAmount += $subtotal;
            ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?php echo htmlspecialchars($productRow['name']); ?> 
                    (x<?php echo $quantity; ?>) 
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </li>
            <?php endif; endforeach; ?>
        </ul>
        <h5 class="mt-3">Total Amount: $<?php echo number_format($totalAmount, 2); ?></h5>
    </div>

    <!-- Checkout Form -->
    <div class="card">
        <h4>Billing Details</h4>
        <form action="process_order.php" method="POST">
            <input type="hidden" name="total_amount" value="<?php echo $totalAmount; ?>">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Shipping Address</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="COD">Cash on Delivery (COD)</option>
                    <option value="online">Online Payment</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Place Order</button>
        </form>
    </div>
</div>

</body>
</html>
