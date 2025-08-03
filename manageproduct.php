<?php
// DB CONNECTION
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add Product Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $store_id = $_POST['store_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];

    // Handle Image Upload
    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file;
        }
    }

    // Insert Product into Database
    $stmt = $conn->prepare("INSERT INTO products (store_id, name, description, price, stock, category, image_url, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssisss", $store_id, $name, $description, $price, $stock, $category, $image_url);

    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!'); window.location='manageproduct.php';</script>";
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Fetch all products for listing
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 30px; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 10px; padding: 10px 15px; background: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f8f9fa; }
        img { height: 50px; }
    </style>
</head>
<body>

<h2>Add New Product</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Store ID</label>
    <input type="text" name="store_id" required>

    <label>Product Name</label>
    <input type="text" name="name" required>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <label>Price</label>
    <input type="number" step="0.01" name="price" required>

    <label>Stock</label>
    <input type="number" name="stock" required>

    <label>Category</label>
    <input type="text" name="category" required>

    <label>Upload Image</label>
    <input type="file" name="image" accept="image/*" required>

    <button type="submit">Add Product</button>
</form>

<hr>
<h2>All Products</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Store</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Image</th>
            <th>Category</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['store_id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>₹<?= $row['price'] ?></td>
            <td><?= $row['stock'] ?></td>
            <td><img src="<?= $row['image_url'] ?>" alt="Image"></td>
            <td><?= $row['category'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
