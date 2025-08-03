<?php
session_start();
include("includes/header.php");

if (!isset($_SESSION['order'])) {
    header("Location: index.php");
    exit;
}

$order = $_SESSION['order'];
$_SESSION['cart'] = []; // Clear cart after order
?>

<section style="padding: 20px; text-align:center;">
  <h2>✅ Order Placed Successfully!</h2>
  <p>Thank you, <strong><?= htmlspecialchars($order['name']) ?></strong>.</p>
  <p>Your Order ID is: <strong><?= $order['order_id'] ?></strong></p>
  <p>We’ll deliver your items to: <em><?= nl2br(htmlspecialchars($order['address'])) ?></em></p>
  <p><strong>Total Paid: ₹<?= $order['total'] ?></strong></p>
  <br>
  <a href="index.php" class="btn">Back to Home</a>
</section>

<?php include("includes/footer.php"); ?>
