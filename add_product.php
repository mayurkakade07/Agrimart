<?php
session_start();

/* Allow only admin */
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit();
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

// Ensure uploads directory exists
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_size = $_FILES['image']['size'];

    if (empty($name) || empty($price) || empty($image)) {
        $_SESSION['message'] = "❌ All fields are required!";
    } elseif ($image_size > 5 * 1024 * 1024) { // 5MB limit
        $_SESSION['message'] = "❌ Image size is too large! (Max 5MB)";
    } else {
        $allowed_ext = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $_SESSION['message'] = "❌ Only JPG, JPEG, PNG & GIF allowed!";
        } else {
            $new_image = time() . "_" . basename($image);
            $target = "uploads/" . $new_image;

            if (move_uploaded_file($image_tmp, $target)) {
                $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
                $stmt->bind_param("sds", $name, $price, $new_image);

                if ($stmt->execute()) {
                    $_SESSION['message'] = "✅ Product added successfully!";
                } else {
                    $_SESSION['message'] = "❌ Database error: " . $conn->error;
                }
                $stmt->close();
            } else {
                $_SESSION['message'] = "❌ Failed to upload image.";
            }
        }
    }
    header("Location: add_product.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product - AgriShop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: url('bg.jpg');
    background-size: cover;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Navbar same as index.php */
.navbar {
    background: rgba(0,0,0,0.7);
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
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
}

.logout-btn:hover {
    background: darkred;
    transform: scale(1.1);
}

/* Content */
.container {
    margin-top: 120px;
    max-width: 600px;
    background: rgba(0,0,0,0.6);
    padding: 30px;
    border-radius: 10px;
    color: white;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: none;
}

button {
    width: 100%;
    padding: 12px;
    background: #f56b2a;
    border: none;
    border-radius: 5px;
    font-size: 18px;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #f39c12;
    transform: scale(1.05);
}

.alert {
    text-align: center;
}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <img src="logo1.jpg" alt="Logo">
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="product1.php">Products</a>
        <a href="add_product.php" class="active">Add Product</a>
        <a href="order.php">Orders</a>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- Form -->
<div class="container">
    <h2 class="text-center mb-4">Add New Product</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-info"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Price ($)</label>
        <input type="number" name="price" step="0.01" required>

        <label>Product Image</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit">Add Product</button>
    </form>
    <br>
    <a href="product1.php" class="btn btn-success w-100">View Products</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
