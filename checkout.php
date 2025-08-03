<?php
include 'includes/db.php';
session_start();

function generateOrderID($length = 10) {
    return 'ORD' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, $length));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pincode = $_POST['pincode'];
    $locality = $_POST['locality'];
    $area_street = $_POST['area_street'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $landmark = $_POST['landmark'];
    $alt_phone = $_POST['alt_phone'];
    $address_type = $_POST['address_type'];
    $payment_method = $_POST['payment_method'];

    $order_id = generateOrderID();
    $status = "Pending";
    $created_at = date("Y-m-d H:i:s");

    // Construct full address
    $full_address = "$area_street, $locality, $city - $pincode, $state";
    if (!empty($landmark)) {
        $full_address .= ", Landmark: $landmark";
    }
    if (!empty($alt_phone)) {
        $full_address .= ", Alt Phone: $alt_phone";
    }
    $full_address .= " ($address_type)";

    // Check if cart is empty
    if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
        echo "<script>alert('Your cart is empty!');window.location.href='cart.php';</script>";
        exit;
    }

    // Insert each item into orders table
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $seller_id = isset($item['seller_id']) ? $item['seller_id'] : 0;

        $stmt = $conn->prepare("INSERT INTO orders (order_id, customer_name, customer_email, customer_phone, address, payment_method, status, seller_id, product_id, quantity, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssiiis", $order_id, $name, $email, $phone, $full_address, $payment_method, $status, $seller_id, $product_id, $quantity, $created_at);
        $stmt->execute();
    }

    unset($_SESSION['cart']);

    echo "<script>alert('Order placed successfully!\\nYour Order ID: $order_id');window.location.href='thankyou.php?order_id=$order_id';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - NextKart</title>
  <style>
    :root {
      --light-pink: #ffd1dc;
      --light-skyblue: #87cefa;
      --accent-pink: #ff9eb5;
      --accent-blue: #5dade2;
      --text-dark: #333;
      --text-light: #fff;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      --transition: all 0.3s ease;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, var(--light-pink), var(--light-skyblue));
      min-height: 100vh;
      color: var(--text-dark);
      padding-top: 60px;
      padding-bottom: 80px;
    }
    
    /* Header Styles */
    .header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: rgba(255, 255, 255, 0.95);
      box-shadow: var(--shadow);
      z-index: 1000;
      height: 60px;
      display: flex;
      align-items: center;
      padding: 0 15px;
      backdrop-filter: blur(5px);
    }
    
    .logo {
      font-size: 20px;
      font-weight: 700;
      color: var(--accent-blue);
      text-decoration: none;
      display: flex;
      align-items: center;
    }
    
    .logo-icon {
      margin-right: 8px;
      font-size: 24px;
    }
    
    .nav-menu {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .nav-icon {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--accent-pink), var(--accent-blue));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 16px;
      text-decoration: none;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }
    
    .nav-icon:hover {
      transform: translateY(-2px);
    }
    
    /* Main Container */
    .container {
      max-width: 100%;
      padding: 0 15px;
    }
    
    .page-title {
      text-align: center;
      margin: 20px 0;
      font-size: 24px;
      font-weight: 700;
      color: var(--text-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    
    .page-title i {
      color: var(--accent-blue);
    }
    
    /* Checkout Form */
    .checkout-container {
      max-width: 600px;
      margin: 0 auto;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 25px;
      box-shadow: var(--shadow);
      backdrop-filter: blur(5px);
    }
    
    .form-section {
      margin-bottom: 25px;
    }
    
    .section-title {
      font-size: 18px;
      margin-bottom: 15px;
      padding-bottom: 8px;
      border-bottom: 2px solid var(--light-skyblue);
      color: var(--accent-blue);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .form-group {
      margin-bottom: 15px;
    }
    
    .form-label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #555;
      font-size: 14px;
    }
    
    .form-input, .form-select, .form-textarea {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.85);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      font-size: 15px;
      transition: var(--transition);
    }
    
    .form-input:focus, .form-select:focus {
      outline: 2px solid var(--accent-pink);
      background: rgba(255, 255, 255, 0.95);
    }
    
    .form-row {
      display: flex;
      gap: 15px;
    }
    
    .form-row .form-group {
      flex: 1;
    }
    
    /* Payment Options */
    .payment-options {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 10px;
    }
    
    .payment-option {
      flex: 1;
      min-width: 120px;
    }
    
    .payment-option input {
      display: none;
    }
    
    .payment-option label {
      display: block;
      padding: 12px;
      background: rgba(255, 255, 255, 0.85);
      border-radius: 14px;
      text-align: center;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      border: 2px solid transparent;
    }
    
    .payment-option input:checked + label {
      background: rgba(135, 206, 250, 0.2);
      border-color: var(--accent-blue);
      color: var(--accent-blue);
    }
    
    /* Submit Button */
    .submit-btn {
      width: 100%;
      padding: 16px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--accent-pink), var(--accent-blue));
      color: white;
      font-size: 17px;
      font-weight: 700;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
      margin-top: 10px;
    }
    
    .submit-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }
    
    /* Mobile Navigation */
    .mobile-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.08);
      backdrop-filter: blur(5px);
      display: flex;
      justify-content: space-around;
      padding: 10px 0;
      z-index: 1000;
    }
    
    .mobile-nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-decoration: none;
      color: #666;
      font-size: 12px;
      transition: var(--transition);
    }
    
    .mobile-nav-item i {
      font-size: 20px;
      margin-bottom: 4px;
    }
    
    .mobile-nav-item.active {
      color: var(--accent-blue);
    }
    
    .mobile-nav-item:hover {
      color: var(--accent-pink);
      transform: translateY(-2px);
    }
    
    /* Responsive adjustments */
    @media (max-width: 576px) {
      .form-row {
        flex-direction: column;
        gap: 0;
      }
      
      .payment-option {
        min-width: 100px;
      }
    }
  </style>
