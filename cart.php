<?php
session_start();

$conn = new mysqli("localhost", "root", "root", "agrishop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* Initialize cart if not set */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ===================== ADD TO CART ===================== */
if (isset($_GET['add'])) {
    $id = intval($_GET['add']);

    $res = $conn->query("SELECT * FROM products WHERE id=$id");
    if ($res->num_rows > 0) {
        $p = $res->fetch_assoc();

        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $p['id'],
                'name' => $p['name'],
                'price' => $p['price'],
                'image' => $p['image'],
                'quantity' => 1
            ];
        }
    }
    header("Location: cart.php");
    exit();
}

/* ===================== INCREASE ===================== */
if (isset($_GET['inc'])) {
    $id = intval($_GET['inc']);
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['quantity']++;
            break;
        }
    }
    header("Location: cart.php");
    exit();
}

/* ===================== DECREASE ===================== */
if (isset($_GET['dec'])) {
    $id = intval($_GET['dec']);
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id && $item['quantity'] > 1) {
            $item['quantity']--;
            break;
        }
    }
    header("Location: cart.php");
    exit();
}

/* ===================== REMOVE ===================== */
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    foreach ($_SESSION['cart'] as $k => $item) {
        if ($item['id'] == $id) {
            unset($_SESSION['cart'][$k]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

/* ===================== EMPTY ===================== */
if (isset($_GET['empty'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart - AgriShop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
    body {
        background-image: url('bg.jpg');
        background-size: cover;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .navbar {
        background: rgba(0,0,0,0.7);
        padding: 10px 20px;
        position: fixed;
        top: 0;
        width: 100%;
        display: flex;
        justify-content: space-between;
    }

    .nav-links a {
        color: white;
        padding: 14px 20px;
        text-decoration: none;
    }

    .nav-links a:hover {
        background: green;
        border-radius: 5px;
    }

    .logout-btn {
        background: red;
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
    }

    .content {
        margin-top: 120px;
        padding: 40px;
        flex: 1;
        background-color: rgba(255,255,255,0.9);
        border-radius: 10px;
    }

    .qty-btn {
        padding: 4px 10px;
        font-weight: bold;
        margin: 0 3px;
    }

    img {
        max-width: 60px;
    }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="product1.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="contact.php">Contact</a>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- CONTENT -->
<div class="content container">
    <h2 class="text-center mb-4">Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p class="text-center">Your cart is empty</p>
    <?php else: ?>
        <table class="table table-bordered text-center align-middle">
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            <?php $grand = 0; foreach ($_SESSION['cart'] as $item): 
                $total = $item['price'] * $item['quantity'];
                $grand += $total;
            ?>
            <tr>
                <td>
                    <img src="uploads/<?php echo $item['image'] ?: 'default.jpg'; ?>" alt="Product">
                </td>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹<?php echo number_format($item['price'],2); ?></td>

                <td>
                    <a href="cart.php?dec=<?php echo $item['id']; ?>" class="btn btn-danger qty-btn">−</a>
                    <?php echo $item['quantity']; ?>
                    <a href="cart.php?inc=<?php echo $item['id']; ?>" class="btn btn-success qty-btn">+</a>
                </td>

                <td>₹<?php echo number_format($total,2); ?></td>

                <td>
                    <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-warning">Remove</a>
                </td>
            </tr>
            <?php endforeach; ?>

            <tr>
                <th colspan="4">Grand Total</th>
                <th colspan="2">₹<?php echo number_format($grand,2); ?></th>
            </tr>
        </table>

        <div class="text-center mt-3">
            <a href="cart.php?empty=1" class="btn btn-danger">Empty Cart</a>
            <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>

<?php $conn->close(); ?>
