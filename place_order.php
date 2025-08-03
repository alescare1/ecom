<?php
// DB connection
$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_393",
    "dMXb",
    "if0_39_nex"
);

if ($conn->connect_error) {
    die("<h2 style='color:red'>❌ DB Connection Failed: " . htmlspecialchars($conn->connect_error) . "</h2>");
}

if (!isset($_GET['product_id'])) {
    die("<h2 style='color:red'>Invalid Request: Product ID missing.</h2>");
}

$product_id = intval($_GET['product_id']);

// Get product details (and seller_id)
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("<h2 style='color:red'>Product not found.</h2>");
}

$seller_id = $product['seller_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name  = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_phone = trim($_POST['customer_phone']);
    $address        = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];
    $quantity       = max(1, intval($_POST['quantity']));

    if (!$customer_name || !$customer_phone || !$address) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO orders 
            (customer_name, customer_email, customer_phone, address, payment_method, status, seller_id, product_id, quantity) 
            VALUES (?, ?, ?, ?, ?, 'Pending', ?, ?, ?)");
        $stmt->bind_param(
            "sssssiii",
            $customer_name,
            $customer_email,
            $customer_phone,
            $address,
            $payment_method,
            $seller_id,
            $product_id,
            $quantity
        );

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "Failed to place order. Please try again.";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Place Order</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">
<h2>🛒 Place Your Order</h2>

<?php if (!empty($success)): ?>
    <div style="padding: 10px; background: #d4edda; color: #155724; border-radius: 5px;">
        ✅ Thank you, your order has been placed successfully!
    </div>
<?php elseif (!empty($error)): ?>
    <div style="padding: 10px; background: #f8d7da; color: #721c24; border-radius: 5px;">
        ❌ <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div style="display: flex; gap: 20px; margin-top: 20px;">
  <div style="flex: 1;">
    <h3>Product Details</h3>
    <div style="border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
      <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-width: 100px;">
      <p><strong><?= htmlspecialchars($product['name']) ?></strong></p>
      <p>Price: ₹<?= htmlspecialchars($product['price']) ?></p>
    </div>
  </div>

  <div style="flex: 2;">
    <h3>Delivery Details</h3>
    <form method="post">
      <div>
        <label>Full Name*</label><br>
        <input type="text" name="customer_name" required>
      </div>
      <div>
        <label>Email</label><br>
        <input type="email" name="customer_email">
      </div>
      <div>
        <label>Phone*</label><br>
        <input type="text" name="customer_phone" required>
      </div>
      <div>
        <label>Address*</label><br>
        <textarea name="address" required></textarea>
      </div>
      <div>
        <label>Quantity</label><br>
        <input type="number" name="quantity" value="1" min="1">
      </div>
      <div>
        <label>Payment Method</label><br>
        <select name="payment_method">
          <option value="COD">Cash on Delivery (COD)</option>
          <option value="Prepaid">Prepaid</option>
        </select>
      </div>
      <br>
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-check"></i> Confirm Order
      </button>
    </form>
  </div>
</div>
</div>
</body>
</html>