</head>
<body>
  <!-- Header with logo and menu -->
  <header class="header">
    <a href="index.php" class="logo">
      <i class="logo-icon">🛒</i>
      <span>NextKart</span>
    </a>
    <nav class="nav-menu">
      <a href="orders.php" class="nav-icon" title="My Orders"><i>📦</i></a>
      <a href="login.php" class="nav-icon" title="Login"><i>👤</i></a>
    </nav>
  </header>

  <div class="container">
    <h1 class="page-title">
      <i>📝</i> Checkout
    </h1>

    <div class="checkout-container">
      <form method="POST" action="">
        <!-- Personal Information Section -->
        <div class="form-section">
          <h3 class="section-title">
            <i>👤</i> Personal Information
          </h3>
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-input" placeholder="Your Name" required>
          </div>
          
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-input" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit Mobile" required>
            </div>
          </div>
        </div>
        
        <!-- Address Section -->
        <div class="form-section">
          <h3 class="section-title">
            <i>🏠</i> Delivery Address
          </h3>
          
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Pincode</label>
              <input type="text" name="pincode" class="form-input" placeholder="Pincode" required>
            </div>
            <div class="form-group">
              <label class="form-label">Locality</label>
              <input type="text" name="locality" class="form-input" placeholder="Locality" required>
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Full Address</label>
            <input type="text" name="area_street" class="form-input" placeholder="Area and Street" required>
          </div>
          
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">City</label>
              <input type="text" name="city" class="form-input" placeholder="City/District/Town" required>
            </div>
            <div class="form-group">
              <label class="form-label">State</label>
              <select name="state" class="form-select" required>
                <option value="">Select State</option>
                <option value="Bihar" selected>Bihar</option>
                <option value="Uttar Pradesh">Uttar Pradesh</option>
                <option value="Jharkhand">Jharkhand</option>
                <option value="West Bengal">West Bengal</option>
              </select>
            </div>
          </div>
          
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Landmark (Optional)</label>
              <input type="text" name="landmark" class="form-input" placeholder="Nearby landmark">
            </div>
            <div class="form-group">
              <label class="form-label">Alternate Phone (Optional)</label>
              <input type="text" name="alt_phone" class="form-input" pattern="[0-9]{10}" maxlength="10" placeholder="Alternate phone">
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Address Type</label>
            <select name="address_type" class="form-select" required>
              <option value="">Select Address Type</option>
              <option value="Home">Home</option>
              <option value="Work">Work</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>
        
        <!-- Payment Section -->
        <div class="form-section">
          <h3 class="section-title">
            <i>💳</i> Payment Method
          </h3>
          
          <div class="payment-options">
            <div class="payment-option">
              <input type="radio" name="payment_method" id="cod" value="Cash on Delivery" required>
              <label for="cod">Cash on Delivery</label>
            </div>
            
          
          </div>
        </div>
        
        <button type="submit" class="submit-btn">Place Order</button>
      </form>
    </div>
  </div>

  <!-- Mobile Navigation -->
  <nav class="mobile-nav">
    <a href="index.php" class="mobile-nav-item">
      <i>🏠</i>
      <span>Home</span>
    </a>
    <a href="search.php" class="mobile-nav-item">
      <i>🔍</i>
      <span>Search</span>
    </a>
    <a href="cart.php" class="mobile-nav-item active">
      <i>🛒</i>
      <span>Cart</span>
    </a>
    <a href="orders.php" class="mobile-nav-item">
      <i>📋</i>
      <span>Orders</span>
    </a>
    <a href="account.php" class="mobile-nav-item">
      <i>👤</i>
      <span>Account</span>
    </a>
  </nav>

  <script>
    // Add visual feedback when payment option is selected
    document.querySelectorAll('.payment-option input').forEach(radio => {
      radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-option label').forEach(label => {
          label.style.background = 'rgba(255, 255, 255, 0.85)';
          label.style.borderColor = 'transparent';
          label.style.color = 'inherit';
        });
        
        if (this.checked) {
          const label = this.nextElementSibling;
          label.style.background = 'rgba(135, 206, 250, 0.2)';
          label.style.borderColor = 'var(--accent-blue)';
          label.style.color = 'var(--accent-blue)';
        }
      });
    });
    
    // Set Bihar as default state
    document.querySelector('select[name="state"]').value = "Bihar";
  </script>
</body>
</html>