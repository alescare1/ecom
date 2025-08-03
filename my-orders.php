<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");

// Check DB connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$user_email = $_SESSION['user_email'];
$sql = "SELECT * FROM orders WHERE customer_email = '$user_email' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - NextKart</title>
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
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--light-pink), var(--light-sky-blue));
            color: var(--dark-text);
            line-height: 1.6;
            min-height: 100vh;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 12px 16px;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--accent-pink);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo i {
            color: var(--accent-blue);
        }

        .nav-menu {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-item {
            position: relative;
            font-size: 0.9rem;
            color: var(--medium-text);
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 20px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-item:hover {
            background: rgba(193, 227, 254, 0.3);
            color: var(--accent-blue);
        }

        .nav-item.active {
            background: var(--accent-blue);
            color: white;
        }

        /* Main Content */
        .container {
            max-width: 100%;
            padding: 20px 15px;
            flex: 1;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: var(--dark-text);
        }

        .page-title i {
            color: var(--accent-pink);
        }

        /* Orders Container */
        .orders-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
            max-width: 900px;
            margin: 0 auto;
        }

        /* Order Card */
        .order-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .order-header {
            background: linear-gradient(90deg, var(--light-pink), var(--light-sky-blue));
            padding: 14px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-id {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--dark-text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .order-date {
            font-size: 0.8rem;
            color: var(--medium-text);
            background: rgba(255, 255, 255, 0.7);
            padding: 4px 8px;
            border-radius: 12px;
        }

        .order-status {
            font-size: 0.8rem;
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: 500;
            background: white;
        }

        .status-delivered {
            background: #d4f8d4;
            color: #2e7d32;
        }

        .status-pending {
            background: #fff0c2;
            color: #f57f17;
        }

        .status-cancelled {
            background: #ffcdd2;
            color: #c62828;
        }

        .order-body {
            padding: 16px;
        }

        .order-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-size: 0.9rem;
        }

        .order-row:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .order-label {
            color: var(--medium-text);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 100px;
        }

        .order-value {
            text-align: right;
            color: var(--dark-text);
            font-weight: 500;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-image {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(45deg, var(--light-pink), var(--light-sky-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 3px;
            color: var(--dark-text);
        }

        .product-meta {
            display: flex;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--medium-text);
        }

        /* No Orders */
        .no-orders {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            max-width: 500px;
            margin: 0 auto;
        }

        .no-orders i {
            font-size: 3rem;
            color: var(--accent-blue);
            margin-bottom: 15px;
        }

        .no-orders h3 {
            font-size: 1.3rem;
            color: var(--dark-text);
            margin-bottom: 10px;
        }

        .no-orders p {
            color: var(--medium-text);
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 24px;
            background: linear-gradient(90deg, var(--accent-pink), var(--accent-blue));
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
            color: var(--medium-text);
            background: rgba(255, 255, 255, 0.7);
            margin-top: 30px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Responsive Design */
        @media (min-width: 768px) {
            .orders-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            header {
                padding: 15px 30px;
            }
            
            .container {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Header with logo and menu -->
    <header>
        <div class="logo">
            <i class="fas fa-shopping-bag"></i>
            NextKart
        </div>
        <nav class="nav-menu">
            <a href="my_orders.php" class="nav-item active">
                <i class="fas fa-box"></i>
                <span>Orders</span>
            </a>
            <a href="logout.php" class="nav-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-history"></i>
            Order History
        </h1>

        <div class="orders-container">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): 
                    // Determine status class
                    $status_class = 'status-pending';
                    $status_icon = 'fas fa-clock';
                    if (stripos($row['status'], 'delivered') !== false) {
                        $status_class = 'status-delivered';
                        $status_icon = 'fas fa-check-circle';
                    } elseif (stripos($row['status'], 'cancel') !== false) {
                        $status_class = 'status-cancelled';
                        $status_icon = 'fas fa-times-circle';
                    }
                ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-id">
                                <i class="fas fa-hashtag"></i>
                                <?php echo $row['order_id']; ?>
                            </div>
                            <div class="order-date">
                                <i class="far fa-calendar"></i>
                                <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                            </div>
                        </div>
                        
                        <div class="order-body">
                            <!-- Product Info -->
                            <div class="order-row">
                                <div class="product-info">
                                    <div class="product-image">
                                        <i class="fas <?php echo $row['product_id'] == 'prod_01' ? 'fa-mobile-alt' : ($row['product_id'] == 'prod_02' ? 'fa-laptop' : 'fa-gift'); ?>"></i>
                                    </div>
                                    <div class="product-details">
                                        <div class="product-name">
                                            <?php 
                                                $product_names = [
                                                    'prod_01' => 'Smartphone X Pro',
                                                    'prod_02' => 'UltraBook Pro 2023',
                                                    'prod_03' => 'Wireless Bluetooth Earbuds'
                                                ];
                                                echo $product_names[$row['product_id']] ?? 'Product ' . substr($row['product_id'], -2);
                                            ?>
                                        </div>
                                        <div class="product-meta">
                                            <span><i class="fas fa-barcode"></i> <?php echo $row['product_id']; ?></span>
                                            <span><i class="fas fa-cube"></i> Qty: <?php echo $row['quantity']; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Customer Info -->
                            <div class="order-row">
                                <div class="order-label">
                                    <i class="fas fa-user"></i>
                                    <span>Customer</span>
                                </div>
                                <div class="order-value">
                                    <?php echo $row['customer_name']; ?>
                                </div>
                            </div>
                            
                            <!-- Contact Info -->
                            <div class="order-row">
                                <div class="order-label">
                                    <i class="fas fa-envelope"></i>
                                    <span>Email</span>
                                </div>
                                <div class="order-value">
                                    <?php echo $row['customer_email']; ?>
                                </div>
                            </div>
                            
                            <div class="order-row">
                                <div class="order-label">
                                    <i class="fas fa-phone"></i>
                                    <span>Phone</span>
                                </div>
                                <div class="order-value">
                                    <?php echo $row['customer_phone']; ?>
                                </div>
                            </div>
                            
                            <!-- Shipping Info -->
                            <div class="order-row">
                                <div class="order-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Address</span>
                                </div>
                                <div class="order-value">
                                    <?php echo substr($row['address'], 0, 30) . (strlen($row['address']) > 30 ? '...' : ''); ?>
                                </div>
                            </div>
                            
                            <!-- Payment & Status -->
                            <div class="order-row">
                                <div class="order-label">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Payment</span>
                                </div>
                                <div class="order-value">
                                    <?php echo $row['payment_method']; ?>
                                </div>
                            </div>
                            
                            <div class="order-row">
                                <div class="order-label">
                                    <i class="<?php echo $status_icon; ?>"></i>
                                    <span>Status</span>
                                </div>
                                <div class="order-value <?php echo $status_class; ?>">
                                    <?php echo $row['status']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-orders">
                    <i class="fas fa-box-open"></i>
                    <h3>No Orders Yet</h3>
                    <p>You haven't placed any orders with us yet. Start shopping to see your orders here!</p>
                    <a href="products.php" class="btn">Browse Products</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> NextKart. All rights reserved.</p>
    </footer>
</body>
</html>