<?php
require_once "includes/db.php";
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if phone already exists
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE phone = ?");
    $checkStmt->bind_param("s", $phone);
    $checkStmt->execute();
    $checkRes = $checkStmt->get_result();
    
    if ($checkRes->num_rows > 0) {
        $error = "Phone number already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, phone, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $phone, $password);
        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - NextKart</title>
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
    
    /* Signup Container */
    .signup-container {
      width: 90%;
      max-width: 450px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--shadow);
      backdrop-filter: blur(5px);
      text-align: center;
    }
    
    .signup-icon {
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
    
    .signup-title {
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
    
    .login-link {
      margin-top: 20px;
      font-size: 15px;
      color: #555;
    }
    
    .login-link a {
      color: var(--accent-blue);
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
    }
    
    .login-link a:hover {
      color: var(--accent-pink);
      text-decoration: underline;
    }
    
    /* Password Strength Indicator */
    .password-strength {
      height: 6px;
      border-radius: 3px;
      margin-top: 8px;
      background: #eee;
      overflow: hidden;
      position: relative;
    }
    
    .strength-meter {
      height: 100%;
      width: 0;
      background: #ddd;
      transition: width 0.3s ease;
    }
    
    .strength-text {
      font-size: 12px;
      margin-top: 5px;
      color: #777;
      text-align: right;
    }
    
    /* Terms Agreement */
    .terms-agreement {
      display: flex;
      align-items: flex-start;
      margin-top: 15px;
      text-align: left;
      font-size: 14px;
      color: #555;
    }
    
    .terms-checkbox {
      margin-right: 10px;
      margin-top: 4px;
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

  <div class="signup-container">
    <div class="signup-icon">
      <i>📱</i>
    </div>
    
    <h1 class="signup-title">Create Your Account</h1>
    
    <?php if ($error): ?>
      <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="post" action="">
      <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-input" 
               placeholder="Enter your full name" required>
      </div>
      
      <div class="form-group">
        <label class="form-label">Phone Number</label>
        <input type="tel" name="phone" class="form-input" 
               placeholder="Enter your 10-digit phone number" 
               pattern="[0-9]{10}" maxlength="10" required>
      </div>
      
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-input" 
               placeholder="Create a strong password" required>
        <div class="password-strength">
          <div class="strength-meter" id="strength-meter"></div>
        </div>
        <div class="strength-text" id="strength-text">Password strength</div>
      </div>
      
      <div class="terms-agreement">
        <input type="checkbox" name="terms" class="terms-checkbox" required>
        <label>I agree to the <a href="#" style="color: var(--accent-blue);">Terms of Service</a> and <a href="#" style="color: var(--accent-blue);">Privacy Policy</a></label>
      </div>
      
      <button type="submit" class="submit-btn">Create Account</button>
    </form>
    
    <p class="login-link">
      Already have an account? <a href="login.php">Log in here</a>.
    </p>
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
    <a href="orders.php" class="mobile-nav-item">
      <i>📋</i>
      <span>Orders</span>
    </a>
    <a href="login.php" class="mobile-nav-item">
      <i>👤</i>
      <span>Account</span>
    </a>
  </nav>

  <script>
    // Format phone number input
    const phoneInput = document.querySelector('input[name="phone"]');
    phoneInput.addEventListener('input', function() {
      this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });
    
    // Password strength meter
    const passwordInput = document.getElementById('password');
    const strengthMeter = document.getElementById('strength-meter');
    const strengthText = document.getElementById('strength-text');
    
    passwordInput.addEventListener('input', function() {
      const password = this.value;
      let strength = 0;
      
      // Check password length
      if (password.length >= 8) strength += 25;
      if (password.length >= 12) strength += 25;
      
      // Check for uppercase letters
      if (/[A-Z]/.test(password)) strength += 15;
      
      // Check for numbers
      if (/[0-9]/.test(password)) strength += 15;
      
      // Check for special characters
      if (/[^A-Za-z0-9]/.test(password)) strength += 20;
      
      // Update the strength meter
      strengthMeter.style.width = strength + '%';
      
      // Update strength text
      if (password.length === 0) {
        strengthText.textContent = 'Password strength';
        strengthMeter.style.background = '#ddd';
      } else if (strength < 50) {
        strengthText.textContent = 'Weak';
        strengthMeter.style.background = '#ff5252';
      } else if (strength < 75) {
        strengthText.textContent = 'Medium';
        strengthMeter.style.background = '#ffb142';
      } else {
        strengthText.textContent = 'Strong';
        strengthMeter.style.background = '#2ed573';
      }
    });
    
    // Add focus effect to form inputs
    document.querySelectorAll('.form-input').forEach(input => {
      input.addEventListener('focus', function() {
        this.style.boxShadow = '0 4px 10px rgba(135, 206, 250, 0.4)';
      });
      
      input.addEventListener('blur', function() {
        this.style.boxShadow = '0 2px 5px rgba(0, 0, 0, 0.05)';
      });
    });
    
    // Form submission animation
    const form = document.querySelector('form');
    form.addEventListener('submit', function() {
      const submitBtn = document.querySelector('.submit-btn');
      submitBtn.textContent = 'Creating Account...';
      submitBtn.style.opacity = '0.8';
    });
  </script>
</body>
</html>