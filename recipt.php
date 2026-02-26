<?php
session_start();
if (!isset($_SESSION['receipt'])) {
    header("Location: order.php");
    exit();
}

$receipt = $_SESSION['receipt'];
unset($_SESSION['receipt']); // Clear session after showing receipt
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Receipt</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="cart-container">
        <h2>Order Receipt</h2>
        <p><strong>Name:</strong> <?= $receipt['name']; ?></p>
        <p><strong>Phone:</strong> <?= $receipt['phone']; ?></p>
        <p><strong>Address:</strong> <?= $receipt['address']; ?></p>
        <h3>Order Summary</h3>
        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>
            <?php foreach ($receipt['products'] as $product) { ?>
            <tr>
                <td><?= $product['name']; ?></td>
                <td>$<?= number_format($product['price'], 2); ?></td>
                <td><?= $product['quantity']; ?></td>
            </tr>
            <?php } ?>
        </table>
      <h2>Total: $<?= number_format($receipt['total'], 2); ?></h2>
        <button onclick="window.print()">Print Receipt</button>
    </div>

</body>
</html>
