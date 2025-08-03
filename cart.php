<?php
session_start();
include("includes/db.php");
include("includes/header.php");

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart via POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    // Check if product already in cart
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['qty'] += 1;
    } else {
        // Fetch product from DB
        $result = $conn->query("SELECT * FROM products WHERE id = $product_id LIMIT 1");
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image_url' => $product['image_url'],
                'qty' => 1
            ];
        }
    }
}

// Remove from cart
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$remove_id]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - NextKart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Variables */
        :root {
            --light-pink: #ffd1dc;
            --light-sky-blue: #c1e3fe;
            --accent-pink: #ff9eb5;
            --accent-blue: #6ec0ff;
            --dark-text: #333;
            --medium-text: #555;
            --light-text: #777;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--light-pink), var(--light-sky-blue));
            color: var(--dark-text);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Cart Section */
        .cart-section {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .cart-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 18px;
            box-shadow: var(--card-shadow);
        }

        .cart-header i {
            font-size: 2rem;
            color: var(--accent-pink);
        }

        .cart-header h2 {
            font-size: 1.8rem;
            color: var(--dark-text);
        }

        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 18px;
            box-shadow: var(--card-shadow);
        }

        .empty-cart i {
            font-size: 5rem;
            color: var(--accent-blue);
            margin-bottom: 20px;
        }

        .empty-cart h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--dark-text);
        }

        .empty-cart p {
            color: var(--medium-text);
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-shop {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(90deg, var(--accent-pink), var(--accent-blue));
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-shop:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Cart Items */
        .cart-items {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .cart-items {
                grid-template-columns: 1fr;
            }
        }

        /* Cart Card */
        .cart-card {
            display: flex;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
        }

        .cart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .cart-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            background: linear-gradient(45deg, var(--light-pink), var(--light-sky-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .cart-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-info {
            flex: 1;
            padding: 20px;
        }

        .cart-info h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--dark-text);
        }

        .price-qty {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: var(--medium-text);
        }

        .price {
            font-weight: 600;
            color: var(--dark-text);
        }

        .subtotal {
            font-weight: 700;
            color: var(--accent-pink);
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .cart-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-danger {
            background: rgba(255, 0, 0, 0.1);
            color: #ff4444;
        }

        .btn-danger:hover {
            background: rgba(255, 0, 0, 0.15);
        }

        .btn-qty {
            background: rgba(193, 227, 254, 0.3);
            color: var(--accent-blue);
            font-weight: 700;
            padding: 8px 15px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--accent-blue);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-weight: bold;
        }

        .qty-btn:hover {
            transform: scale(1.1);
        }

        .remove-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 0, 0, 0.1);
            color: #ff4444;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .remove-btn:hover {
            background: rgba(255, 0, 0, 0.15);
            transform: scale(1.1);
        }

        /* Cart Summary */
        .cart-summary {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 18px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
        }

        .summary-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--dark-text);
        }

        .summary-header i {
            font-size: 1.5rem;
            color: var(--accent-pink);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        .total-row {
            font-weight: 700;
            font-size: 1.3rem;
            border-bottom: none;
            padding-top: 15px;
            border-top: 2px solid rgba(0, 0, 0, 0.1);
        }

        .btn-checkout {
            display: block;
            width: 100%;
            padding: 16px;
            background: linear-gradient(90deg, var(--accent-pink), var(--accent-blue));
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
        }

        .btn-checkout:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Responsive */
        @media (max-width: 576px) {
            .cart-card {
                flex-direction: column;
            }
            
            .cart-img {
                width: 100%;
                height: 150px;
            }
            
            .cart-info {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="cart-section">
        <div class="cart-header">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your Shopping Cart</h2>
        </div>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-basket"></i>
                <h3>Your Cart is Empty</h3>
                <p>Looks like you haven't added any items to your cart yet. Start shopping to fill it with amazing products!</p>
                <a href="products.php" class="btn-shop">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-items">
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $item):
                    $subtotal = $item['price'] * $item['qty'];
                    $total += $subtotal;
                ?>
                <div class="cart-card">
                    <a href="cart.php?remove=<?= $item['id'] ?>" class="remove-btn">
                        <i class="fas fa-times"></i>
                    </a>
                    
                    <div class="cart-img">
                        <?php if (!empty($item['image_url'])): ?>
                            <img src="<?= $item['image_url'] ?>" alt="<?= $item['name'] ?>">
                        <?php else: ?>
                            <i class="fas <?php echo $item['id'] == 1 ? 'fa-mobile-alt' : ($item['id'] == 2 ? 'fa-laptop' : 'fa-headphones'); ?>"></i>
                        <?php endif; ?>
                    </div>
                    
                    <div class="cart-info">
                        <h3><?= $item['name'] ?></h3>
                        
                        <div class="price-qty">
                            <div class="price">₹<?= number_format($item['price'], 2) ?></div>
                            <div class="qty">Qty: <?= $item['qty'] ?></div>
                        </div>
                        
                        <div class="subtotal">Subtotal: ₹<?= number_format($subtotal, 2) ?></div>
                        
                        <div class="cart-actions">
                            <div class="btn-qty">
                                <span class="qty-btn minus" data-id="<?= $item['id'] ?>">-</span>
                                <span><?= $item['qty'] ?></span>
                                <span class="qty-btn plus" data-id="<?= $item['id'] ?>">+</span>
                            </div>
                            <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-danger">
                                <i class="fas fa-trash-alt"></i> Remove
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <div class="summary-header">
                    <i class="fas fa-receipt"></i>
                    <h3>Order Summary</h3>
                </div>
                
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>₹<?= number_format($total, 2) ?></span>
                </div>
                
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>FREE</span>
                </div>
                
                <div class="summary-row">
                    <span>Tax (12%):</span>
                    <span>₹<?= number_format($total * 0.12, 2) ?></span>
                </div>
                
                <div class="summary-row total-row">
                    <span>Total:</span>
                    <span>₹<?= number_format($total * 1.12, 2) ?></span>
                </div>
                
                <a href="checkout.php" class="btn-checkout">
                    <i class="fas fa-lock"></i> Proceed to Checkout
                </a>
            </div>
        <?php endif; ?>
    </div>
<!-- Mobile Navigation -->
  <nav class="mobile-nav">
    <a href="index.php" class="mobile-nav-item active">
      <i>🏠</i>
      <span>Home</span>
    </a>
    <a href="Saller-dashboard.php" class="mobile-nav-item">
      <i>🔍</i>
      <span>seller</span>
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
        // Plus button functionality
        document.querySelectorAll('.qty-btn.plus').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                // In a real app, this would be an AJAX call to update quantity
                alert(`Quantity for product ${productId} increased! (Demo only)`);
            });
        });
        
        // Minus button functionality
        document.querySelectorAll('.qty-btn.minus').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                // In a real app, this would be an AJAX call to update quantity
                alert(`Quantity for product ${productId} decreased! (Demo only)`);
            });
        });
    </script>
</body>
</html>

<?php include("includes/footer.php"); ?>