<?php
session_start();

/* Allow only logged-in users */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* Database connection */
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "agrishop";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* Fetch products */
$sql = "SELECT id, name, price, image FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products - AgriShop</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: url('bg.jpg');
    background-size: cover;
    color: red;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* ===== NAVBAR (SAME AS INDEX.PHP) ===== */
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

/* ===== CONTENT ===== */
.main-content {
    margin-top: 140px; /* Adjusted for admin button */
    padding: 40px;
    flex: 1;
}

.card img {
    height: 200px;
    object-fit: cover;
}

/* Admin Add Product Button */
.add-product-btn {
    margin-bottom: 20px;
}

/* ===== FOOTER ===== */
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
        <a href="cart.php">Cart</a>
        <a href="order.php">Orders</a>
        <a href="contact.php">Contact</a>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- CONTENT -->
<div class="main-content container">
    <h2 class="text-center mb-4">Available Products</h2>

    <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
        <div class="text-end add-product-btn">
            <a href="add_product.php" class="btn btn-success">
                + Add Product
            </a>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top">

                        <div class="card-body text-center">
                            <h5 class="card-title">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </h5>

                            <p class="fw-bold text-success">
                                Price: ₹<?php echo number_format($row['price'], 2); ?>
                            </p>

                            <a href="cart.php?add=<?php echo (int)$row['id']; ?>" class="btn btn-primary btn-sm">
                                Add to Cart
                            </a>

                            <a href="checkout.php?buy=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-sm">
                                Buy Now
                            </a>

                            <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
                                <div class="mt-2">
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">
                                        Edit
                                    </a>
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>"
                                       onclick="return confirm('Are you sure?');"
                                       class="btn btn-danger btn-sm">
                                        Delete
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No products available.</p>
        <?php endif; ?>
    </div>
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
            <h5>Address</h5>
            <p>Baramati</p>
        </div>
    </div>
</footer>

</body>
</html>

<?php $conn->close(); ?>
