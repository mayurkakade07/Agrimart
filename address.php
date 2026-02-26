<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['order_details'] = $_POST; // Store order details in session
} 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Address</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="cart-container">
        <h2>Enter Your Shipping Details</h2>
        <form action="payment.php" method="POST">
            <input type="hidden" name="subtotal" value="<?= $_SESSION['order_details']['subtotal']; ?>">
            <input type="hidden" name="tax" value="<?= $_SESSION['order_details']['tax']; ?>">
            <input type="hidden" name="total" value="<?= $_SESSION['order_details']['total']; ?>">
            
            <?php foreach ($_SESSION['order_details']['products'] as $id => $product) { ?>
                <input type="hidden" name="products[<?= $id; ?>][name]" value="<?= $product['name']; ?>">
                <input type="hidden" name="products[<?= $id; ?>][price]" value="<?= $product['price']; ?>">
                <input type="hidden" name="products[<?= $id; ?>][quantity]" value="<?= $product['quantity']; ?>">
            <?php } 
            ?>

            <label for="name">Full Name:</label>
            <input type="text" name="name" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" name="phone" required>

            <label for="address">Shipping Address:</label>
            <textarea name="address" required></textarea>

            <button type="submit" class="checkout-btn">Proceed to Payment</button>
        </form>
    </div>

</body>
</html>
