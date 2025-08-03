<?php
session_start();

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];

// DB connection
$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_39327002",
    "dMXbCbxRoNfC",
    "if0_39327002_nextkart"
);

if ($conn->connect_error) {
    die("<h2 style='color:red'>❌ DB Connection Failed: " . htmlspecialchars($conn->connect_error) . "</h2>");
}

// Fetch seller info
$stmt = $conn->prepare("SELECT name FROM sellers WHERE id = ?");
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$stmt->bind_result($seller_name);
$stmt->fetch();
$stmt->close();

// Fetch seller's products
$products = [];
$res = $conn->query("SELECT * FROM products WHERE seller_id = $seller_id");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }
}

// Fetch seller's orders
$orders = [];
$res2 = $conn->query("SELECT o.*, p.name AS product_name 
                      FROM orders o 
                      JOIN products p ON o.product_id = p.id 
                      WHERE o.seller_id = $seller_id 
                      ORDER BY o.id DESC");
if ($res2) {
    while ($row = $res2->fetch_assoc()) {
        $orders[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Seller Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Welcome, <?php echo htmlspecialchars($seller_name); ?>!</h1>
<a href="logout.php">Logout</a>

<h2>Your Products</h2>
<a href="add_product.php">➕ Add New Product</a>
<table border="1" cellpadding="8" cellspacing="0">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Category</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if (!empty($products)): ?>
<?php foreach ($products as $product): ?>
<tr>
<td><?php echo $product['id']; ?></td>
<td><?php echo htmlspecialchars($product['name']); ?></td>
<td>₹<?php echo htmlspecialchars($product['price']); ?></td>
<td><?php echo htmlspecialchars($product['category']); ?></td>
<td><a href="edit_product.php?id=<?php echo $product['id']; ?>">Edit</a></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="5">No products yet.</td></tr>
<?php endif; ?>
</tbody>
</table>

<h2>Your Orders</h2>
<table border="1" cellpadding="8" cellspacing="0">
<thead>
<tr>
<th>Order ID</th>
<th>Product</th>
<th>Customer</th>
<th>Address</th>
<th>Payment</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php if (!empty($orders)): ?>
<?php foreach ($orders as $order): ?>
<tr>
<td><?php echo $order['id']; ?></td>
<td><?php echo htmlspecialchars($order['product_name']); ?></td>
<td><?php echo htmlspecialchars($order['customer_name']); ?></td>
<td><?php echo htmlspecialchars($order['address']); ?></td>
<td><?php echo htmlspecialchars($order['payment_method']); ?></td>
<td><?php echo htmlspecialchars($order['status']); ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="6">No orders yet.</td></tr>
<?php endif; ?>
</tbody>
</table>

</body>
</html>
