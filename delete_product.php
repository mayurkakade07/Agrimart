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

/* Check if product ID is provided */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid product ID.");
}

$product_id = intval($_GET['id']);

/* Fetch the product to get image name */
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Product not found.");
}
$product = $result->fetch_assoc();
$stmt->close();

/* Delete product from database */
$delete_stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$delete_stmt->bind_param("i", $product_id);

if ($delete_stmt->execute()) {
    // Delete image file if exists
    if (!empty($product['image']) && file_exists("uploads/" . $product['image'])) {
        unlink("uploads/" . $product['image']);
    }
    $delete_stmt->close();
    $conn->close();

    // Redirect back to product page with success message
    $_SESSION['message'] = "✅ Product deleted successfully!";
    header("Location: product1.php");
    exit();
} else {
    $delete_stmt->close();
    $conn->close();
    die("Error deleting product.");
}
?>
