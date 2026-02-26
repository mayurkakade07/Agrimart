<?php
session_start();
$conn = new mysqli("localhost", "root", "root", "agrishop");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

/* ===================== Handle Order Submission ===================== */
if (isset($_POST['place_order'])) {
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_address = trim($_POST['customer_address']);
    $payment_method = $_POST['payment_method'];

    /* If cart exists, process all items */
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            $total_amount = $item['price'] * $quantity;

            $stmt = $conn->prepare("
                INSERT INTO orders 
                (product_id, customer_name, customer_email, customer_address, quantity, total_amount, payment_method, status, order_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
            ");
            $stmt->bind_param("isssids", $product_id, $customer_name, $customer_email, $customer_address, $quantity, $total_amount, $payment_method);
            $stmt->execute();
        }
        unset($_SESSION['cart']); // Empty cart after order
        echo "<script>alert('✅ Order placed successfully!'); window.location='index.php';</script>";
        exit();
    } 
    /* If single product checkout (buy=ID) */
    elseif (isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        if ($quantity < 1) $quantity = 1;

        $res = $conn->query("SELECT * FROM products WHERE id=$product_id");
        if ($res->num_rows > 0) {
            $product = $res->fetch_assoc();
            $total_amount = $product['price'] * $quantity;

            $stmt = $conn->prepare("
                INSERT INTO orders 
                (product_id, customer_name, customer_email, customer_address, quantity, total_amount, payment_method, status, order_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
            ");
            $stmt->bind_param("isssids", $product_id, $customer_name, $customer_email, $customer_address, $quantity, $total_amount, $payment_method);
            $stmt->execute();
            echo "<script>alert('✅ Order placed successfully!'); window.location='index.php';</script>";
            exit();
        } else {
            die("Product not found.");
        }
    } else {
        die("No items to checkout.");
    }
}

/* ===================== Determine items to display ===================== */
$checkout_items = [];

/* Single product checkout */
if (isset($_GET['buy'])) {
    $product_id = intval($_GET['buy']);
    $res = $conn->query("SELECT * FROM products WHERE id=$product_id");
    if ($res->num_rows > 0) $checkout_items[] = $res->fetch_assoc();
    else die("Product not found.");
}
/* Cart checkout */
elseif (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $checkout_items = $_SESSION['cart'];
} else {
    die("No items to checkout.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - AgriShop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { font-family: Arial,sans-serif; background:#f8f9fa; }
.container { margin-top:80px; }
.card img { height:150px; object-fit:cover; }
</style>
</head>
<body>

<div class="container">
<h2 class="text-center mb-4">Checkout</h2>

<form method="POST">
<div class="row">
<?php foreach ($checkout_items as $item): ?>
    <div class="col-md-6 mb-3">
        <div class="card">
            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="card-img-top">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                <p class="card-text">Price: ₹<?php echo number_format($item['price'],2); ?></p>
                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                <div class="mb-2">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" value="<?php echo isset($item['quantity']) ? $item['quantity'] : 1; ?>" min="1" class="form-control">
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<div class="mb-3">
    <label for="customer_name">Full Name</label>
    <input type="text" name="customer_name" id="customer_name" class="form-control" required>
</div>
<div class="mb-3">
    <label for="customer_email">Email</label>
    <input type="email" name="customer_email" id="customer_email" class="form-control" required>
</div>
<div class="mb-3">
    <label for="customer_address">Address</label>
    <textarea name="customer_address" id="customer_address" class="form-control" rows="3" required></textarea>
</div>
<div class="mb-3">
    <label for="payment_method">Payment Method</label>
    <select name="payment_method" id="payment_method" class="form-select">
        <option value="COD">Cash on Delivery</option>
        <option value="Online">Online Payment</option>
    </select>
</div>

<button type="submit" name="place_order" class="btn btn-success w-100">Place Order</button>
</form>

</div>
</body>
</html>

<?php $conn->close(); ?>
