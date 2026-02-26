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

// Fetch Products
$sql = "SELECT * FROM products ORDER BY id DESC";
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
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      font-family: Arial, sans-serif;
      background-image: url('bg.jpg');
      background-size: cover;
      color: red;
      text-align: center;
    }
    /* Navbar Styling */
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
    /* Logout Button */
    .logout-btn {
      background: red;
      position: absolute;
      top: 10px;
      right: 40px;
      padding: 10px 15px;
      border-radius: 8px;
      color: white !important;
      text-decoration: none;
      font-size: 18px;
      font-weight: bold;
      transition: 0.1s ease-in-out;
    }
    .logout-btn:hover {
      background: darkred;
      transform: scale(1.1);
    }
    /* Main Content Wrapper */
    .main-content {
      flex: 1;
      margin-top: 120px; /* To avoid overlap with fixed navbar */
      padding: 50px;
    }
    /* Product List Styling */
    .card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }
    .card img {
      height: 200px;
      object-fit: cover;
    }
    /* Footer Styling */
    .footer {
      background: rgba(0, 0, 0, 0.7);
      color: white;
      padding: 20px;
      margin-top: auto;
      min-height: 150px;
    }
    .footer .container {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
    }
    .footer h5 {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <!-- Navigation Bar -->
  <div class="navbar">
    <img src="logo1.jpg" alt="Logo"> <!-- Logo -->
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="product1.php" class="active">Products</a>
      <a href="cart.php">Cart</a>
      <a href="order.php">Orders</a>
      <a href="contact.php">Contact</a>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content container">
    <h2 class="text-center my-4">Available Products</h2>
    <div class="row">
      <?php while ($row = $result->fetch_assoc()): 
        // Check if image exists, if not, use default image
        $imagePath = !empty($row['image']) 
        ? htmlspecialchars($row['image']) 
        : "default.jpg";
      ?>
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm">
          <img src="<?php echo htmlspecialchars($imagePath); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>" onerror="this.onerror=null;this.src='default.jpg';">

            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
              <p class="card-text text-success fw-bold">Price: ₹<?php echo number_format($row['price'], 2); ?></p>
              <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn btn-primary">Add to Cart</a>
              <a href="checkout.php?buy=<?php echo $row['id']; ?>" class="btn btn-warning">Buy Now</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Footer -->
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

<?php $conn->close(); ?>
