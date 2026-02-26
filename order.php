<?php
session_start();
include 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get session info
$user_name  = $_SESSION['username']; // Logged-in user's name
$user_email = $_SESSION['email'];    // Logged-in user's email
$user_role  = strtolower($_SESSION['role']); // admin or user

// Database connection
$conn = new mysqli("localhost", "root", "root", "agrishop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update Order Status (admin only)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status']) && $user_role === 'admin') {
    $order_id   = intval($_POST['order_id']);
    $new_status = $_POST['status'];

    // Validate status before updating
    $valid_status = ['Pending','Processing','Completed','Cancelled'];
    if (in_array($new_status, $valid_status)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "✅ Order status updated successfully!";
        } else {
            $_SESSION['message'] = "❌ Error updating order status.";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "❌ Invalid status selected!";
    }
    header("Location: order.php");
    exit();
}

// Fetch Orders
if ($user_role === 'admin') {
    $sql    = "SELECT o.id, o.customer_name, o.customer_email, o.customer_address, 
                      p.name AS product_name, o.quantity, o.total_amount, o.status, o.order_date
               FROM orders o 
               JOIN products p ON o.product_id = p.id
               ORDER BY o.order_date DESC";
    $result = $conn->query($sql);
} else {
    $sql  = "SELECT o.id, o.customer_name, o.customer_email, o.customer_address, 
                    p.name AS product_name, o.quantity, o.total_amount, o.status, o.order_date
             FROM orders o 
             JOIN products p ON o.product_id = p.id
             WHERE o.customer_email = ?
             ORDER BY o.order_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Management - AgriShop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { font-family: Arial, sans-serif; margin:0; display:flex; flex-direction:column; min-height:100vh; background:#f4f4f4;}
.navbar { background:rgba(0,0,0,0.7); padding:10px 20px; position:fixed; top:0; width:100%; display:flex; align-items:center; justify-content:space-between; z-index:1000; }
.navbar img { height:40px; }
.nav-links { display:flex; align-items:center; flex-grow:1; }
.nav-links a { color:white; text-decoration:none; padding:14px 20px; font-size:18px; }
.nav-links a:hover, .nav-links a.active { background:green; border-radius:5px; }
.logout-btn { background:red; color:white; padding:8px 15px; border-radius:5px; text-decoration:none; font-weight:bold; }
.main-content { flex:1; margin-top:120px; padding:20px; }
</style>
</head>
<body>

<nav class="navbar">
    <a href="index.php"><img src="logo1.jpg" alt="Logo"></a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="product1.php">Products</a>
        <a href="order.php" class="active">Orders</a>
        <a href="contact.php">Contact</a>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="main-content container">
    <h2 class="text-center my-4">Order Management</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-info"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <?php if ($result->num_rows == 0): ?>
        <p class="text-center">No orders found.</p>
    <?php else: ?>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Order Date</th>
                <?php if ($user_role === 'admin') echo "<th>Action</th>"; ?>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
                <td><?php echo htmlspecialchars($row['customer_address']); ?></td>
                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹<?php echo number_format($row['total_amount'],2); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td><?php echo $row['order_date']; ?></td>
                <?php if ($user_role === 'admin'): ?>
                <td>
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <select name="status" class="form-select form-select-sm mb-1">
                            <option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
                            <option value="Processing" <?php if($row['status']=="Processing") echo "selected"; ?>>Processing</option>
                            <option value="Completed" <?php if($row['status']=="Completed") echo "selected"; ?>>Completed</option>
                            <option value="Cancelled" <?php if($row['status']=="Cancelled") echo "selected"; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-sm btn-success">Update</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

</body>
</html>

<?php $conn->close(); ?>
