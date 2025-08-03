<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller-login.php");
    exit;
}

$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $price = floatval($_POST['price']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $image_url = $conn->real_escape_string($_POST['image']); // URL or uploaded path

    $seller_id = $_SESSION['seller_id'];

    $sql = "INSERT INTO products (name, price, category, description, image, seller_id) 
            VALUES ('$name', $price, '$category', '$description', '$image_url', $seller_id)";
    if ($conn->query($sql)) {
        $msg = "✅ Product added successfully!";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Seller Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h2>Add New Product</h2>
    <form method="POST" class="mt-3">
        <input type="text" name="name" class="form-control mb-2" placeholder="Product Name" required>
        <input type="text" name="category" class="form-control mb-2" placeholder="Category" required>
        <input type="number" step="0.01" name="price" class="form-control mb-2" placeholder="Price" required>
        <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
        <input type="text" name="image" class="form-control mb-2" placeholder="Image URL" required>
        <button class="btn btn-success">Add Product</button>
    </form>
    <?php if ($msg) echo "<div class='mt-3 alert alert-info'>$msg</div>"; ?>
    <a href="seller-dashboard.php" class="btn btn-link mt-3">🔙 Back to Dashboard</a>
</body>
</html>
