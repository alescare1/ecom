<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller-login.php");
    exit();
}

$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$seller_id = $_SESSION['seller_id'];

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id=$delete_id AND seller_id=$seller_id");
    header("Location: manage-products.php");
    exit();
}

$products = $conn->query("SELECT * FROM products WHERE seller_id=$seller_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products - Seller Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f6f6;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        img {
            height: 60px;
            border-radius: 5px;
        }

        .actions a {
            margin: 0 5px;
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }

        .actions a:hover {
            color: red;
        }

        .top-links {
            text-align: right;
            margin-bottom: 15px;
        }

        .top-links a {
            padding: 8px 12px;
            background: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin-left: 10px;
        }

        .top-links a:hover {
            background: #218838;
        }
    </style>
</head>
<body>

    <h2>Manage Your Products</h2>

    <div class="top-links">
        <a href="seller-dashboard.php">Dashboard</a>
        <a href="add-product.php">+ Add Product</a>
        <a href="logout.php">Logout</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Old Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($products->num_rows > 0): ?>
                <?php while($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($row['image1']) ?>" alt="Product"></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td>₹<?= htmlspecialchars($row['price']) ?></td>
                        <td>₹<?= htmlspecialchars($row['old_price']) ?></td>
                        <td><?= htmlspecialchars($row['stock']) ?></td>
                        <td class="actions">
                            <a href="edit-product.php?id=<?= $row['id'] ?>">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No products found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
