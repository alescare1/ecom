<?php
include("includes/db.php");
// include("includes/header.php"); // We'll create the header inline for consistency

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product from DB
$sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $product = $result->fetch_assoc();
} else {
    echo "<p style='padding:20px;'>❌ Product not found.</p>";
    // include("includes/footer.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NextKart - <?= $product['name'] ?></title>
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
      --danger: #f44336;
      --success: #4caf50;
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
    
    /* Product Detail */
    .product-detail {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: var(--shadow);
      margin: 20px 0;
      backdrop-filter: blur(5px);
      animation: fadeIn 0.6s ease-out;
    }
    
    .product-image {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-bottom: 3px solid rgba(135, 206, 250, 0.3);
    }
    
    .product-info {
      padding: 20px;
    }
    
    .product-title {
      font-size: 24px;
      margin-bottom: 10px;
      color: var(--text-dark);
    }
    
    .price-container {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 15px;
    }
    
    .current-price {
      font-size: 28px;
      font-weight: 700;
      color: var(--accent-blue);
    }
    
    .old-price {
      font-size: 18px;
      color: #888;
      text-decoration: line-through;
    }
    
    .discount-badge {
      background: var(--danger);
      color: white;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 600;
    }
    
    .product-description {
      line-height: 1.6;
      margin-bottom: 25px;
      color: #555;
    }
    
    /* Add to Cart Button */
    .btn-add-to-cart {
      display: block;
      width: 100%;
      padding: 16px;
      border: none;
      background: linear-gradient(135deg, var(--accent-pink), var(--accent-blue));
      color: white;
      font-size: 18px;
      font-weight: 600;
      border-radius: 15px;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
      position: relative;
      overflow: hidden;
    }
    
    .btn-add-to-cart:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    
    .btn-add-to-cart:active {
      transform: translateY(0);
    }
    
    .btn-add-to-cart i {
      margin-right: 10px;
      font-size: 20px;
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
    
    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    
    @keyframes cartAdd {
      0% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0); }
    }
    
    /* Loading spinner */
    .spinner {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      border-top-color: white;
      animation: spin 1s ease-in-out infinite;
      vertical-align: middle;
      margin-left: 8px;
      display: none;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    
    /* Responsive adjustments */
    @media (min-width: 768px) {
      .container {
        max-width: 600px;
        margin: 0 auto;
      }
      
      .product-detail {
        display: flex;
        flex-direction: column;
        align-items: center;
      }
      
      .product-image {
        height: 350px;
      }
    }
    
    /* Added to cart notification */
    .notification {
      position: fixed;
      top: 70px;
      left: 50%;
      transform: translateX(-50%);
      background: var(--success);
      color: white;
      padding: 12px 25px;
      border-radius: 30px;
      font-weight: 600;
      box-shadow: var(--shadow);
      z-index: 2000;
      display: none;
      animation: slideDown 0.5s ease-out;
    }
    
    @keyframes slideDown {
      from { top: -50px; opacity: 0; }
      to { top: 70px; opacity: 1; }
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
      <a href="cart.php" class="nav-icon" title="Cart"><i>🛒</i></a>
      <a href="my-orders.php" class="nav-icon" title="My Orders"><i>📦</i></a>
      <a href="login.php" class="nav-icon" title="Login"><i>👤</i></a>
    </nav>
  </header>

  <!-- Notification -->
  <div class="notification" id="notification">
    Product added to cart! 🎉
  </div>

  <div class="container">
    <section class="product-detail">
      <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" class="product-image">
      
      <div class="product-info">
        <h1 class="product-title"><?= $product['name'] ?></h1>
        
        <div class="price-container">
          <span class="current-price">₹<?= $product['price'] ?></span>
          <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
            <span class="old-price">₹<?= $product['old_price'] ?></span>
            <span class="discount-badge">
              <?= round(100 - ($product['price'] / $product['old_price'] * 100)) ?>% OFF
            </span>
          <?php endif; ?>
        </div>
        
        <p class="product-description"><?= $product['description'] ?></p>
        
        <form method="post" action="cart.php" id="cartForm">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
          <button type="submit" class="btn-add-to-cart" id="addToCartBtn">
            <i>🛒</i> Add to Cart
            <span class="spinner" id="spinner"></span>
          </button>
        </form>
      </div>
    </section>
    
    <!-- Related Products (conceptual) -->
    <h3 style="margin: 25px 0 15px; text-align: center; color: var(--text-dark);">You may also like</h3>
    <div style="display: flex; gap: 15px; overflow-x: auto; padding: 10px 0 20px;">
      <div style="min-width: 150px; background: rgba(255,255,255,0.8); border-radius: 15px; overflow: hidden; box-shadow: var(--shadow);">
        <img src="https://via.placeholder.com/150/e1f5fe" alt="Related product" style="width: 100%; height: 120px; object-fit: cover;">
        <div style="padding: 10px;">
          <h4 style="font-size: 14px; margin-bottom: 5px;">Wireless Earbuds</h4>
          <p style="font-weight: 700; color: var(--accent-blue);">₹1,299</p>
        </div>
      </div>
      <div style="min-width: 150px; background: rgba(255,255,255,0.8); border-radius: 15px; overflow: hidden; box-shadow: var(--shadow);">
        <img src="https://via.placeholder.com/150/fce4ec" alt="Related product" style="width: 100%; height: 120px; object-fit: cover;">
        <div style="padding: 10px;">
          <h4 style="font-size: 14px; margin-bottom: 5px;">Smart Watch</h4>
          <p style="font-weight: 700; color: var(--accent-blue);">₹3,999</p>
        </div>
      </div>
      <div style="min-width: 150px; background: rgba(255,255,255,0.8); border-radius: 15px; overflow: hidden; box-shadow: var(--shadow);">
        <img src="https://via.placeholder.com/150/fff3e0" alt="Related product" style="width: 100%; height: 120px; object-fit: cover;">
        <div style="padding: 10px;">
          <h4 style="font-size: 14px; margin-bottom: 5px;">Phone Cover</h4>
          <p style="font-weight: 700; color: var(--accent-blue);">₹399</p>
        </div>
      </div>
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
    <a href="cart.php" class="mobile-nav-item">
      <i>🛒</i>
      <span>Cart</span>
    </a>
    <a href="my-orders.php" class="mobile-nav-item">
      <i>📋</i>
      <span>Orders</span>
    </a>
    <a href="login.php" class="mobile-nav-item">
      <i>👤</i>
      <span>Account</span>
    </a>
  </nav>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const cartForm = document.getElementById('cartForm');
      const addToCartBtn = document.getElementById('addToCartBtn');
      const spinner = document.getElementById('spinner');
      const notification = document.getElementById('notification');
      
      cartForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading spinner
        addToCartBtn.disabled = true;
        spinner.style.display = 'inline-block';
        addToCartBtn.innerHTML = `<i>🛒</i> Adding... <span class="spinner" id="spinner"></span>`;
        
        // Simulate API call/processing
        setTimeout(() => {
          // Submit form after animation
          cartForm.submit();
          
          // Show notification
          notification.style.display = 'block';
          
          // Hide notification after 3 seconds
          setTimeout(() => {
            notification.style.display = 'none';
          }, 3000);
        }, 1000);
      });
      
      // Add pulse animation to Add to Cart button
      addToCartBtn.addEventListener('mouseover', function() {
        this.style.animation = 'pulse 1s infinite';
      });
      
      addToCartBtn.addEventListener('mouseout', function() {
        this.style.animation = '';
      });
    });
  </script>
</body>
</html>