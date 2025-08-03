<?php
session_start();

// Enable errors during development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_39327002",
    "dMXbCbxRoNfC",
    "if0_39327002_nextkart"
);

if ($conn->connect_error) {
    die("❌ DB connection failed: " . htmlspecialchars($conn->connect_error));
}

$message = '';

// Handle POST register
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['password'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM sellers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "⚠️ Email already registered. Please login.";
        } else {
            // Insert seller
            $stmt = $conn->prepare("INSERT INTO sellers (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $password);
            if ($stmt->execute()) {
                header("Location: seller_login.php?registered=1");
                exit;
            } else {
                $message = "❌ Failed to register. Try again.";
            }
        }

        $stmt->close();
    } else {
        $message = "❌ All fields are required.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Seller Registration</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f4f4;
}
.container {
  max-width: 400px;
  margin: 50px auto;
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
}
h2 {
  text-align: center;
}
form {
  margin-top: 20px;
}
input, button {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
}
.message {
  color: red;
  text-align: center;
}
a {
  display: block;
  text-align: center;
  margin-top: 10px;
}
</style>
</head>
<body>

<div class="container">
  <h2><i class="fas fa-user-plus"></i> Seller Registration</h2>

  <?php if (!empty($message)): ?>
    <p class="message"><?php echo htmlspecialchars($message); ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit"><i class="fas fa-user-plus"></i> Register</button>
  </form>

  <a href="seller_login.php">Already have an account? Login</a>
</div>

</body>
</html>
