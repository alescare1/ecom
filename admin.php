<?php
include("includes/db.php");
session_start();

// Optional admin login protection
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: admin-login.php");
//     exit;
// }

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $image);

    $stmt = $conn->prepare("INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $name, $price, $desc, $image);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - NextKart</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }
        h2 {
            margin-top: 40px;
            color: #333;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        form input, form textarea {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        form button {
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            margin-top: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .product, .order {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .product img {
            width: 100px;
            height: auto;
            margin-right: 15px;
        }
        .flex {
            display: flex;
            align-items: center;
        }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin-top: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #eee;
            text-align: left;
        }
        th {
            background: #f0f0f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 Admin Panel - NextKart</h1>

        <!-- Add Product Form -->
        <h2>Add Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Price</label>
            <input type="number" name="price" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Image</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit" name="add_product">Add Product</button>
        </form>

        <!-- Product List -->
        <h2>📦 All Products</h2>
        <?php
        $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<div class='product flex'>";
            echo "<img src='uploads/{$row['image']}' alt='{$row['name']}'>";
            echo "<div><strong>{$row['name']}</strong><br>₹ {$row['price']}<br>{$row['description']}</div>";
            echo "</div>";
        }
        ?>

        <!-- Order List -->
        <h2>📑 All Orders</h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Product ID</th>
                <th>Qty</th>
                <th>Time</th>
            </tr>
            <?php
            $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
            while ($order = $orders->fetch_assoc()) {
                echo "<tr>";
                echo "<td>#{$order['id']}</td>";
                echo "<td>{$order['customer_name']}</td>";
                echo "<td>{$order['customer_phone']}</td>";
                echo "<td>{$order['address']}</td>";
                echo "<td>{$order['payment_method']}</td>";
                echo "<td>{$order['status']}</td>";
                echo "<td>{$order['product_id']}</td>";
                echo "<td>{$order['quantity']}</td>";
                echo "<td>{$order['created_at']}</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
