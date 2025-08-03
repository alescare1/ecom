<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller-login.php");
    exit();
}

$sellerId = $_SESSION['seller_id'];

// DB connection
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch seller info
$sellerQuery = $conn->query("SELECT name FROM sellers WHERE id = $sellerId");
$seller = $sellerQuery->fetch_assoc();

// Fetch products
$productQuery = $conn->query("SELECT * FROM products WHERE seller_id = $sellerId");
$products = $productQuery->fetch_all(MYSQLI_ASSOC);

// Fetch order count (optional: create an `orders` table with `seller_id`)
$orderQuery = $conn->query("SELECT COUNT(*) as total FROM orders WHERE seller_id = $sellerId");
$orderData = $orderQuery->fetch_assoc();
$totalOrders = $orderData['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard - NextKart</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f7f7f7; }
        h1 { color: #333; }
        .card { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        .product-list img { width: 100px; height: auto; border-radius: 8px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; }
        .logout { text-decoration: none; background: crimson; color: white; padding: 8px 16px; border-radius: 5px; }
        .add-product-btn { background: green; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="topbar">
    <h1>Welcome, <?= htmlspecialchars($seller['name']) ?></h1>
    <a class="logout" href="seller-logout.php">Logout</a>
</div>

<div class="card">
    <h2>Total Orders: <?= $totalOrders ?></h2>
</div>

<div class="card">
    <h2>Your Products</h2>
    <a class="add-product-btn" href="add-product.php">+ Add New Product</a>
    <table class="product-list">
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Price</th>
        </tr>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><img src="<?= htmlspecialchars($product['image']) ?>" alt="Product"></td>
            <td><?= htmlspecialchars($product['title']) ?></td>
            <td>₹<?= htmlspecialchars($product['price']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
