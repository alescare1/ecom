<?php
session_start();
include "db.php";

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Search & category filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

$where = "1=1";
if (!empty($search)) $where .= " AND name LIKE '%$search%'";
if (!empty($category)) $where .= " AND category = '$category'";

// Count total
$totalRes = $conn->query("SELECT COUNT(*) as total FROM products WHERE $where");
$total = $totalRes->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

// Fetch products
$sql = "SELECT * FROM products WHERE $where ORDER BY id DESC LIMIT $start, $limit";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NextKart - All Products</title>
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
    
    /* Search and Filter */
    .filter-container {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 16px;
      padding: 15px;
      margin-bottom: 20px;
      box-shadow: var(--shadow);
      backdrop-filter: blur(5px);
    }
    
    .search-form {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    
    .search-input, .category-select {
      height: 45px;
      border: none;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 12px;
      padding: 0 15px;
      font-size: 16px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }
    
    .search-input:focus, .category-select:focus {
      outline: 2px solid var(--accent-pink);
    }
    
    .search-btn {
      height: 45px;
      border: none;
      background: linear-gradient(135deg, var(--accent-pink), var(--accent-blue));
      color: white;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .search-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }
    
    /* Product Grid */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }
    
    .product-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
    }
    
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    
    .product-img {
      width: 100%;
      height: 130px;
      object-fit: cover;
      border-bottom: 2px solid rgba(135, 206, 250, 0.3);
    }
    
    .product-info {
      padding: 12px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }
    
    .product-name {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 6px;
      line-height: 1.3;
    }
    
    .product-description {
      font-size: 12px;
      color: #666;
      margin-bottom: 8px;
      line-height: 1.4;
      flex-grow: 1;
    }
    
    .product-price {
      font-weight: 700;
      color: var(--accent-blue);
      font-size: 15px;
      margin-bottom: 10px;
    }
    
    .add-to-cart {
      background: linear-gradient(135deg, var(--accent-pink), var(--accent-blue));
      color: white;
      border: none;
      border-radius: 10px;
      padding: 8px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .add-to-cart:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .view-btn {
  background: linear-gradient(135deg, var(--primary-pink) 0%, var(--primary-blue) 100%);
  color: white;
  padding: 5px 8px;
  border-radius: 10px;
  font-size: 12px;
  display: inline-block;
  margin-top: 5px;
  text-decoration: none;
}

.view-btn:hover {
  background: linear-gradient(135deg, var(--primary-pink) 0%, var(--primary-blue) 100%);
}
    /* No Products */
    .no-products {
      text-align: center;
      padding: 30px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 16px;
      box-shadow: var(--shadow);
      margin: 20px 0;
    }
    
    /* Pagination */
    .pagination {
      display: flex;
      justify-content: center;
      gap: 8px;
      margin-top: 20px;
      flex-wrap: wrap;
    }
    
    .page-item {
      list-style: none;
    }
    
    .page-link {
      display: block;
      width: 38px;
      height: 38px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.95);
      color: var(--text-dark);
      text-align: center;
      line-height: 38px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }
    
    .page-item.active .page-link {
      background: linear-gradient(135deg, var(--accent-pink), var(--accent-blue));
      color: white;
    }
    
    .page-link:hover:not(.active) {
      background: rgba(255, 255, 255, 0.8);
      transform: translateY(-2px);
    }
    
    /* Mobile Bottom Navigation */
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
    @media (min-width: 576px) {
      .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
      }
      
      .product-img {
        height: 150px;
      }
      
      .search-form {
        flex-direction: row;
      }
      
      .search-input, .category-select {
        flex: 1;
      }
      
      .search-btn {
        width: 120px;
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
      <a href="my-orders.php" class="nav-icon" title="My Orders"><i>📦</i></a>
      <a href="my-orders.php" class="nav-icon" title="My Orders"><i>📦</i></a>
      <a href="login.php" class="nav-icon" title="Login"><i>👤</i></a>
    </nav>
  </header>

  <!-- Search & Filter -->
  <div class="filter-container">
    <form class="search-form" method="GET" id="searchForm">
      <input type="text" name="search" id="search" 
             value="<?= htmlspecialchars($search) ?>" 
             class="search-input" placeholder="Search products...">

      <select name="category" id="category" class="category-select">
        <option value="">All Categories</option>
        <option value="candle" <?= $category == 'candle' ? 'selected' : '' ?>>candle</option>
        <option value="Electronics" <?= $category == 'Electronics' ? 'selected' : '' ?>>Electronics</option>
        <option value="Fashion" <?= $category == 'Fashion' ? 'selected' : '' ?>>Fashion</option>
        <option value="Toys" <?= $category == 'Toys' ? 'selected' : '' ?>>Toys</option>
        <option value="Books" <?= $category == 'Books' ? 'selected' : '' ?>>Books</option>
      </select>

      <button type="submit" class="search-btn">Search</button>
    </form>
  </div>

  <!-- Product Grid -->
  <div class="product-grid" id="product-container">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="product-card">

          <!-- Clickable Product Image -->
          <a href="product-preview.php?id=<?= urlencode($row['id']) ?>">
            <img src="<?= htmlspecialchars($row['image_url']) ?>" 
                 class="product-img" 
                 alt="<?= htmlspecialchars($row['name']) ?>">
          </a>

          <div class="product-info">
            <!-- Clickable Product Name -->
            <h3 class="product-name">
              <a href="product-preview.php?id=<?= urlencode($row['id']) ?>" 
                 style="text-decoration:none; color:inherit;">
                <?= htmlspecialchars($row['name']) ?>
              </a>
            </h3>

            <p class="product-description"><?= htmlspecialchars($row['description']) ?></p>
            <p class="product-price">₹<?= htmlspecialchars($row['price']) ?></p>

            <!-- View Button -->
            <a href="product-preview.php?id=<?= urlencode($row['id']) ?>" 
   class="view-btn" 
   style="display:inline-block; padding:8px 12px; background:linear-gradient(135deg, var(--light-pink), var(--light-skyblue)); color:white; border-radius:5px; text-decoration:none;">
   View
</a>

          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-products">
        <h3>No products found</h3>
        <p>Try adjusting your search or filter criteria</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <ul class="pagination">
    <?php if ($page > 1): ?>
      <li class="page-item"><a class="page-link" href="?search=<?= $search ?>&category=<?= $category ?>&page=<?= $page - 1 ?>">←</a></li>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
        <a class="page-link" href="?search=<?= $search ?>&category=<?= $category ?>&page=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
      <li class="page-item"><a class="page-link" href="?search=<?= $search ?>&category=<?= $category ?>&page=<?= $page + 1 ?>">→</a></li>
    <?php endif; ?>
  </ul>

  <!-- Mobile Navigation -->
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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      // Live search
      $('#search, #category').on('change keyup', function () {
        $('#searchForm').submit();
      });

      // Mobile nav highlight
      $('.mobile-nav-item').click(function(e) {
        e.preventDefault();
        $('.mobile-nav-item').removeClass('active');
        $(this).addClass('active');
      });
    });
  </script>
</body>

</html>