<?php
include("includes/db.php");
include("includes/header.php");

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product from DB
$sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $product = $result->fetch_assoc();
} else {
    echo "<p style='padding:20px;'>❌ Product not found.</p>";
    include("includes/footer.php");
    exit;
}
?>

<link rel="stylesheet" href="assets/style.css">

<section class="product-detail">
  <div class="product-wrapper">
    <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" class="product-image">

    <div class="product-info">
      <h1><?= $product['name'] ?></h1>
      <p class="price">₹<?= $product['price'] ?> <span class="old">₹<?= $product['old_price'] ?></span></p>
      <p class="desc"><?= $product['description'] ?></p>

      <form method="post" action="cart.php">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <button type="submit" class="btn">Add to Cart 🛒</button>
      </form>
    </div>
  </div>
</section>

<?php include("includes/footer.php"); ?>
