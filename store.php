<?php
// Connect to DB
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$seller = $_GET['seller'] ?? '';
if (!$seller) die("Seller not found.");

// Fetch seller info
$sellerQuery = $conn->prepare("SELECT * FROM sellers WHERE store_name = ?");
$sellerQuery->bind_param("s", $seller);
$sellerQuery->execute();
$sellerResult = $sellerQuery->get_result();

if ($sellerResult->num_rows == 0) {
    echo "Seller store not found.";
    exit;
}
$sellerData = $sellerResult->fetch_assoc();

// Fetch products of the seller
$productQuery = $conn->prepare("SELECT * FROM products WHERE seller_id = ?");
$productQuery->bind_param("i", $sellerData['id']);
$productQuery->execute();
$products = $productQuery->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($sellerData['store_name']) ?> | NextKart Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: sans-serif; padding: 1rem; }
        h1 { color: #2e2e2e; }
        .product-card {
            width: 160px;
            margin: 10px;
            border: 1px solid #eee;
            padding: 10px;
            display: inline-block;
            vertical-align: top;
        }
        .product-card img {
            width: 100%;
            height: 140px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<h1>Welcome to <?= htmlspecialchars($sellerData['store_name']) ?>'s Store</h1>

<div>
    <?php while ($row = $products->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="Product Image">
            <h4><?= htmlspecialchars($row['name']) ?></h4>
            <p>₹<?= $row['price'] ?></p>
            <a href="product-preview.php?id=<?= $row['id'] ?>">View</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
