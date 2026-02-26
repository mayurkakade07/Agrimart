<?php
session_start();

/* Allow only admin */
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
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

/* Get product ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid product ID.");
}

$product_id = intval($_GET['id']);

/* Fetch current product data */
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Product not found.");
}
$product = $result->fetch_assoc();
$stmt->close();

/* Handle form submission */
$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);

    if (!empty($name) && $price > 0) {

        // Handle image upload
        $image_name = $product['image']; // default current image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $target_dir = "uploads/";
            $image_name = time() . "_" . basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;

            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $check = getimagesize($_FILES["image"]["tmp_name"]);

            if ($check !== false && in_array($imageFileType, ['jpg','jpeg','png','gif'])) {
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

                // Delete old image file if exists
                if (!empty($product['image']) && file_exists("uploads/" . $product['image'])) {
                    unlink("uploads/" . $product['image']);
                }

            } else {
                $errorMessage = "Invalid image file.";
            }
        }

        if (empty($errorMessage)) {
            $update_stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?");
            $update_stmt->bind_param("sdsi", $name, $price, $image_name, $product_id);
            if ($update_stmt->execute()) {
                $successMessage = "Product updated successfully!";
                // Refresh product data
                $product['name'] = $name;
                $product['price'] = $price;
                $product['image'] = $image_name;
            } else {
                $errorMessage = "Error updating product.";
            }
            $update_stmt->close();
        }

    } else {
        $errorMessage = "Name and price are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product - AgriShop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    padding: 20px;
}
.container {
    max-width: 600px;
    background: white;
    padding: 30px;
    margin: auto;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}
img {
    max-width: 100%;
    margin-bottom: 15px;
}
.success { background: #d4edda; color: #155724; padding: 10px; border-radius:5px; margin-bottom: 15px; }
.error { background: #f8d7da; color: #721c24; padding: 10px; border-radius:5px; margin-bottom: 15px; }
</style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Edit Product</h2>

    <?php if(!empty($successMessage)): ?>
        <div class="success"><?php echo htmlspecialchars($successMessage); ?></div>
    <?php endif; ?>

    <?php if(!empty($errorMessage)): ?>
        <div class="error"><?php echo htmlspecialchars($errorMessage); ?></div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price (₹)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($product['price']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
        </div>
        <div class="mb-3">
            <label class="form-label">Change Image</label>
            <input type="file" name="image" class="form-control">
            <small class="text-muted">Leave blank to keep current image.</small>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update Product</button>
        <a href="product1.php" class="btn btn-secondary w-100 mt-2">Back to Products</a>
    </form>
</div>

</body>
</html>

<?php $conn->close(); ?>
