<?php
session_start();
require_once 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, phone, password FROM users WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_phone'] = $user['phone'];

            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that phone number.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - NextKart</title>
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
      display: flex;
      justify-content: center;
      align-items: center;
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
    
    /* Login Container */
    .login-container {
      width: 90%;
      max-width: 450px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--shadow);
      backdrop-filter: blur(5px);
      text-align: center;
    }
    
    .login-icon {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--accent-pink), var(--accent-blue));
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      color: white;
      box-shadow: var(--shadow);
    }
    
    .login-title {
      font-size: 26px;
      margin-bottom: 25px;
      color: var(--text-dark);
      font-weight: 700;
    }
    
    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }
    
    .form-label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #555;
      font-size: 15px;
    }
    
    .form-input {
      width: 100%;
      padding: 16px;
      border: none;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.85);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      font-size: 16px;
      transition: var(--transition);
    }
    
    .form-input:focus {
      outline: 2px solid var(--accent-pink);
      background: rgba(255, 255, 255, 0.95);
    }
    
    .error-message {
      background: rgba(255, 158, 181, 0.2);
      color: #d32f2f;
      padding: 12px;
      border-radius: 12px;
      margin: 15px 0;
      font-weight: 600;
      border-left: 4px solid #d32f2f;
    }
    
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
    
    .register-link {
      margin-top: 20px;
      font-size: 15px;
      color: #555;
    }
    
    .register-link a {
      color: var(--accent-blue);
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
    }
    
    .register-link a:hover {
      color: var(--accent-pink);
      text-decoration: underline;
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
    
    /* Additional Options */
    .login-options {
      margin-top: 20px;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    
    .option-divider {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #777;
      font-size: 14px;
    }
    
    .option-divider::before, .option-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #ddd;
    }
    
    .social-login {
      display: flex;
      justify-content: center;
      gap: 15px;
    }
    
    .social-btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      box-shadow: var(--shadow);
      transition: var(--transition);
      border: none;
      cursor: pointer;
    }
    
    .social-btn.google {
      color: #DB4437;
    }
    
    .social-btn.facebook {
      color: #4267B2;
    }
    
    .social-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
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

  <div class="login-container">
    <div class="login-icon">
      <i>🔒</i>
    </div>
    
    <h1 class="login-title">Login to Your Account</h1>
    
    <?php if ($error): ?>
      <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="post" action="">
      <div class="form-group">
        <label class="form-label">Phone Number</label>
        <input type="tel" name="phone" class="form-input" 
               placeholder="Enter your 10-digit phone number" 
               pattern="[0-9]{10}" maxlength="10" required>
      </div>
      
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" 
               placeholder="Enter your password" required>
      </div>
      
      <button type="submit" class="submit-btn">Login</button>
    </form>
    
    <p class="register-link">
      Don't have an account? <a href="register.php">Register here</a>.
    </p>
    
    <div class="login-options">
      <div class="option-divider">
        <span>Or login with</span>
      </div>
      
      <div class="social-login">
        <button class="social-btn google">
          <i>G</i>
        </button>
        <button class="social-btn facebook">
          <i>f</i>
        </button>
      </div>
    </div>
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
    // Add focus effect to form inputs
    document.querySelectorAll('.form-input').forEach(input => {
      input.addEventListener('focus', function() {
        this.style.boxShadow = '0 4px 10px rgba(135, 206, 250, 0.4)';
      });
      
      input.addEventListener('blur', function() {
        this.style.boxShadow = '0 2px 5px rgba(0, 0, 0, 0.05)';
      });
    });
    
    // Format phone number input
    const phoneInput = document.querySelector('input[name="phone"]');
    phoneInput.addEventListener('input', function() {
      this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });
    
    // Social login button animations
    document.querySelectorAll('.social-btn').forEach(btn => {
      btn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px)';
      });
      
      btn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
      });
    });
  </script>
</body>
</html>