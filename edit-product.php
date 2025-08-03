<?php
session_start();
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");

if ($conn->connect_error) {
    die("DB Connection Failed: " . htmlspecialchars($conn->connect_error));
}

// Check if product ID is set
if (!isset($_GET['id'])) {
    echo "Product ID missing!";
    exit;
}

$product_id = intval($_GET['id']);
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $old_price = $_POST["old_price"];
    $rating = $_POST["rating"];
    $reviews = $_POST["reviews"];
    $description = $_POST["description"];
    $badge = $_POST["badge"];

    // Handle optional image upload
    $image = $_POST["existing_image"];
    if (isset($_FILES["image"]) && $_FILES["image"]["size"] > 0) {
        $target_dir = "uploads/";
        $image = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, category=?, price=?, old_price=?, rating=?, reviews=?, description=?, image=?, badge=? WHERE id=?");
    $stmt->bind_param("ssddidsssi", $name, $category, $price, $old_price, $rating, $reviews, $description, $image, $badge, $product_id);

    if ($stmt->execute()) {
        $message = "Product updated successfully.";
    } else {
        $message = "Failed to update product.";
    }
    $stmt->close();
}

// Fetch product data
$result = $conn->query("SELECT * FROM products WHERE id = $product_id");
if ($result->num_rows !== 1) {
    echo "Product not found.";
    exit;
}
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <style>
        body { font-family: Arial; padding: 2rem; background: #f7f7f7; }
        .form-container { max-width: 600px; background: white; padding: 20px; border-radius: 8px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, textarea, select { width: 100%; padding: 8px; margin-bottom: 12px; }
        img { max-width: 100px; margin-top: 5px; }
        button { padding: 10px 20px; background: green; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Edit Product</h2>
    <?php if ($message) echo "<p><strong>$message</strong></p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Product Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <label>Category:</label>
        <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" required>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required>

        <label>Old Price:</label>
        <input type="number" name="old_price" step="0.01" value="<?= $product['old_price'] ?>">

        <label>Rating:</label>
        <input type="number" name="rating" step="0.1" value="<?= $product['rating'] ?>">

        <label>Reviews:</label>
        <input type="number" name="reviews" value="<?= $product['reviews'] ?>">

        <label>Description:</label>
        <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>

        <label>Badge (e.g. New, Sale, Popular):</label>
        <input type="text" name="badge" value="<?= htmlspecialchars($product['badge']) ?>">

        <label>Product Image:</label>
        <input type="file" name="image">
        <?php if ($product['image']) { ?>
            <p><img src="<?= $product['image'] ?>" alt="Current Image"></p>
        <?php } ?>
        <input type="hidden" name="existing_image" value="<?= $product['image'] ?>">

        <button type="submit">Update Product</button>
    </form>
</div>
</body>
</html>
